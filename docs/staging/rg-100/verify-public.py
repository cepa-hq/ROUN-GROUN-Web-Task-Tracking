#!/usr/bin/env python3
"""RG-100 read-only release regression check. Makes public GET requests only.

Run again before/after a design release. No login, sync, indexing request,
configuration mutation or purchase is performed. Exit 1 means inspect the
reported differences before publishing; this does not approve a DB restore.
"""
import concurrent.futures
import hashlib
import json
from html.parser import HTMLParser
from pathlib import Path
import re
import urllib.request
import xml.etree.ElementTree as ET

ROOT = Path(__file__).resolve().parent
M = json.loads((ROOT / 'manifest.json').read_text())

class Page(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.titles = []; self.meta = []; self.links = []; self.schema = []
        self.in_head = False; self.in_title = False; self.skip = 0
        self.in_main = False; self.main_text = []; self.script = None
    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == 'head': self.in_head = True
        if tag == 'title' and self.in_head:
            self.in_title = True; self.titles.append('')
        if tag == 'main': self.in_main = True
        if tag == 'meta': self.meta.append(a)
        if tag == 'link': self.links.append(a)
        if tag == 'script': self.script = '' if a.get('type') == 'application/ld+json' else None
        if tag in ('script', 'style', 'svg'): self.skip += 1
    def handle_endtag(self, tag):
        if tag == 'head': self.in_head = False
        if tag == 'title': self.in_title = False
        if tag == 'main': self.in_main = False
        if tag == 'script' and self.script is not None:
            try: self.schema.append(json.loads(self.script))
            except ValueError: self.schema.append({'invalid_json': True})
            self.script = None
        if tag in ('script', 'style', 'svg'): self.skip = max(0, self.skip - 1)
    def handle_data(self, s):
        if self.in_title: self.titles[-1] += s
        if self.script is not None: self.script += s
        if self.in_main and not self.skip: self.main_text.append(s)

def normalized(s):
    return re.sub(r'\s+', ' ', s.replace('testarea.roungroun.com', 'roungroun.com')).strip()

def nodes(value):
    if isinstance(value, dict):
        yield value
        for v in value.values(): yield from nodes(v)
    elif isinstance(value, list):
        for v in value: yield from nodes(v)

def fetch(url):
    req = urllib.request.Request(url, headers={'User-Agent': 'RounGroun-Release-Check/1.0'})
    with urllib.request.urlopen(req, timeout=35) as r:
        return {'status': r.status, 'url': r.url, 'text': r.read().decode('utf-8', errors='replace')}

paths = M['policyPaths'] + [p['path'] for p in M['products']] + ['/', '/shop/', '/robots.txt', '/sitemap_index.xml']
checks = []; results = {}; failures = []
def check(name, result):
    checks.append({'name': name, 'passed': bool(result)})

def job(pair):
    env, path = pair
    try: return env, path, fetch(M['origins'][env] + path)
    except Exception as e: return env, path, {'error': str(e)}

with concurrent.futures.ThreadPoolExecutor(max_workers=6) as pool:
    for env, path, data in pool.map(job, [(e,p) for e in M['origins'] for p in paths]):
        results[(env,path)] = data
        check(f'{env} {path} HTTP 200', data.get('status') == 200)

snapshots = {}
for path in paths:
    if path.endswith('.txt') or path.endswith('.xml'): continue
    parsed = {}
    for env in M['origins']:
        data = results[(env,path)]
        if 'error' in data: continue
        page = Page(); page.feed(data['text']); parsed[env] = page
        desc = [a.get('content','') for a in page.meta if a.get('name','').lower() == 'description']
        canon = [a.get('href','') for a in page.links if a.get('rel') == 'canonical']
        robots = [a.get('content','') for a in page.meta if a.get('name','').lower() == 'robots']
        check(f'{env} {path} single title', len(page.titles) == 1)
        check(f'{env} {path} single description', len(desc) == 1 and bool(desc[0]))
        check(f'{env} {path} self canonical', canon == [M['origins'][env] + path])
        check(f'{env} {path} valid JSON-LD', not any(n.get('invalid_json') for n in page.schema))
        if env == 'production':
            check(f'production {path} no staging hostname', 'testarea.roungroun.com' not in data['text'])
            check(f'production {path} indexable', not any('noindex' in s.lower() for s in robots))
        snapshots[f'{env}:{path}'] = {'titles': page.titles, 'description': desc, 'canonical': canon,
            'robots': robots, 'main_text_sha256': hashlib.sha256(normalized(' '.join(page.main_text)).encode()).hexdigest()}
        item = next((p for p in M['products'] if p['path'] == path), None)
        if item:
            products = [n for n in nodes(page.schema) if n.get('@type') == 'Product']
            check(f'{env} product{item["id"]} one Product entity', len(products) == 1)
            check(f'{env} product{item["id"]} written-spec weight', len(products) == 1 and float(products[0].get('weight',{}).get('value',-1)) == item['weight'])
            snapshots[f'{env}:{path}']['product_measurements'] = [{k:n.get(k) for k in ('weight','depth','width','height')} for n in products]
    if len(parsed) == 2:
        for key in ('titles','description','robots'):
            a = snapshots[f'staging:{path}'][key]; b = snapshots[f'production:{path}'][key]
            check(f'{path} SEO {key} parity', normalized(json.dumps(a,ensure_ascii=False)) == normalized(json.dumps(b,ensure_ascii=False)))
        if path in M['policyPaths']:
            check(f'{path} policy main wording parity', normalized(' '.join(parsed['staging'].main_text)) == normalized(' '.join(parsed['production'].main_text)))

stage_robots = results[('staging','/robots.txt')].get('text','')
prod_robots = results[('production','/robots.txt')].get('text','')
check('staging physical crawl block retained', bool(re.search(r'(?m)^Disallow:\s*/\s*$',stage_robots)))
check('production crawl allowed', not re.search(r'(?m)^Disallow:\s*/\s*$',prod_robots))

sitemap_sets = {}
for env in M['origins']:
    try:
        index = ET.fromstring(results[(env,'/sitemap_index.xml')]['text'])
        children = [e.text for e in index.iter() if e.tag.endswith('}loc')]
        all_urls = []
        for child in children:
            if not child.startswith(M['origins'][env] + '/'):
                raise ValueError('sitemap child has unexpected origin')
            r = fetch(child)
            xml = ET.fromstring(r['text'])
            all_urls.extend(e.text for e in xml.iter() if e.tag.endswith('}loc') and '/wp-content/' not in e.text)
        check(f'{env} Shop appears once in sitemap', all_urls.count(M['origins'][env] + '/shop/') == 1)
        sitemap_sets[env] = sorted(set(normalized(s) for s in all_urls))
    except Exception as e:
        check(f'{env} sitemap readable', False)
        failures.append({'environment':env,'sitemap_error':str(e)})
check('sitemap destination parity', len(sitemap_sets)==2 and sitemap_sets['staging']==sitemap_sets['production'])
report = {'date':M['date'], 'scope':'Anonymous public GET regression, no write/sync/purchase',
    'passed':sum(c['passed'] for c in checks), 'failed':sum(not c['passed'] for c in checks),
    'checks':checks,'snapshots':snapshots,'sitemaps':sitemap_sets,'errors':failures}
(ROOT/'public-verification.json').write_text(json.dumps(report,ensure_ascii=False,indent=2)+'\n')
print(json.dumps({'passed':report['passed'],'failed':report['failed'],
    'failures':[c['name'] for c in checks if not c['passed']],'errors':failures},indent=2))
raise SystemExit(1 if report['failed'] else 0)

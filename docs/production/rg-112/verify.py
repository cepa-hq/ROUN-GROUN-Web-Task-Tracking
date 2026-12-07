import urllib.request,urllib.error,json,concurrent.futures,re,urllib.parse
from pathlib import Path
P=Path('production-fixes'); R='https://roungroun.com'; results=[]
def fetch(path):
 url=path if path.startswith('http') else R+path
 try:r=urllib.request.urlopen(urllib.request.Request(url,headers={'User-Agent':'Mozilla/5.0 RounGroun-cache-verification'}),timeout=40)
 except urllib.error.HTTPError as e:r=e
 body=r.read().decode('utf8','replace'); h={k.lower():v for k,v in r.headers.items()}
 return {'url':url,'final':r.url,'status':r.status,'headers':{k:v for k,v in h.items() if 'cache' in k or k in ['x-robots-tag','age']},'body':body}
def check(name,ok,detail=None):
 results.append({'name':name,'pass':bool(ok),'detail':detail});print(('PASS ' if ok else 'FAIL ')+name,flush=True)
rows=json.loads((P/'crawl-results.json').read_text()); maps=json.loads((P/'sitemaps.json').read_text()); urls=[x['url'] for x in maps['entries']]
check('17 unique sitemap URLs, no duplicate Shop',len(urls)==17 and len(set(urls))==17 and urls.count(R+'/shop/')==1)
for x in rows:
 if x['url'] not in urls:continue
 canonical=[l['href'] for l in x['links'] if l.get('rel')=='canonical'];robots=[m.get('content','') for m in x['meta'] if m.get('name')=='robots'];desc=[m.get('content','') for m in x['meta'] if m.get('name')=='description']
 check('Indexable canonical page '+urllib.parse.urlsplit(x['url']).path,x['status']==200 and canonical==[x['url']] and len(robots)==1 and 'noindex' not in robots[0] and bool(desc and desc[0]) and bool(x['title']) and not x['staging_refs'] and not any(j.get('invalid_json') for j in x['jsonld']))
check('No staging references, font path corruption or old shortcodes in 34-route crawl',len(rows)==34 and all(not x['staging_refs'] and not x['font_bad_paths'] and not x['old_shortcodes'] for x in rows))
for r in rows:
 if r['url'].endswith('/404/') or 'rg-production-audit-missing' in r['url']:check('Real HTTP404 '+r['url'],r['status']==404)
paths=['/','/shop/','/cart/','/checkout/','/my-account/','/feedback/general-feedback-mk1/','/wp-json/rgh/v1/catalogue?category=20&sort=newest&page=1','/?rest_route=/rgh/v1/catalogue&category=18&sort=newest&page=1','/wp-json/wc/store/v1/cart','/wp-json/rgfs/v1/context']
cache=[]
for path in paths:
 a=fetch(path);b=fetch(path);cache.append({k:v for k,v in b.items() if k!='body'})
 if path in ['/','/shop/']:check('Public page cache HIT '+path,b['headers'].get('x-litespeed-cache')=='hit',b['headers'])
 else:check('Dynamic response private/no-store '+path,'no-store' in b['headers'].get('cache-control','') and b['headers'].get('x-litespeed-cache')!='hit',b['headers'])
for path in ['/cart/','/checkout/','/my-account/','/return-request/','/cancellation-request/','/?s=bands&post_type=product&rghc_results=1']:
 r=fetch(path);check('Private/utility noindex '+path,'noindex' in r['headers'].get('x-robots-tag','') or bool(re.search(r'<meta[^>]*name=[\"\']robots[\"\'][^>]*content=[\"\'][^\"\']*noindex',r['body'],re.I)))
r=fetch('/?s=bands&post_type=product');check('Single-result native search redirects to canonical indexable product',r['status']==200 and '/product/' in r['final'])
for path in ['http://roungroun.com/','https://www.roungroun.com/','http://www.roungroun.com/']:
 r=fetch(path);check('Canonical HTTPS redirect '+path,r['status']==200 and r['final']==R+'/')
for host in [R,'https://testarea.roungroun.com']:
 r=fetch(host+'/robots.txt');blocked=bool(re.search(r'^Disallow:\s*/\s*$',r['body'],re.M));check('Correct environment crawl policy '+host,not blocked if host==R else blocked,r['body'])
for path in ['/wp-sitemap.xml','/wp-sitemap-posts-page-1.xml','/wp-sitemap-posts-product-1.xml']:
 r=fetch(path);cache.append({k:v for k,v in r.items() if k!='body'});print('Legacy sitemap',path,r['status'],r['final'])
(P/'cache-recheck.json').write_text(json.dumps(cache,indent=2));(P/'verification.json').write_text(json.dumps(results,indent=2))
print(f"{sum(x['pass'] for x in results)}/{len(results)} checks passed")
if not all(x['pass'] for x in results):raise SystemExit(1)

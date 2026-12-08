import urllib.request,urllib.parse,urllib.error,concurrent.futures,json,time,re,xml.etree.ElementTree as ET
from html.parser import HTMLParser
from pathlib import Path
ROOT='https://testarea.roungroun.com';OUT=Path('render-blocking/after');OUT.mkdir(exist_ok=True)
def fetch(url):
 start=time.perf_counter();req=urllib.request.Request(url,headers={'User-Agent':'Mozilla/5.0 RounGroun-production-readonly-audit'})
 try:r=urllib.request.urlopen(req,timeout=45)
 except urllib.error.HTTPError as e:r=e
 body=r.read();return {'url':url,'final':r.url,'status':r.status,'elapsed_ms':round((time.perf_counter()-start)*1000),'headers':dict(r.headers.items()),'body':body.decode('utf8','replace')}
class Page(HTMLParser):
 def __init__(self):super().__init__();self.meta=[];self.links=[];self.scripts=[];self.images=[];self.h1=[];self.title='';self.active=None;self.data='';self.attrs={}
 def handle_starttag(self,t,attrs):
  a=dict(attrs)
  if t=='meta':self.meta.append(a)
  if t=='link':self.links.append(a)
  if t=='img':self.images.append(a)
  if t=='script':self.scripts.append(a)
  if t in ['script','title','h1']:self.active=t;self.data='';self.attrs=a
 def handle_data(self,d):
  if self.active:self.data+=d
 def handle_endtag(self,t):
  if t!=self.active:return
  if t=='title' and not self.title:self.title=self.data.strip()
  if t=='h1':self.h1.append(self.data.strip())
  if t=='script' and self.attrs.get('type')=='application/ld+json':self.scripts[-1]['json']=self.data
  self.active=None
def summary(r):
 p=Page();p.feed(r['body']);h={k.lower():v for k,v in r['headers'].items()};s={k:r[k] for k in ['url','final','status','elapsed_ms']};s.update({'cache':{k:v for k,v in h.items() if 'cache' in k or k in ['age','x-robots-tag','location']},'title':p.title,'h1':p.h1,'meta':[m for m in p.meta if m.get('name','').lower() in ['robots','description','viewport'] or m.get('property','').startswith('og:') or m.get('name','').startswith('twitter:')],'links':[l for l in p.links if any(v in l.get('rel','') for v in ['canonical','icon','preload','stylesheet'])],'script_srcs':[s['src'] for s in p.scripts if 'src' in s],'jsonld':[],'staging_refs':sorted(set(re.findall(r'https?[^\s\"<>]*testarea[^\s\"<>]*',r['body']))),'old_shortcodes':len(re.findall(r'\[/?(?:ux_|row\b|col\b|section\b)',r['body'])),'fresh_buy_script':'rgps-fresh-buy-token' in r['body'],'hero_faststart':'roun-groun-hero-faststart.mp4' in r['body'],'font_bad_paths':bool(re.search(r'https?[^\s\"<>]*/home/u[0-9]+',r['body']))})
 for script in p.scripts:
  if 'json' in script:
   try:s['jsonld'].append(json.loads(script['json']))
   except Exception:s['jsonld'].append({'invalid_json':True})
 return s
robots=fetch(ROOT+'/robots.txt');OUT.joinpath('robots.txt').write_text(robots['body']);print('robots',robots['status'],robots['body'],flush=True)
index=fetch(ROOT+'/sitemap_index.xml');OUT.joinpath('sitemap_index.xml').write_text(index['body'])
ns={'s':'http://www.sitemaps.org/schemas/sitemap/0.9'};maps=[];urls=[]
try:maps=[n.text for n in ET.fromstring(index['body']).findall('.//s:sitemap/s:loc',ns)]
except Exception:pass
for m in maps:
 if urllib.parse.urlsplit(m).netloc!='testarea.roungroun.com':continue
 r=fetch(m);OUT.joinpath(urllib.parse.urlsplit(m).path.strip('/')).write_text(r['body'])
 try:
  for e in ET.fromstring(r['body']).findall('s:url',ns):urls.append({'url':e.findtext('s:loc',namespaces=ns),'lastmod':e.findtext('s:lastmod',namespaces=ns),'sitemap':m})
 except Exception:pass
OUT.joinpath('sitemaps.json').write_text(json.dumps({'index_status':index['status'],'maps':maps,'entries':urls},indent=2))
extra=['/','/shop/','/about-roun-groun/','/contact/','/shipping-policy/','/refund_returns/','/privacy-policy/','/terms-and-conditions/','/cart/','/checkout/','/my-account/','/my-account/orders/','/my-account/warranty-requests/','/feedback/general-feedback-mk1/','/return-request/','/cancellation-request/','/404/','/rg-production-audit-missing-20261207/','/wp-json/rgh/v1/catalogue?category=20&sort=newest&page=1','/wp-json/rgh/v1/catalogue?category=18&sort=newest&page=1','/?rest_route=/rgh/v1/catalogue&category=20&sort=newest&page=1','/wp-json/rgfs/v1/context','/wp-json/wc/store/v1/cart','/wp-admin/admin-ajax.php?action=rgps_buy_token&product_id=77','/about/','/wishlist/','/?s=bands&post_type=product&rghc_results=1','/my-account/edit-account/','/my-account/edit-address/','/my-account/wishlist/','/my-account/customer-logout/','/my-account/lost-password/']
targets=list(dict.fromkeys([ROOT+x for x in extra]+[x['url'] for x in urls if urllib.parse.urlsplit(x['url']).netloc=='testarea.roungroun.com']))
rows=[]
with concurrent.futures.ThreadPoolExecutor(4) as pool:
 for r in pool.map(fetch,targets):
  s=summary(r);rows.append(s);name=urllib.parse.urlsplit(r['url']).path.strip('/').replace('/','_') or 'home';
  if urllib.parse.urlsplit(r['url']).query: name += '-query-' + __import__('hashlib').sha256(urllib.parse.urlsplit(r['url']).query.encode()).hexdigest()[:8]
  if s['status'] in [200,404] and 'application/json' not in r['headers'].get('Content-Type',''):OUT.joinpath(name[:170]+'.html').write_text(r['body'])
  print(json.dumps({k:s[k] for k in ['url','status','elapsed_ms','cache']}),flush=True)
OUT.joinpath('crawl-results.json').write_text(json.dumps(rows,indent=2))

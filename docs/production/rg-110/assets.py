import json,re,urllib.request,urllib.error,urllib.parse,concurrent.futures
from pathlib import Path
OUT=Path('production-audit');source=(OUT/'home.html').read_text()
urls=list(dict.fromkeys(re.findall(r'https?[^\s\"\)\'<>]+\.(?:woff2?|ttf)(?:\?[^\s\"\)\'<>]*)?',source)))
rows=json.loads((OUT/'crawl-results.json').read_text())
home=rows[0]
urls += [x['href'] for x in home['links'] if 'icon' in x.get('rel','')]
urls += re.findall(r'(?:poster|data-src|data-full-src)="(https?[^\"]+)"',source)
urls += [x['href'] for x in home['links'] if x.get('rel')=='preload' and x.get('as') in ['image','font']]
for j in home['jsonld']:
 for x in j.get('@graph',[]):
  if x.get('@type')=='Organization':urls.append(x.get('logo',{}).get('url'))
def probe(url):
 req=urllib.request.Request(url,headers={'Range':'bytes=0-95','User-Agent':'Mozilla/5.0'})
 try:r=urllib.request.urlopen(req,timeout=40)
 except urllib.error.HTTPError as e:r=e
 b=r.read(96);h=r.headers;row={'url':url,'status':r.status,'mime':h.get('Content-Type'),'cache':h.get('Cache-Control'),'expires':h.get('Expires'),'length':h.get('Content-Length'),'range':h.get('Content-Range'),'signature':b[:12].hex()};r.close();return row
with concurrent.futures.ThreadPoolExecutor(4) as pool:r=list(pool.map(probe,list(dict.fromkeys(filter(None,urls)))))
OUT.joinpath('asset-results.json').write_text(json.dumps(r,indent=2))
for x in r:print(json.dumps(x),flush=True)

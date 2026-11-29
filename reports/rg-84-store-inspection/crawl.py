"""RG84 bounded read-only public store crawl; never adds products or submits forms."""
import sys,json,time,subprocess,hashlib,re,xml.etree.ElementTree as ET
from pathlib import Path
from concurrent.futures import ThreadPoolExecutor,as_completed
from urllib.parse import urljoin,urlsplit,urldefrag
from html.parser import HTMLParser
NS={'s':'http://www.sitemaps.org/schemas/sitemap/0.9'}

class Page(HTMLParser):
    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.meta=[]; self.links=[]; self.anchors=[]; self.images=[]; self.h1=[]
        self.title=''; self.titles=[]; self.in_head=False; self.in_title=False; self.in_h1=False; self.schema=[]
        self.json_script=False; self.json_text=''; self.lang=None; self.text=[]; self.skip=0
    def handle_starttag(self,tag,attrs):
        a=dict(attrs)
        if tag=='html': self.lang=a.get('lang')
        if tag=='head':self.in_head=True
        if tag=='title' and self.in_head: self.in_title=True; self.titles.append('')
        if tag=='h1': self.in_h1=True; self.h1.append('')
        if tag=='meta': self.meta.append(a)
        if tag=='link': self.links.append(a)
        if tag=='a' and 'href' in a:self.anchors.append(a)
        if tag=='img':self.images.append({k:a.get(k) for k in ['src','alt','width','height','loading']})
        if tag=='script':
            self.json_script=a.get('type')=='application/ld+json';self.json_text=''
        if tag in ('script','style'): self.skip+=1
    def handle_endtag(self,tag):
        if tag=='head':self.in_head=False
        if tag=='title':self.in_title=False
        if tag=='h1':self.in_h1=False
        if tag=='script' and self.json_script:
            try:self.schema.append({'valid':True,'data':json.loads(self.json_text)})
            except (ValueError,TypeError):self.schema.append({'valid':False,'raw':self.json_text[:300]})
            self.json_script=False
        if tag in ('script','style'):self.skip=max(0,self.skip-1)
    def handle_data(self,s):
        if self.in_title:self.title+=s; self.titles[-1]+=s
        if self.in_h1 and self.h1:self.h1[-1]+=s
        if self.json_script:self.json_text+=s
        if not self.skip:self.text.append(s)

ROOT=Path(__file__).parent;TMP=ROOT/'tmp';TMP.mkdir(exist_ok=True);BASE='https://roungroun.com'
def get(url):
 key=hashlib.sha256(url.encode()).hexdigest()[:16];body=TMP/(key+'.body');head=TMP/(key+'.headers');start=time.monotonic()
 r=subprocess.run(['curl','--max-time','45','--connect-timeout','20','--compressed','-L','-sS','-D',str(head),'-o',str(body),'-w','%{http_code}\t%{url_effective}',url],capture_output=True,text=True)
 parts=r.stdout.strip().split('\t');b=body.read_bytes()if body.exists()else b'';text=b.decode('utf8','replace');h=head.read_text(errors='replace')if head.exists()else ''
 out={'requested':url,'status':int(parts[0])if parts and parts[0].isdigit()else 0,'url':parts[-1]if len(parts)>1 else url,'seconds':round(time.monotonic()-start,2),'bytes':len(b),'error':r.stderr.strip()if r.returncode else None,'headers':{k.lower():v.strip() for k,v in re.findall(r'^([\w-]+):\s*(.*)$',h,re.M)if k.lower() in ['content-type','x-robots-tag','cache-control','x-cache','x-litespeed-cache','last-modified']}}
 if '<html' in text.lower() or '<!doctype html' in text.lower():
  p=Page();p.feed(text);out.update(title=p.title.strip(),titles=p.titles,h1=p.h1,meta=p.meta,links=p.links,anchors=p.anchors,images=p.images,schema=p.schema,copy=' '.join(' '.join(p.text).split()))
 else:out['text']=text
 (ROOT/'responses').mkdir(exist_ok=True);(ROOT/'responses'/(key+'.json')).write_text(json.dumps(out,indent=2))
 print(out['status'],url,out['seconds'],flush=True);return out
index=get(BASE+'/sitemap_index.xml');maps=[];urls=[]
try:
 for x in ET.fromstring(index.get('text','')).findall('s:sitemap/s:loc',NS):
  sm=get(x.text);maps.append(sm)
  try:urls += [x.text for x in ET.fromstring(sm.get('text','')).findall('s:url/s:loc',NS)]
  except ET.ParseError:pass
except ET.ParseError:pass
extras=['/','/shop/','/cart/','/checkout/','/my-account/','/wishlist/','/contact/','/privacy-policy/','/terms-and-conditions/','/shipping-policy/','/refund_returns/','/refund-returns/','/about/','/about-roun-groun/','/robots.txt','/rg84-missing-page/','/?s=bands&post_type=product','/shop/?orderby=price','/shop/?product_cat=gym-tools-equipments&min_price=400&max_price=1000','/feedback/general-feedback-mk1/','/wp-json/wc/store/v1/products?per_page=100']
targets=list(dict.fromkeys(urls+[BASE+x for x in extras]));pages=[]
with ThreadPoolExecutor(max_workers=2)as pool:
 for f in as_completed([pool.submit(get,u)for u in targets]):pages.append(f.result())
# Follow every additional safe internal page link found in the public content.
safe=set()
for p in pages:
 for a in p.get('anchors',[]):
  u=urldefrag(urljoin(p['url'],a['href']))[0];v=urlsplit(u)
  if v.hostname!='roungroun.com' or v.query or v.path.startswith(('/wp-admin','/wp-login','/wp-json','/wp-content','/cdn-cgi')):continue
  if not re.search(r'\.(?:pdf|jpe?g|png|webp|svg|mp4|zip)$',v.path,re.I):safe.add(u)
extra=sorted(safe-set(targets))[:50]
with ThreadPoolExecutor(max_workers=2)as pool:
 for f in as_completed([pool.submit(get,u)for u in extra]):pages.append(f.result())
(ROOT/'audit.json').write_text(json.dumps({'utc':time.strftime('%Y-%m-%dT%H:%M:%SZ',time.gmtime()),'sitemap':index,'maps':maps,'sitemap_urls':urls,'pages':pages},indent=2))
print('DONE',len(pages),'pages',len(urls),'sitemap entries',flush=True)

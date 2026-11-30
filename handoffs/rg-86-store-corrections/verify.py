import json,subprocess,re,hashlib,xml.etree.ElementTree as ET
from pathlib import Path
from concurrent.futures import ThreadPoolExecutor,as_completed
from page_parser import Page
root=Path('store-corrections/public-after');root.mkdir(exist_ok=True);base='https://testarea.roungroun.com'
urls=[base+x for x in ['/','/shop/','/shop/?product_cat=gym-tools-equipments&min_price=400&max_price=1000','/terms-and-conditions/','/privacy-policy/','/refund-returns/','/contact/','/cancellation-request/','/return-request/','/product-category/uncategorized/','/page-sitemap.xml','/product-sitemap.xml','/sitemap_index.xml','/robots.txt','/wp-json/wc/store/v1/products?per_page=100']]
for id in [77,938,1044,1063,1099,1197]:
 p=json.load(open('store-corrections/before/'+('product-1197'if id==1197 else 'product'+str(id))+'.json'));urls.append(p['permalink'])
def get(url):
 r=subprocess.run(['curl','-L','-sS','--compressed','--connect-timeout','20','--max-time','50','-w','\n%{http_code}',url],capture_output=True,text=True);body,sep,status=r.stdout.rpartition('\n');d={'url':url,'status':status,'error':r.stderr}
 if '<html' in body.lower():
  p=Page();p.feed(body);d.update(copy=' '.join(' '.join(p.text).split()),schema=p.schema,links=p.links,anchors=p.anchors,title=p.title)
 else:d['text']=body
 (root/(hashlib.sha256(url.encode()).hexdigest()[:16]+'.json')).write_text(json.dumps(d,ensure_ascii=False,indent=2));print(status,url,flush=True);return d
with ThreadPoolExecutor(max_workers=3)as ex:rows=list(ex.map(get,urls))
results=[]
def ok(name,value):results.append({'name':name,'pass':bool(value)})
for d in rows:ok('HTTP200 '+d['url'],d['status']=='200')
by={d['url']:d for d in rows};shop=base+'/shop/';sm=[]
for path in ['/page-sitemap.xml','/product-sitemap.xml']:
 try:sm.extend(x.text for x in ET.fromstring(by[base+path]['text']).findall('{*}url/{*}loc'))
 except:pass
ok('Shop appears once across page/product sitemaps',sm.count(shop)==1)
for path in ['/terms-and-conditions/','/privacy-policy/','/refund-returns/']:
 d=by[base+path];ok(path+' correct support email','help@roungroun.com'in d.get('copy','') and 'help@testarea.roungroun.com'not in d.get('copy',''))
d=by[base+'/terms-and-conditions/'];ok('No unencrypted wording','unencrypted'not in d.get('copy','').lower());ok('Terms distinguish Razorpay card handling','HTTPS encryption'in d.get('copy','')and'CVV'in d.get('copy',''))
d=by[base+'/cancellation-request/'];ok('Cancellation help contextual','Need help with cancellation, dispatch status'in d.get('copy','')and'Past the return window'not in d.get('copy',''))
ok('Staging robots protection retained','Disallow: /'in by[base+'/robots.txt'].get('text',''))
expected={77:{'weight':'0.07','depth':'15.5','width':'5'},938:{'weight':'0.08','depth':'11.5','width':'5','height':'3.5'},1044:{'weight':'0.02','depth':'5.5','width':'0.7','height':'0.7'},1063:{'weight':'0.5','depth':'30','width':'7','height':'23.5'},1099:{'weight':'0.108','depth':'31.5','width':'5'},1197:{'weight':'1.4','depth':'25','width':'8.3','height':'11'}}
for id,m in expected.items():
 p=json.load(open('store-corrections/before/'+('product-1197'if id==1197 else 'product'+str(id))+'.json'));d=by[p['permalink']];graph=[x for s in d.get('schema',[])for x in s.get('data',{}).get('@graph',[])];prod=next((x for x in graph if x.get('@type')=='Product'),{})
 ok(str(id)+' structured measurements match written',all(str(prod.get(k,{}).get('value'))==v for k,v in m.items()))
 org=next((x for x in graph if x.get('@type')=='Organization'),{});ok(str(id)+' bright organization logo','115-master'in org.get('logo',{}).get('url',''))
 if id==1044:ok('Whistle owner-confirmed approximate weight in written data','20 g (approximately)'in d.get('copy',''))
 if id==1197:ok('Stove no Uncategorized breadcrumb','Home Uncategorized'not in d.get('copy',''))
api=by[base+'/wp-json/wc/store/v1/products?per_page=100']
try:
 for p in json.loads(api['text']):ok(str(p['id'])+' native public description portable',not re.search(r'\[/?(?:ux_|row|col\b|section\b)',p.get('description',''))and'<table>'in p.get('description',''))
except:ok('Store API decoded',False)
Path('store-corrections/public-verification.json').write_text(json.dumps({'results':results,'passed':sum(x['pass']for x in results),'total':len(results)},indent=2));print(json.dumps({'passed':sum(x['pass']for x in results),'total':len(results),'failures':[x for x in results if not x['pass']]}),flush=True)

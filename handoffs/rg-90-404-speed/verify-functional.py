from pathlib import Path
from html.parser import HTMLParser
from concurrent.futures import ThreadPoolExecutor
from urllib.parse import urlencode,urlsplit
import json,subprocess,re,hashlib
BASE='https://testarea.roungroun.com'
paths=['/404/','/rg88-missing-page-check-8391/','/shop/','/contact/','/','/?'+urlencode({'s':'liquid chalk','post_type':'product','rghc_results':1}),'/?'+urlencode({'s':'camping stove','post_type':'product','rghc_results':1}),'/?'+urlencode({'s':'Resistance bands','post_type':'product','rghc_results':1}),'/?'+urlencode({'s':'rg88-no-match-8391','post_type':'product','rghc_results':1}),'/?'+urlencode({'s':'chalk & "<test>"','post_type':'product','rghc_results':1})]
class P(HTMLParser):
 def __init__(self):super().__init__();self.forms=[];self.inputs=[];self.links=[];self.meta=[];self.styles=[];self.text=[];self.skip=0
 def handle_starttag(self,t,a):
  a=dict(a)
  if t=='form':self.forms.append(a)
  if t=='input':self.inputs.append(a)
  if t=='a':self.links.append(a)
  if t=='meta':self.meta.append(a)
  if t=='style':self.styles.append(a)
  if t in ['script','style']:self.skip+=1
 def handle_endtag(self,t):
  if t in ['script','style']:self.skip=max(0,self.skip-1)
 def handle_data(self,s):
  if not self.skip:self.text.append(s)
def get(path):
 r=subprocess.run(['curl','-sS','-L','--compressed','--max-time','50','--connect-timeout','15','-w','\n%{http_code}',BASE+path],capture_output=True,text=True);body,_,status=r.stdout.rpartition('\n');p=P();p.feed(body);return {'path':path,'status':status,'p':p,'body':body}
with ThreadPoolExecutor(max_workers=3)as ex:rows=list(ex.map(get,paths))
results=[]
def check(name,passed):results.append({'name':name,'pass':bool(passed)})
for d in rows:
 missing=d['path'] in paths[:2];check(d['path']+' HTTP status',d['status']==('404'if missing else'200'));check(d['path']+' recovery CSS scoped',any(x.get('id')=='rghc-lost-style'for x in d['p'].styles)==missing)
 if missing:
  check(d['path']+' noindex retained',any(x.get('name')=='robots'and'noindex'in x.get('content','')for x in d['p'].meta))
  f=next((x for x in d['p'].forms if x.get('class')=='rghc-lost-form'),{});check(d['path']+' native GET search',f.get('method')=='get'and f.get('action')==BASE+'/')
  ins=d['p'].inputs;check(d['path']+' route parameters',any(x.get('name')=='post_type'and x.get('value')=='product'for x in ins)and any(x.get('name')=='rghc_results'and x.get('value')=='1'for x in ins))
  check(d['path']+' empty search validation',any(x.get('id')=='rghc-lost-query'and 'required'in x for x in ins))
  check(d['path']+' one header footer',d['body'].count('id="rghc-header"')==1 and d['body'].count('id="rghc-site-footer"')==1)
 if 's='in d['path']:
  copy=' '.join(' '.join(d['p'].text).split());check(d['path']+' results renderer','Search results'in copy and'No products found'in copy if 'rg88-no-match'in d['path'] else 'Search results'in copy)
  if any(t in d['path']for t in ['liquid+chalk','camping+stove','Resistance+bands']):check(d['path']+' matched product','1 result for'in copy)
  if '%3Ctest%3E'in d['path']:check('query HTML escaped','<test>'not in d['body'])
before=Path('error404-speed/before/site-shell.php').read_text();after=Path('error404-speed/after/site-shell.php').read_text();needle='} elseif (is_404()) {';a=before.index(needle)+len(needle);z=before.index('} else {',a);x=after.index(needle)+len(needle);y=after.index('} else {',after.index('unset($rghc_lost_shop'))
check('non404 branches byte-preserved',before[:a]==after[:x]and before[z:]==after[y:]);check('reduced motion CSS included','@media(prefers-reduced-motion:reduce)'in after);check('no new JS or external fonts','<script'not in after[a:y]and'@font-face'not in after[a:y]);
report={'results':results,'passed':sum(x['pass']for x in results),'total':len(results),'source_sha256':hashlib.sha256(after.encode()).hexdigest(),'http':[{'path':d['path'],'status':d['status']}for d in rows]};Path('error404-speed/functional-verification.json').write_text(json.dumps(report,indent=2)+'\n');print(json.dumps({'passed':report['passed'],'total':report['total'],'failures':[x for x in results if not x['pass']]},indent=2))

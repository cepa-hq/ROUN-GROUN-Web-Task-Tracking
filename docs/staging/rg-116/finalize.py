from pathlib import Path
from html.parser import HTMLParser
import json,difflib,hashlib
root=Path(__file__).parent
class Parser(HTMLParser):
 def __init__(self):super().__init__();self.head=False;self.no=0;self.css=[];self.js=[];self.inline=[]
 def handle_starttag(self,t,attrs):
  a=dict(attrs)
  if t=='head':self.head=True
  if t=='noscript':self.no+=1
  if self.head and not self.no and t=='link' and a.get('rel')=='stylesheet' and a.get('media')!='print':self.css.append(a.get('href'))
  if self.head and not self.no and t=='script' and a.get('src') and not any(k in a for k in ['async','defer']) and a.get('type','') in ['','text/javascript','application/javascript']:self.js.append(a['src'])
  if t=='script' and a.get('data-rg116-inline'):self.inline.append(a.get('id'))
 def handle_endtag(self,t):
  if t=='head':self.head=False
  if t=='noscript':self.no-=1
rows=[]
for f in (root/'after').glob('*.html'):
 text=f.read_text()
 if '<html' not in text.lower():continue
 p=Parser();p.feed(text);rows.append({'page':f.stem,'head_blocking_css':p.css,'head_blocking_js':p.js,'synchronous_inline_handles':p.inline})
(root/'blockers-final.json').write_text(json.dumps(rows,indent=2))
patch='';reverse='';checks={}
for a,b,target in [('performance-before.php','performance-after.php','wp-content/plugins/roun-groun-performance/roun-groun-performance.php'),('header-before.php','header-after.php','wp-content/plugins/roun-groun-core-header/includes/header.php')]:
 x=(root/a).read_text();y=(root/b).read_text();patch+=''.join(difflib.unified_diff(x.splitlines(True),y.splitlines(True),fromfile='a/'+target,tofile='b/'+target));reverse+=''.join(difflib.unified_diff(y.splitlines(True),x.splitlines(True),fromfile='a/'+target,tofile='b/'+target));checks[target]={'before_sha256':hashlib.sha256((root/a).read_bytes()).hexdigest(),'after_sha256':hashlib.sha256((root/b).read_bytes()).hexdigest()}
(root/'forward.patch').write_text(patch);(root/'rollback.patch').write_text(reverse);(root/'checksums.json').write_text(json.dumps(checks,indent=2))
results=json.loads((root/'after/crawl-results.json').read_text());(root/'http-summary.json').write_text(json.dumps([{k:r[k] for k in ['url','final','status','elapsed_ms','cache','font_bad_paths']} for r in results],indent=2))
print(json.dumps({'http_targets':len(results),'html_routes':len(rows),'head_blocking_stylesheets':sum(len(x['head_blocking_css']) for x in rows),'head_blocking_scripts':sum(len(x['head_blocking_js']) for x in rows),'remaining':[x for x in rows if x['head_blocking_css'] or x['head_blocking_js']],'statuses':{str(k):sum(r['status']==k for r in results) for k in set(r['status'] for r in results)}}))

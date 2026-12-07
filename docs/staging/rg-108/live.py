import json,re,urllib.parse
from pathlib import Path
ns={};exec(Path('cache-audit/native.py').read_text().split('op=new();')[0],ns)
new,get,state,cleanup=[ns[x] for x in ['new','get','state','cleanup']]
rows=[]
def check(name,ok,detail=None):
 r={'check':name,'pass':bool(ok),'detail':detail};rows.append(r);print(json.dumps(r),flush=True)
def private(h):return h.get('X-LiteSpeed-Cache')!='hit' and 'no-store' in h.get('Cache-Control','') and h.get('X-Hcdn-Cache-Status')!='HIT'
AJ='/wp-admin/admin-ajax.php'
o=new();s=state(o);p=next(x for x in s['products'] if not x['options'] and not x['out']);path=urllib.parse.urlsplit(p['url']).path
try:
 for i in range(2):
  st,h,b,_=get(o,AJ,{'action':'rgps_buy_token','product_id':p['id']});j=json.loads(b)
  check('fresh purchase token private '+str(i),st==200 and j.get('success') and private(h),{'status':st,'cache':h.get('Cache-Control'),'ls':h.get('X-LiteSpeed-Cache'),'cdn':h.get('X-Hcdn-Cache-Status')})
 check('issuing tokens never mutates cart',not state(o)['lines'])
 st,h,b,_=get(o,AJ+'?action=rgps_buy_token&product_id='+str(p['id']))
 check('token endpoint rejects GET',st==405 and private(h))
 st,h,b,_=get(o,AJ,{'action':'rgps_buy_token','product_id':'999999999'})
 check('unavailable product rejects token',st==404 and private(h))
 st,h,b,final=get(o,path,{'quantity':2,'rgps_buy_now':p['id'],'add-to-cart':p['id'],'rgps_buy_nonce':'expired-audit-token'})
 check('stale token never adds item',not state(o)['lines'])
 check('stale native form returns private retry',st==200 and private(h) and b'Your secure purchase form was refreshed.' in b)
 st,h,b,_=get(o,AJ,{'action':'rgps_buy_token','product_id':p['id']});token=json.loads(b)['data']['nonce']
 st,h,b,final=get(o,path,{'quantity':2,'rgps_buy_now':p['id'],'rgps_buy_nonce':token})
 lines=state(o)['lines'];check('fresh token native Buy now adds exactly chosen quantity',st==200 and final=='/checkout/' and sum(i['qty'] for i in lines)==2,{'quantity':sum(i['qty'] for i in lines),'destination':final})
 check('native checkout remains private',private(h))
finally:cleanup(o)
for path in ['/wp-json/rgh/v1/catalogue?category=20&sort=newest&page=1','/wp-json/rgh/v1/catalogue?category=18&sort=newest&page=1','/?rest_route=/rgh/v1/catalogue&category=20&sort=newest&page=1','/wp-json/wc/store/v1/cart']:
 for i in range(2):st,h,b,_=get(new(),path)
 check('live REST remains uncached '+path,st==200 and private(h),{'status':st,'cache':h.get('Cache-Control'),'ls':h.get('X-LiteSpeed-Cache'),'cdn':h.get('X-Hcdn-Cache-Status')})
Path('cache-root/live-results.json').write_text(json.dumps(rows,indent=2))
if not all(r['pass'] for r in rows):raise SystemExit(1)

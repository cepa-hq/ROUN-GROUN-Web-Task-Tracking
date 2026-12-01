from pathlib import Path
from html.parser import HTMLParser
from concurrent.futures import ThreadPoolExecutor
import json,subprocess
class P(HTMLParser):
 def __init__(self):super().__init__();self.assets={}
 def handle_starttag(self,t,a):
  a=dict(a)
  if t=='script'and a.get('src'):self.assets[a.get('id',a['src'])]=a['src']
  if t=='link'and a.get('rel')=='stylesheet':self.assets[a.get('id',a.get('href'))]=a.get('href')
def parse(t):p=P();p.feed(t);return p.assets
r=Path('error404-speed');before=parse((r/'before/page.html').read_text())
def get(path):
 z=subprocess.run(['curl','-sS','--compressed','--max-time','50','-w','\n%{http_code} %{time_starttransfer} %{time_total} %{size_download}','https://testarea.roungroun.com'+path],capture_output=True,text=True);body,_,metrics=z.stdout.rpartition('\n');return path,body,metrics
with ThreadPoolExecutor(max_workers=2)as ex:d=list(ex.map(get,['/404/','/shop/']))
by={p:(b,m)for p,b,m in d};after=parse(by['/404/'][0]);shop=parse(by['/shop/'][0]);expected={'woocommerce-layout-css','woocommerce-smallscreen-css','woocommerce-general-css','hurrytimer-css','hurryt-cookie-js','hurryt-countdown-js','hurrytimer-js'};removed=set(before)-set(after);retained={'rghc-header-js','rgcs-cart-js','wc-cart-fragments-js','wc-order-attribution-js','rgcs-catalogue-js','rga-refinement-js','rgcs-cart-css','rgcs-account-css'}
checks={'exactly_seven_unused_assets_removed':removed==expected,'required_header_cart_search_auth_assets_retained':retained<=set(after),'normal_shop_still_has_woo_styles':all(x in shop for x in ['woocommerce-layout-css','woocommerce-smallscreen-css','woocommerce-general-css']),'cart_cachekey_only404':'rg90=1'in after['rgcs-cart-js']and'rg90='not in shop['rgcs-cart-js'],'body_design_and_search_retained':'rghc-lost-query'in by['/404/'][0]and'Error 404'in by['/404/'][0]}
unused=json.loads((r/'before/unused-assets.json').read_text());report={'checks':checks,'removed':sorted(removed),'before_assets':len(before),'after_assets':len(after),'removed_decoded_bytes':sum(x['decoded_bytes']for x in unused),'removed_transfer_bytes':sum(int(x['http_and_transfer_bytes'].split()[1])for x in unused),'asset_downloads_all200':all(x['http_and_transfer_bytes'].startswith('200 ')for x in unused),'http_after':[{'path':p,'metrics':m}for p,b,m in d]};(r/'asset-verification.json').write_text(json.dumps(report,indent=2)+'\n');print(json.dumps(report,indent=2))

import fs from 'node:fs';
import vm from 'node:vm';
import assert from 'node:assert/strict';
const php=fs.readFileSync('cache-root/buy-after.php','utf8');
const source=php.match(/\$script = <<<'JS'\n([\s\S]*?)\nJS;/)[1];
const listeners={},windows={};let mode='ok',resolveFetch,fetches=0;
class Form {
 constructor(){this.field={value:'expired'};this.button={name:'rgps_buy_now',value:'77',disabled:false};this.parentElement={querySelector:()=>null};this.notices=[];this.submitted=0;this.quantity=3;this.variant=1100;this.valid=true;this.attributes={};}
 matches(s){return s==='form.cart';}
 querySelector(){return this.field;}
 setAttribute(k,v){this.attributes[k]=v;}
 removeAttribute(k){delete this.attributes[k];}
 before(n){this.notices.push(n.textContent);}
 requestSubmit(button){if(!this.valid)return;const e=event(this,button);listeners.submit(e);if(!e.defaultPrevented)this.submitted++;}
}
function event(form,button=form.button){return {target:form,submitter:button,defaultPrevented:false,preventDefault(){this.defaultPrevented=true;},stopImmediatePropagation(){}};}
const response=()=>({ok:true,json:async()=>({success:true,data:{product_id:77,nonce:'fresh'}})});
const forms=[];
vm.runInNewContext(source,{
 RGPS_BUY_CONFIG:{url:'/ajax'},HTMLFormElement:Form,WeakMap,URLSearchParams,AbortController,queueMicrotask,
 setTimeout:()=>1,clearTimeout:()=>{},
 document:{addEventListener:(k,fn)=>listeners[k]=fn,querySelectorAll:()=>forms,createElement:()=>({dataset:{},setAttribute(){}})},
 window:{addEventListener:(k,fn)=>windows[k]=fn},
 fetch:async()=>{fetches++;if(mode==='fail')throw Error('offline');if(mode==='pending')return new Promise(r=>resolveFetch=r);return response();}
});
let f=new Form();forms.push(f);await listeners.submit(event(f));assert.equal(f.submitted,1);assert.equal(f.field.value,'fresh');assert.equal(f.quantity,3);assert.equal(f.variant,1100);
await listeners.submit(event(f));assert.equal(f.submitted,1);assert.equal(fetches,1);
windows.pageshow();mode='pending';const pending=listeners.submit(event(f));await listeners.submit(event(f));assert.equal(fetches,2);resolveFetch(response());await pending;assert.equal(f.submitted,2);
f=new Form();forms.push(f);mode='fail';await listeners.submit(event(f));assert.equal(f.submitted,0);assert.equal(f.button.disabled,false);assert.match(f.notices[0],/try again/);
mode='ok';await listeners.submit(event(f));assert.equal(f.submitted,1);
f=new Form();forms.push(f);f.valid=false;await listeners.submit(event(f));assert.equal(f.submitted,0);assert.equal(f.button.disabled,false);f.valid=true;await listeners.submit(event(f));assert.equal(f.submitted,1);
f=new Form();const ordinary=event(f,{name:'add-to-cart',value:'77'});await listeners.submit(ordinary);assert.equal(ordinary.defaultPrevented,false);
console.log('Submit regression checks passed: stale token, native quantity/variation, exactly once, pending double click, offline retry, browser validation, normal add-to-cart');

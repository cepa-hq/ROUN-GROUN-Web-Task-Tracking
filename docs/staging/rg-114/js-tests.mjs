import vm from 'node:vm';import fs from 'node:fs';import assert from 'node:assert/strict';
const code=fs.readFileSync('site-speed/password-loader.js','utf8');let count=0;
function harness({native=true,value='strong-password',weak=false,prefill=false}={}){
 const listeners={},scripts=[],attrs={},button={disabled:false};let submits=0,prevented=0;
 const input={value,matches:()=>native};class Form{constructor(){this.dataset={}}querySelector(sel){return sel.startsWith('[data-')?null:input}setAttribute(k,v){attrs[k]=v}removeAttribute(k){delete attrs[k]}requestSubmit(){submits++}appendChild(){}}
 const form=new Form();const document={querySelectorAll:()=>prefill?[input]:[],addEventListener:(name,fn)=>listeners[name]=fn,createElement:()=>({dataset:{},setAttribute(){},remove(){}}),head:{appendChild:s=>scripts.push(s)}};
 const jq=()=>({trigger(){button.disabled=weak;return this}});const context={window:{jQuery:jq},jQuery:jq,document,HTMLFormElement:Form,_zxcvbnSettings:{src:'/native-zxcvbn.js'},Promise,Error};vm.runInNewContext(code,context);
 return {listeners,scripts,button,context,input,form,submit:()=>listeners.submit({target:form,submitter:button,preventDefault(){prevented++},stopImmediatePropagation(){}}),stats:()=>({submits,prevented}),loaded:()=>{context.window.zxcvbn=()=>({score:weak?0:4});document.querySelectorAll=()=>[input];scripts.at(-1).onload()}};
}
function check(ok,label){assert.ok(ok,label);count++;console.log('PASS '+label)}
let h=harness({native:false});h.listeners.focusin({target:h.input});check(h.scripts.length===0,'ordinary login password does not fetch scorer');
h=harness();check(h.scripts.length===0,'blank page does not fetch scorer on window load');h.listeners.focusin({target:h.input});h.listeners.input({target:h.input});check(h.scripts.length===1,'native password interactions share one scorer load');
h.submit();check(h.stats().prevented===1&&h.stats().submits===0,'native password submit waits for scorer');h.loaded();await Promise.resolve();await Promise.resolve();check(h.stats().submits===1,'native validation replays once after strong score loads');check(!h.form.dataset.rgPasswordPending,'busy state cleared');
h=harness({weak:true});h.submit();h.loaded();await Promise.resolve();await Promise.resolve();check(h.button.disabled&&h.stats().submits===0,'native weak-password disabled submit is not bypassed');
h=harness();h.submit();h.scripts[0].onerror();await Promise.resolve();await Promise.resolve();check(h.stats().submits===0&&!h.form.dataset.rgPasswordPending,'failed checker never submits password form');h.submit();check(h.scripts.length===2,'checker failure can be retried');
h=harness({prefill:true});check(h.scripts.length===1,'prefilled native new-password control eagerly validates');
h=harness();h.context.window.zxcvbn=()=>({score:4});h.submit();check(h.stats().prevented===0,'already loaded native scorer keeps normal submit flow');
console.log(count+' password loading/security regression checks passed');

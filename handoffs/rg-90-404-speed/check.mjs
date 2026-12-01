import fs from 'node:fs';import vm from 'node:vm';import assert from 'node:assert/strict';
import {PHP,loadPHPRuntime} from '../store-corrections/runtime/node_modules/@php-wasm/universal/index.js';
import {getPHPLoaderModule} from '../store-corrections/runtime/node_modules/@php-wasm/node-8-2/index.js';
let checks=0;const ok=(v,n)=>{assert(v,n);checks++;console.log('PASS '+n)};
const js=fs.readFileSync('error404-speed/work/cart.js','utf8'),old=fs.readFileSync('error404-speed/before/cart.js','utf8'),start=js.indexOf('// RG-90: recovery'),end=js.indexOf('else ready=refresh().then',start),block=js.slice(start,end)+'else ready=null;';
ok(js.slice(0,start)===old.slice(0,old.indexOf('ready=refresh().then')),'cart handlers and security paths byte-preserved');ok(js.slice(end+5)===old.slice(old.indexOf('ready=refresh().then')),'normal eager startup byte-preserved');
function fixture(refresh,server=null,is404=true){let x={document:{body:{classList:{contains:()=>is404}}},Promise,server,ready:null,refresh};vm.runInNewContext(block,x);return x;}
let calls=0;let x=fixture(()=>{calls++;return Promise.resolve({lines:[]})});ok(calls===0,'404 does not request cart at boot');await Promise.all([x.ready,x.ready]);ok(calls===1,'concurrent first cart use shares one read');await x.ready;ok(calls===1,'completed cart read reused');
let retries=0;x=fixture(()=>++retries===1?Promise.reject(Error('temporary')):Promise.resolve({ok:true}));await assert.rejects(Promise.resolve(x.ready));ok((await x.ready).ok&&retries===2,'failed first cart read retries');
x=fixture(()=>{throw Error('duplicate')},{already:true});ok((await x.ready).already,'already hydrated cart avoids duplicate read');x=fixture(()=>{},null,false);ok(x.ready===null,'lazy path restricted to404');
const php=new PHP(await loadPHPRuntime(await getPHPLoaderModule()));for(const n of ['site-shell.php','performance.php'])php.writeFile('/'+n,fs.readFileSync('error404-speed/work/'+n,'utf8'));
let r=await php.run({code:"<?php foreach(['/site-shell.php','/performance.php']as $p)token_get_all(file_get_contents($p),TOKEN_PARSE);echo 'PHP '.PHP_VERSION.' syntax passed';"});ok(!r.errors&&r.exitCode===0,r.text);
php.writeFile('/fixture.php',fs.readFileSync('error404-speed/fixture.php','utf8'));r=await php.run({scriptPath:'/fixture.php'});ok(!r.errors&&r.exitCode===0,r.text||r.errors);php.exit();console.log('TOTAL '+checks+' checks passed');

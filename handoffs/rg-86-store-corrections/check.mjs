import fs from 'node:fs';import path from 'node:path';
import {PHP,loadPHPRuntime} from './runtime/node_modules/@php-wasm/universal/index.js';
import {getPHPLoaderModule} from './runtime/node_modules/@php-wasm/node-8-2/index.js';
const php=new PHP(await loadPHPRuntime(await getPHPLoaderModule()));php.mkdir('/work');let files=[];
function copy(src,dst){for(const n of fs.readdirSync(src)){const p=path.join(src,n),v=dst+'/'+n;if(fs.statSync(p).isDirectory()){php.mkdir(v);copy(p,v);}else if(n.endsWith('.php')){php.writeFile(v,fs.readFileSync(p,'utf8'));files.push(v);}}}copy('store-corrections/work','/work');
const syntax=await php.run({code:'<?php foreach('+JSON.stringify(files).replaceAll('"',"'")+' as $f){token_get_all(file_get_contents($f),TOKEN_PARSE);}echo "PHP ".PHP_VERSION." parsed '+files.length+' files";'});console.log(syntax.text);if(syntax.errors)throw Error(syntax.errors);
php.writeFile('/tests.php',fs.readFileSync('store-corrections/tests.php','utf8'));const r=await php.run({scriptPath:'/tests.php'});console.log(r.text);if(r.errors||r.exitCode)throw Error(r.errors||'test exit '+r.exitCode);php.exit();

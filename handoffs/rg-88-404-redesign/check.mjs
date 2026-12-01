import fs from 'node:fs';
import {PHP,loadPHPRuntime} from '../store-corrections/runtime/node_modules/@php-wasm/universal/index.js';
import {getPHPLoaderModule} from '../store-corrections/runtime/node_modules/@php-wasm/node-8-2/index.js';
const php=new PHP(await loadPHPRuntime(await getPHPLoaderModule()));php.writeFile('/site-shell.php',fs.readFileSync('error404-redesign/site-shell.php','utf8'));
const r=await php.run({code:`<?php token_get_all(file_get_contents('/site-shell.php'),TOKEN_PARSE); echo 'PHP '.PHP_VERSION.' syntax passed';`});console.log(r.text);if(r.errors||r.exitCode)throw Error(r.errors);php.exit();

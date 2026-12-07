import fs from 'node:fs';
import {PHP,loadPHPRuntime} from '@php-wasm/universal';
import {getPHPLoaderModule} from '@php-wasm/node-8-2';
const php=new PHP(await loadPHPRuntime(await getPHPLoaderModule()));
const source=fs.readFileSync(process.env.RG114_SOURCE||new URL('../source/performance-after.php',import.meta.url),'utf8');
php.writeFile('/delivery.php','<?php\n'+source.slice(source.indexOf('final class RG_Site_Delivery {')));
for(const p of ['/content','/content/plugins','/content/plugins/woo-product-variation-gallery','/content/plugins/woo-product-variation-gallery/assets','/content/plugins/woo-product-variation-gallery/assets/js','/content/uploads'])php.mkdir(p);
php.writeFile('/content/plugins/header.css','a{color:red;background:url(font.woff)}');php.writeFile('/content/plugins/import.css','@import "other.css";a{color:red}');php.writeFile('/content/plugins/large.css','a'.repeat(327681));php.writeFile('/content/plugins/woo-product-variation-gallery/assets/js/rtwpvg.min.js','vendor bytes');
php.writeFile('/vendor.min.js',fs.readFileSync(new URL('./rtwpvg.min.js',import.meta.url)));php.writeFile('/vendor.js',fs.readFileSync(new URL('./rtwpvg.js',import.meta.url)));
let test=fs.readFileSync(process.env.RG114_PHP_TESTS||new URL('../php-tests.php',import.meta.url),'utf8');
test+=String.raw`
$upload_error=false;$deny_dir=false;
function wp_upload_dir(...$args){global $upload_error,$deny_dir;return ['basedir'=>$deny_dir?'/blocked':'/content/uploads','baseurl'=>'https://testarea.roungroun.com/wp-content/uploads','error'=>$upload_error];}
function wp_mkdir_p($dir){global $deny_dir;return !$deny_dir&&mkdir($dir,0755,true);}
$context='product';$vendor='/content/plugins/woo-product-variation-gallery/assets/js/rtwpvg.min.js';copy('/vendor.min.js',$vendor);clearstatcache(true,$vendor);
$compiled=RG_Site_Delivery::asset_version($u,'rtwpvg');
check(str_contains($compiled,'/roun-groun-delivery/radius-'),'known minified vendor compiles on owned product');
$target='/content/uploads/roun-groun-delivery/'.basename(parse_url($compiled,PHP_URL_PATH));
check(is_file($target)&&str_contains(file_get_contents($target),'rgps-gallery-shell'),'compiled static file contains guard');
check(hash_file('sha256',$vendor)==='a127e3eb1d88d2a9ec8a71655acbead7c86ecd12e53d369855dc757966333771','installed vendor source untouched');
check(str_contains($compiled,'other=kept'),'compiled asset retains unrelated query values');
check(RG_Site_Delivery::asset_version($u,'rtwpvg')===$compiled,'identical bytes reuse identical static URL');
file_put_contents($target,'corrupt');RG_Site_Delivery::asset_version($u,'rtwpvg');check(str_contains(file_get_contents($target),'rgps-gallery-shell'),'damaged compiled file rebuilt atomically');
$unmin=str_replace('.min.js','.js',$u);$file=str_replace('.min.js','.js',$vendor);copy('/vendor.js',$file);check(str_contains(RG_Site_Delivery::asset_version($unmin,'rtwpvg'),'/roun-groun-delivery/radius-'),'reviewed nonminified vendor compiles');
$upload_error='Unavailable';check(!str_contains(RG_Site_Delivery::asset_version($u,'rtwpvg'),'/roun-groun-delivery/'),'upload failure retains native source');$upload_error=false;
$deny_dir=true;check(!str_contains(RG_Site_Delivery::asset_version($u,'rtwpvg'),'/roun-groun-delivery/'),'unwritable cache retains native source');$deny_dir=false;
file_put_contents($vendor,file_get_contents($vendor)."\n");check(!str_contains(RG_Site_Delivery::asset_version($u,'rtwpvg'),'/roun-groun-delivery/'),'changed vendor bytes fall back to native source');
$context='info';check(RG_Site_Delivery::gallery_asset($u,$file)===$u,'non-product route does not compile');
echo "11 static adapter checks passed\n";
`;
php.writeFile('/tests.php',test);const r=await php.run({scriptPath:'/tests.php'});console.log(r.text);if(r.errors||r.exitCode)throw Error(r.errors||r.text);php.exit();

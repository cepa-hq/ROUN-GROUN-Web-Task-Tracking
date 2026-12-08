<?php
$context='info';$own=true;
$u=includes_url('js/jquery/jquery.min.js').'?ver=3.7.1';
$tag='<script id="jquery-core-js" nonce="csp" src="'.$u.'"></script>';
$out=RG_Site_Delivery::blocking_script($tag,'jquery-core',$u);
check(str_contains($out,'window.jQuery')&&!str_contains($out,' src=')&&str_contains($out,'nonce="csp"'),'core JS identical local bytes with nonce and no network dependency');
check(str_contains($out,'id="jquery-core-js"'),'native script identity retained');
foreach(['async','defer','nomodule','integrity="sha384-test"','onload="ready()"','type="module"'] as $attribute){
 $modified=str_replace('<script ','<script '.$attribute.' ',$tag);
 check(RG_Site_Delivery::blocking_script($modified,'jquery-core',$u)===$modified,'retains script with '.$attribute);
}
check(RG_Site_Delivery::blocking_script($tag,'gateway',$u)===$tag,'gateway script unchanged');
$foreign=str_replace('testarea.roungroun.com','cdn.example',$u);
check(RG_Site_Delivery::blocking_script(str_replace($u,$foreign,$tag),'jquery-core',$foreign)===str_replace($u,$foreign,$tag),'foreign script source unchanged');
check(RG_Site_Delivery::blocking_script(str_replace($u,$foreign,$tag),'jquery-core',$u)===str_replace($u,$foreign,$tag),'HTML tag CDN rewrite respected');
$own=false;check(RG_Site_Delivery::blocking_script($tag,'jquery-core',$u)===$tag,'unowned route unchanged');$own=true;
file_put_contents('/core/wp-includes/js/jquery/jquery.min.js','"</script>"');check(RG_Site_Delivery::blocking_script($tag,'jquery-core',$u)===$tag,'closing script content stays external');
unlink('/core/wp-includes/js/jquery/jquery.min.js');check(RG_Site_Delivery::blocking_script($tag,'jquery-core',$u)===$tag,'missing core file keeps native loading');
file_put_contents('/core/wp-includes/js/jquery/jquery.min.js',str_repeat('x',262145));clearstatcache();check(RG_Site_Delivery::blocking_script($tag,'jquery-core',$u)===$tag,'script inline budget enforced');
check(RG_Site_Delivery::local_asset(content_url('../outside.js'),'js')===false,'asset path traversal rejected');
check(RG_Site_Delivery::local_asset(content_url('plugins/header.css'),'js')===false,'wrong asset extension rejected');
$native='<link rel="stylesheet" media="screen" nonce="style" href="'.content_url('plugins/header.css').'">';
foreach(['account','cart','checkout','product'] as $route){$context=$route;$value=RG_Site_Delivery::style($native,'woocommerce-general');check(str_contains($value,'data-rg-initial-style')&&str_contains($value,'media="screen"')&&str_contains($value,'nonce="style"'),'native '.$route.' CSS remains present at original cascade');}
$context='info';$dequeued=[];$contextText='custom content';RG_Site_Delivery::trim();check(in_array('css:woocommerce-general',$dequeued),'custom information drops unused native Woo styles');check(!in_array('js:woocommerce',$dequeued),'commerce script registrations retained');
foreach(['[woocommerce_checkout]','[products]','<!-- wp:woocommerce/cart -->'] as $content){$contextText=$content;$dequeued=[];RG_Site_Delivery::trim();check(!in_array('css:woocommerce-general',$dequeued),'native content embed keeps Woo styles: '.$content);}
$contextText='';foreach(['account','cart','checkout','product'] as $route){$context=$route;$dequeued=[];RG_Site_Delivery::trim();check(!in_array('css:woocommerce-general',$dequeued),'native '.$route.' keeps Woo presentation');}
foreach(['wc-jquery-blockui'=>content_url('/plugins/woocommerce/assets/js/jquery-blockui/jquery.blockUI.min.js'),'jquery-blockui'=>content_url('/plugins/woocommerce/assets/js/jquery-blockui/jquery.blockUI.min.js'),'password-strength-meter'=>admin_url('js/password-strength-meter.min.js')] as $handle=>$url){$html='<script nonce="p" src="'.$url.'"></script>';check(str_contains(RG_Site_Delivery::blocking_script($html,$handle,$url),'data-rg116-inline'),'final PSI blocker inlined: '.$handle);}
check(RG_Site_Delivery::local_asset(admin_url('../outside.js'),'js')===false,'admin asset traversal rejected');
$context='checkout';foreach(['wc-js-cookie'=>'js-cookie/js.cookie.min.js','woocommerce'=>'frontend/woocommerce.min.js','wc-country-select'=>'frontend/country-select.min.js','wc-address-i18n'=>'frontend/address-i18n.min.js','wc-custom-place-order-button'=>'frontend/utils/custom-place-order-button.min.js'] as $handle=>$rel){$url=content_url('/plugins/woocommerce/assets/js/'.$rel);$html='<script id="'.$handle.'-js" nonce="x" data-wp-strategy="defer" src="'.$url.'"></script>';$value=RG_Site_Delivery::blocking_script($html,$handle,$url);check(str_contains($value,'window.nativeWoo=1;')&&str_contains($value,'nonce="x"')&&!str_contains($value,' src='),'native checkout synchronous script preserved inline: '.$handle);}
foreach(['contact-form-7','rg-shipping-page'] as $handle)check(str_contains(RG_Site_Delivery::style($native,$handle),'data-rg-initial-style'),'all-route required stylesheet preserved inline: '.$handle);
echo "$n total delivery and render-blocking checks passed\n";

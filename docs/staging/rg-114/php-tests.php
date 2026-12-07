<?php
define('WP_CONTENT_DIR','/content');
$context='info';$own=true;$dequeued=[];$actions=[];$filters=[];
function add_action(...$a){global $actions;$actions[]=$a;} function add_filter(...$a){global $filters;$filters[]=$a;} function remove_action(...$a){}
function is_admin(){return false;}function is_preview(){return false;}function is_feed(){return false;}function is_embed(){return false;}function wp_doing_ajax(){return false;}function apply_filters($h,$v){return $v;}
function is_account_page(){global $context;return $context==='account';}function is_cart(){global $context;return $context==='cart';}function is_checkout(){global $context;return $context==='checkout';}function is_shop(){global $context;return $context==='shop';}function is_search(){return false;}function is_front_page(){global $context;return $context==='home';}function is_product_taxonomy(){return false;}function is_product(){global $context;return $context==='product';}function is_page($id){global $context;return $context==='wishlist'&&$id===286;}
function get_option($n){return $n==='yith_wcwl_wishlist_page_id'?286:0;}function get_queried_object_id(){return 77;}function rgps_active(){return true;}
class P{function get_image_id(){return 9;}}function wc_get_product($id){return new P;}
class RG_Performance{static function frontend_safe(){global $own;return $own;}}class RGCK_Checkout{static function active(){return is_checkout();}}class RGCS_Studio{}class RGCS_Account{}
function wp_dequeue_script($h){global $dequeued;$dequeued[]='js:'.$h;}function wp_dequeue_style($h){global $dequeued;$dequeued[]='css:'.$h;}
function content_url($s){return 'https://testarea.roungroun.com/wp-content/'.ltrim($s,'/');}function wp_parse_url($u,$part=-1){return $part===-1?parse_url($u):parse_url($u,$part);}
function add_query_arg($k,$v,$url){$p=parse_url($url);parse_str($p['query']??'',$q);$q[$k]=$v;return $p['scheme'].'://'.$p['host'].$p['path'].'?'.http_build_query($q);}
function wp_sanitize_script_attributes($a){$s='';foreach($a as $k=>$v)$s.=' '.$k.'="'.htmlspecialchars($v,ENT_QUOTES).'"';return $s;}
function wp_get_inline_script_tag($js,$a){return '<script'.wp_sanitize_script_attributes($a).'>'.$js.'</script>';}function wp_print_inline_script_tag($js,$a){echo wp_get_inline_script_tag($js,$a);}function esc_url($s){return $s;}
class WP_Http{static function make_absolute_url($v,$href){return dirname($href).'/'.$v;}}
class WP_HTML_Tag_Processor{
 private $html;private $attrs=[];private $tag='';function __construct($s){$this->html=$s;}
 function next_tag($tag){if(!preg_match('/<'.preg_quote($tag,'/').'\b([^>]*)>/i',$this->html,$m))return false;$this->tag=$tag;preg_match_all('/([\w-]+)=["\']([^"\']*)["\']/',$m[1],$a,PREG_SET_ORDER);foreach($a as $x)$this->attrs[$x[1]]=html_entity_decode($x[2]);return true;}
 function get_attribute($k){return $this->attrs[$k]??null;}function set_attribute($k,$v){$this->attrs[$k]=$v;}
 function get_updated_html(){return preg_replace('/<'.preg_quote($this->tag,'/').'\b[^>]*>/i','<'.$this->tag.wp_sanitize_script_attributes($this->attrs).'>',$this->html,1);}
}
require '/delivery.php';
$n=0;function check($v,$s){global $n;$n++;if(!$v)throw new Exception('FAIL '.$s);echo "PASS $s\n";}
$unknown='<link rel="stylesheet" href="https://testarea.roungroun.com/wp-content/plugins/a.css">';check(RG_Site_Delivery::style($unknown,'unrelated')===$unknown,'unknown stylesheet unchanged');
$external='<link rel="stylesheet" href="https://other.example/header.css">';check(RG_Site_Delivery::style($external,'rghc-header')===$external,'external critical stylesheet unchanged');
$missing='<link rel="stylesheet" href="https://testarea.roungroun.com/wp-content/plugins/missing.css">';check(RG_Site_Delivery::style($missing,'rghc-header')===$missing,'missing file preserves external fallback');
$tag='<link id="rghc-header-css" rel="stylesheet" media="screen" nonce="abc" href="https://testarea.roungroun.com/wp-content/plugins/header.css">';$out=RG_Site_Delivery::style($tag,'rghc-header');check(strpos($out,'<style')===0&&str_contains($out,'media="screen"')&&str_contains($out,'nonce="abc"'),'critical CSS same cascade/media/CSP');check(str_contains($out,'color:red')&&str_contains($out,'https://testarea.roungroun.com/wp-content/plugins/font.woff'),'CSS rules and relative URL base preserved');
$parallel=RG_Site_Delivery::style($unknown,'rgcs-account');check(str_contains($parallel,'rel="preload"')&&str_contains($parallel,'as="style"')&&str_contains($parallel,'<noscript>'.$unknown.'</noscript>'),'offscreen auth style nonblocking with no-JS fallback');
$context='account';$out=RG_Site_Delivery::style($unknown,'woocommerce-general');check($out===$unknown,'native visible account Woo CSS remains blocking');
$context='checkout';check(RG_Site_Delivery::style($unknown,'woocommerce-general')===$unknown,'native checkout Woo CSS remains unchanged');
$context='info';check(str_contains(RG_Site_Delivery::style($unknown,'woocommerce-general'),'data-rg-parallel-style'),'hidden native Woo styles deferred on information pages');
$imports='<link rel="stylesheet" href="https://testarea.roungroun.com/wp-content/plugins/import.css">';check(RG_Site_Delivery::style($imports,'rghc-header')===$imports,'import stylesheet safety fallback');
$tooBig='<link rel="stylesheet" href="https://testarea.roungroun.com/wp-content/plugins/large.css">';check(RG_Site_Delivery::style($tooBig,'rghc-header')===$tooBig,'large critical inline budget bounded');
$context='product';$img='<img src="/main.webp" data-src="/full.webp" srcset="/main.webp 750w" width="750" height="750">';$main=RG_Site_Delivery::gallery_image($img,[],null,9,[]);check(str_contains($main,'loading="eager"')&&str_contains($main,'fetchpriority="high"'),'featured gallery image eager/high');check(str_contains($main,'data-src="/full.webp"')&&str_contains($main,'srcset='),'gallery zoom/srcset preserved');$other=RG_Site_Delivery::gallery_image($img,[],null,10,[]);check(str_contains($other,'loading="lazy"')&&str_contains($other,'decoding="async"'),'non-main gallery frame lazy/async');
$context='info';check(RG_Site_Delivery::gallery_image($img,[],null,9,[])===$img,'non-product gallery markup unchanged');
$u='https://testarea.roungroun.com/wp-content/plugins/woo-product-variation-gallery/assets/js/rtwpvg.min.js?ver=123&other=kept';$v=RG_Site_Delivery::asset_version($u,'rtwpvg');check(str_contains($v,'ver=rg114-')&&str_contains($v,'other=kept'),'gallery URL stable with unrelated query preserved');check($v===RG_Site_Delivery::asset_version(str_replace('ver=123','ver=999',$u),'rtwpvg'),'timestamp-only differences converge on same asset URL');check(RG_Site_Delivery::asset_version($u,'other')===$u,'other handles untouched');$off=str_replace('testarea.roungroun.com','cdn.example',$u);check(RG_Site_Delivery::asset_version($off,'rtwpvg')===$off,'foreign/CDN URL not remapped');
$context='wishlist';RG_Site_Delivery::trim();check(in_array('js:yith-wcwl-add-to-wishlist',$dequeued),'custom wishlist removes redundant native React UI root');check(!in_array('js:rgcs-account',$dequeued)&&!in_array('js:rgh-store-ui',$dequeued),'custom wishlist handlers retained');
$dequeued=[];$context='info';RG_Site_Delivery::trim();check(!$dequeued,'unrelated route keeps unknown native UI use');
$context='checkout';RG_Site_Delivery::trim();check(in_array('js:yith-wcwl-add-to-wishlist',$dequeued),'checkout unused wishlist UI removed');
$orig='<script nonce="xyz" src="/zxcvbn-async.js"></script>';$pw=RG_Site_Delivery::password_loader($orig,'zxcvbn-async','/zxcvbn-async.js');check(str_contains($pw,'rg114-password-loader')&&str_contains($pw,'nonce="xyz"'),'password interaction bootstrap preserves CSP nonce');check(RG_Site_Delivery::password_loader($orig,'gateway','/gateway.js')===$orig,'gateway script untouched');
echo "$n delivery checks passed\n";

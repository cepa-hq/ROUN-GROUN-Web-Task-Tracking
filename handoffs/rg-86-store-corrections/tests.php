<?php
define('ABSPATH','/');$actions=[];$filters=[];
function add_action($key,$fn,...$args){$GLOBALS['actions'][$key][]=$fn;}
function add_filter($key,$fn,...$args){$GLOBALS['filters'][$key][]=$fn;}
function esc_html($s){return htmlspecialchars($s,ENT_QUOTES,'UTF-8');}function esc_url($s){return $s;}function wp_kses_post($s){return $s;}function wpautop($s){return '<p>'.$s.'</p>';}
function get_option($k,$d=[]){return $d;}function home_url($s=''){return 'https://example.test'.$s;}
function get_term_by(...$args){return (object)['term_id'=>15];}function is_wp_error($v){return $v instanceof Exception;}
function get_post_type($id){return $id===77?'product':'page';}function wp_get_object_terms(...$args){return $GLOBALS['term_ids']??[];}function wp_remove_object_terms($id,$ids,$tax){$GLOBALS['removed']=$ids;}
function is_product(){return true;}function get_queried_object_id(){return 77;}function wc_get_product($id){return $GLOBALS['product'];}function wc_get_page_id($name){return 6;}
require '/work/plugins/roun-groun-product-studio/includes/config.php';
require '/work/plugins/roun-groun-interface-studio/includes/shop-gallery.php';
$tests=[];function ok($value,$name){if(!$value)throw new Exception('FAILED: '.$name);$GLOBALS['tests'][]=$name;}
class Product {public $c;public $description='[ux_html]old[/ux_html]';public $categories=[15,20];public $type='simple';public $price='1099';public $stock=9;
function __construct(){$this->c=rgps_defaults();$this->c['enabled']=true;$this->c['technical_heading']='Test';$this->c['specs']=[['label'=>'Item Weight','value'=>'70 grams'],['label'=>'Item Length','value'=>'15.5 cm']];$this->c['care_heading']='Care';$this->c['care_html']='Original care';}
function is_type($v){return in_array($this->type,(array)$v,true);}function get_meta($key,$single=true){return $key==='_rgps'?$this->c:[];}function get_description($ctx='view'){return $this->description;}function set_description($v){$this->description=$v;}function get_category_ids($ctx='view'){return $this->categories;}function set_category_ids($v){$this->categories=$v;}}
$p=new Product;$GLOBALS['product']=$p;$before=$actions['woocommerce_before_product_object_save'][0];$before($p);
ok(strpos($p->description,'[ux_')===false,'native description removes old builder source');ok(strpos($p->description,'70 grams')!==false,'native description includes written specification');ok($p->categories===[20],'save removes only redundant Uncategorized');ok($p->price==='1099'&&$p->stock===9,'price and stock untouched');
$first=$p->description;$before($p);ok($first===$p->description,'repeat save is idempotent');$p->c['care_html']='Revised care';$before($p);ok(strpos($p->description,'Revised care')!==false&&strpos($p->description,'Original care')===false,'future Studio change reaches public native description');
$p->c['enabled']=false;$p->description='Native author content';$before($p);ok($p->description==='Native author content','Studio-disabled native content preserved');$p->c['enabled']=true;
ok(rgps_named_category_ids([15])===[15],'sole Uncategorized retained');ok(rgps_named_category_ids([])===[],'no category assignment invented');ok(rgps_named_category_ids([20,43])===[20,43],'named categories retained');ok(rgps_named_category_ids([15,20,43])===[20,43],'multiple named categories retained');
$GLOBALS['term_ids']=[15,20];$actions['set_object_terms'][0](77,[],[],'product_cat');ok($GLOBALS['removed']===[15],'direct taxonomy edit removes only redundant category');unset($GLOBALS['removed']);$actions['set_object_terms'][0](77,[],[],'product_tag');ok(!isset($GLOBALS['removed']),'other taxonomies untouched');
$m=rgps_written_measurements($p->c);ok($m['weight']===0.07&&$m['depth']===15.5,'grams and dimensions normalized');
$m=rgps_written_measurements(['specs'=>[['label'=>'Package weight','value'=>'250 g'],['label'=>'Combined band weight','value'=>'108 g (five bands)']]]);ok($m['weight']===0.108,'package weight does not masquerade as item weight');
$m=rgps_written_measurements(['specs'=>[['label'=>'Whistle diameter','value'=>'7 mm'],['label'=>'Whistle length','value'=>'5.5 cm'],['label'=>'Item weight','value'=>'Not specified']]]);ok($m['width']===0.7&&$m['height']===0.7&&$m['depth']===5.5&&!isset($m['weight']),'whistle diameter converted and unknown weight omitted');
$m=rgps_written_measurements(['specs'=>[['label'=>'Item weight','value'=>'20 g (approximately)']]]);ok($m['weight']===0.02,'owner-confirmed approximate weight normalized');
$data=['Product'=>['@type'=>'Product','weight'=>['value'=>'0.45'],'height'=>['value'=>'5'],'offers'=>['price'=>'1099']]];$r=$filters['rank_math/json_ld'][0]($data);ok($r['Product']['weight']['value']==='0.07'&&!isset($r['Product']['height']),'schema follows written data and omits unknown dimensions');ok($r['Product']['offers']===$data['Product']['offers'],'offers left intact');
$f=$filters['rank_math/sitemap/entry'][0];ok($f(['loc'=>'shop'],'post',(object)['ID'=>6,'post_type'=>'page'])===false,'duplicate shop page omitted');ok($f(['loc'=>'shop'],'ptarchive',(object)['ID'=>6,'post_type'=>'page'])===['loc'=>'shop'],'shop archive retained');ok($f(['loc'=>'product'],'post',(object)['ID'=>77,'post_type'=>'product'])===['loc'=>'product'],'product sitemap entries retained');
echo json_encode(['passed'=>count($tests),'tests'=>$tests],JSON_PRETTY_PRINT);

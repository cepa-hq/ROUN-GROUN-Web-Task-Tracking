<?php
define('ABSPATH','/');
$events=[];$hooks=[];$notices=[];$testProducts=[];
function add_action($h,$c,$p=10,$n=1){global $hooks;$hooks[$h][]=[$c,$p,$n];}
function add_filter($h,$c,$p=10,$n=1){add_action($h,$c,$p,$n);}
function do_action($h,...$args){global $events;$events[]=[$h,$args];}
function absint($v){return abs((int)$v);}
function is_admin(){return false;}
function nocache_headers(){}
function wp_doing_ajax(){return false;}
function wp_unslash($v){return $v;}
function wp_verify_nonce($v,$a){return $v==='fresh-'.$a;}
function wp_create_nonce($a){return 'fresh-'.$a;}
function wc_add_notice($s,$t){global $notices;$notices[]=$s;}
function wc_get_product($id){global $testProducts;return $testProducts[$id]??false;}
function rgps_active($p=null){return (bool)$p;}
function post_password_required($id){return $id===99;}
function wp_get_post_parent_id($id){return $id===1100?1099:0;}
function get_post_type($id){return $id===1100?'product_variation':'product';}
function get_option($s){return 17;}
function wc_get_page_id($s){return 9;}
function wc_get_checkout_url(){return '/checkout/';}
function get_query_var($s){return false;}
function is_account_page(){return false;}
function is_cart(){return false;}
function is_checkout(){return false;}
class WC_Product{
 private $id;private $status;
 function __construct($id,$status='publish'){$this->id=$id;$this->status=$status;}
 function get_id(){return $this->id;}
 function get_parent_id(){return wp_get_post_parent_id($this->id);}
 function get_status(){return $this->status;}
 function is_type($x){return true;}
}
class JsonResult extends Exception{public $success;public $status;public $data;function __construct($s,$d,$c){$this->success=$s;$this->data=$d;$this->status=$c;}}
function wp_send_json_success($v,$c=200){throw new JsonResult(true,$v,$c);}
function wp_send_json_error($v,$c=400){throw new JsonResult(false,$v,$c);}
function check($v,$name){if(!$v)throw new Exception('FAIL '.$name);global $passed;$passed[]=$name;}
$passed=[];
require '/buy.php';
require '/policy.php';
$testProducts[77]=new WC_Product(77);$testProducts[99]=new WC_Product(99);$testProducts[88]=new WC_Product(88,'draft');
$_SERVER['REQUEST_METHOD']='POST';$_POST=['rgps_buy_now'=>'77','rgps_buy_nonce'=>'expired','add-to-cart'=>77];$_REQUEST=$_POST;
RGPS_Buy_Now::prepare();
check(!isset($_POST['add-to-cart'])&&!isset($_REQUEST['add-to-cart']),'expired native form cannot add');
check(count($notices)===1,'expired native form explains retry');
check(RGPS_Buy_Now::redirect('/product/')==='/product/','expired native form has no purchase intent');
$_POST=['product_id'=>'77'];
try{RGPS_Buy_Now::fresh_token();}catch(JsonResult $r){check($r->success&&$r->data['nonce']==='fresh-rgps_buy_77','token minted for requested published product');}
foreach(['88','99','0','77x'] as $id){$_POST=['product_id'=>$id];try{RGPS_Buy_Now::fresh_token();}catch(JsonResult $r){check(!$r->success&&$r->status===404,'unavailable token rejected '.$id);}}
$_SERVER['REQUEST_METHOD']='GET';try{RGPS_Buy_Now::fresh_token();}catch(JsonResult $r){check(!$r->success&&$r->status===405,'token endpoint requires POST');}
$_SERVER['REQUEST_METHOD']='POST';$_POST=['rgps_buy_now'=>'77','rgps_buy_nonce'=>'fresh-rgps_buy_77'];$_REQUEST=$_POST;RGPS_Buy_Now::prepare();
check($_POST['add-to-cart']===77&&$_REQUEST['add-to-cart']===77,'fresh token delegates native cart input');
check(RGPS_Buy_Now::redirect('/product/')==='/checkout/','fresh token sets checkout intent');
check(count(array_filter($events,fn($e)=>$e[0]==='woocommerce_add_to_cart'))===0,'token and prepare never mutate cart');
foreach(['/rgh/v1/catalogue','/rgfs/v1/context','/wc/store/v1/cart'] as $route){check(RG_Commerce_Cache::live_route($route),'dynamic boundary '.$route);}
check(!RG_Commerce_Cache::live_route('/rgh-other/v1/test'),'namespace matching is bounded');
class RequestStub{function get_route(){return '/rgh/v1/catalogue';}}
class ResponseStub{public $headers=[];function header($k,$v){$this->headers[$k]=$v;}}
$sentinel=new stdClass();$events=[];
check(RG_Commerce_Cache::rest($sentinel,null,new RequestStub())===$sentinel,'REST policy preserves native dispatch');
RG_Commerce_Cache::rest_headers(new ResponseStub(),null,new RequestStub());
check(!$events,'internal REST calls do not disable public HTML cache');
define('REST_REQUEST',true);
RG_Commerce_Cache::rest($sentinel,null,new RequestStub());
check(count(array_filter($events,fn($e)=>$e[0]==='litespeed_control_set_nocache'))===1,'incoming REST explicitly disables LiteSpeed cache');
$response=new ResponseStub();RG_Commerce_Cache::rest_headers($response,null,new RequestStub());check(str_contains($response->headers['Cache-Control'],'no-store'),'REST response stays private');
$events=[];$p=new WC_Product(1100);check(RG_Commerce_Cache::product_tag('699',$p)==='699','cache tag preserves product value');RG_Commerce_Cache::product_tag('699',$p);
$tagged=array_column(array_filter($events,fn($e)=>$e[0]==='litespeed_tag_add_post'),1);
check($tagged===[[1100],[1099]],'variation and parent tags deduplicated');
$events=[];RG_Commerce_Cache::product_changed(1100);RG_Commerce_Cache::product_changed($p);RG_Commerce_Cache::purge_changes();RG_Commerce_Cache::purge_changes();
$purged=array_column(array_filter($events,fn($e)=>$e[0]==='litespeed_purge_post'),1);check($purged===[[1100],[1099],[17],[9]],'product parent homepage shop invalidated once per batch');
check($hooks['shutdown'][0][1]===-100,'purges precede LiteSpeed shutdown headers');
check(isset($hooks['litespeed_purge_finalize']),'early REST finalization covered');
echo count($passed).' root-cause regression checks passed'."\n";

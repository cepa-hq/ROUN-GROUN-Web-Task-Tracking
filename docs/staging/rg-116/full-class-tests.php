<?php
function wp_json_encode($x){return json_encode($x);}
function get_option($key,$fallback=false){return $fallback;}
function get_post_meta($id){return array();}
$post=(object)array('ID'=>1,'post_content'=>'native [woocommerce_cart]');
require '/actual-performance.php';
$method=new ReflectionMethod('RG_Performance','context_content');
if(!$method->isPublic() || !$method->isStatic())throw new Exception('Shared context helper is not callable across classes');
echo "PASS actual-class shared helper visibility\n";
if(strpos(RG_Performance::context_content(),'[woocommerce_cart]')===false)throw new Exception('Actual context helper lost native embed');
echo "PASS actual-class native embed collection\n";

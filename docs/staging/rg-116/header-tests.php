<?php
define('HOUR_IN_SECONDS',3600);$cache=[];$lookups=0;
function wp_cache_get($key,$group){global $cache;return $cache[$key]??false;}
function wp_cache_set($key,$value,$group,$ttl){global $cache;$cache[$key]=$value;}
function attachment_url_to_postid($url){global $lookups;$lookups++;return str_ends_with($url,'transparent-05-copy.png')?265:0;}
function wp_get_attachment_metadata($id){return ['file'=>'2025/01/transparent-05-copy.png','sizes'=>['large'=>['file'=>'transparent-05-copy-1024x204.png']]];}
function wp_get_attachment_image_srcset($id,$size){return $id===265?'small.png 300w, large.png 1024w':false;}
function wp_parse_url($u,$part=-1){return $part===-1?parse_url($u):parse_url($u,$part);}
$c=['logo'=>'https://testarea.roungroun.com/wp-content/uploads/2025/01/transparent-05-copy-1024x204.png','logo_width'=>201,'mobile_logo_width'=>154];
include '/logo.php';if($logo_id!==265||!$logo_srcset)throw new Exception('Resized logo lookup failed');echo "PASS existing resized logo resolves to native responsive sizes\n";
if($logo_sizes!=='(max-width:340px) 140px, (max-width:500px) 154px, (max-width:1024px) 190px, 201px')throw new Exception('Breakpoint mismatch');echo "PASS responsive sizes match header CSS widths\n";
$before=$lookups;include '/logo.php';if($lookups!==$before)throw new Exception('Public cache missed');echo "PASS URL-specific public lookup cache reused\n";
$c['logo']='https://testarea.roungroun.com/wp-content/uploads/2025/01/transparent-05-copy.png';include '/logo.php';if($logo_id!==265)throw new Exception('Original failed');echo "PASS original configured attachment works\n";
$c['logo']='https://cdn.example/custom-logo.png';include '/logo.php';if($logo_srcset!==false)throw new Exception('External logo modified');echo "PASS unknown external logo keeps configured fallback\n";
$c['logo']='https://testarea.roungroun.com/wp-content/uploads/2025/01/transparent-05-copy-500x100.png';include '/logo.php';if($logo_id!==0||$logo_srcset!==false)throw new Exception('Ambiguous filename remapped');echo "PASS unverified derivative name does not remap artwork\n";
echo "6 header responsive image checks passed\n";

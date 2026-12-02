<?php
function ck($v,$m){if(!$v)throw new Exception($m);echo "PASS $m\n";}
function esc_attr($s){return htmlspecialchars((string)$s,ENT_QUOTES);}function esc_html($s){return esc_attr($s);}function esc_url($s){return esc_attr($s);}
function wp_kses_post($s){return $s;}function wp_strip_all_tags($s){return strip_tags($s);}
function wc_get_page_permalink($s){return 'https://example.invalid/my-account/';}function home_url($s){return 'https://example.invalid'.$s;}
function get_site_icon_url($s){return 'https://example.invalid/rg-logo.png';}function get_bloginfo($s){return 'en-US';}
function get_option($s,$default=''){return 'Roun Groun';}function apply_filters($hook,$value,...$a){return $value;}
function did_action($h){return 0;}function add_filter(...$a){$GLOBALS['filters'][]=$a;}function add_action(...$a){$GLOBALS['actions'][]=$a;}function remove_action(...$a){$GLOBALS['removed'][]=$a;}
function wc_get_product($id){return null;}
class WC_Email {public $id;public $email_type;function style_inline($s){return $s;}}
class Mailer{}class Woo{function mailer(){return new Mailer;}}function WC(){return new Woo;}
class WC_Order{public $customer=1;function get_edit_order_url(){return 'https://example.invalid/admin-order';}function get_customer_id(){return $this->customer;}function get_view_order_url(){return 'https://example.invalid/account-order';}function get_checkout_order_received_url(){return 'https://example.invalid/guest-order';}}
require '/email-class.php';
RGCK_Email_Design::boot();$names=array_merge(array_column($GLOBALS['filters'],0),array_column($GLOBALS['actions'],0));ck(!array_filter($names,fn($n)=>preg_match('/enabled|recipient|subject|status_changed|payment|send|trigger/',$n)),'presentation hooks only');
$plain=['plain_text'=>true,'show_image'=>false];ck(RGCK_Email_Design::images($plain)===$plain,'plain item args unchanged');ck(RGCK_Email_Design::images(['plain_text'=>false])['image_size']===[72,72],'HTML thumbnail size72');
$mailer=new Mailer;RGCK_Email_Design::install_shell($mailer);ck(count($GLOBALS['removed'])===2&&$GLOBALS['removed'][0][1][0]===$mailer&&$GLOBALS['removed'][1][1][0]===$mailer,'only exact native HTML wrapper callbacks removed');
ck(!in_array('woocommerce_email_footer_text',$names),'plain footer text filters not changed');
$o=new WC_Order;ob_start();RGCK_Email_Design::order_button($o,false,true,null);ck(ob_get_clean()==='','plain CTA emits no markup');
ob_start();RGCK_Email_Design::order_button($o,false,false,null);ck(strpos(ob_get_clean(),'account-order')!==false,'registered CTA uses native account URL');
$o->customer=0;ob_start();RGCK_Email_Design::order_button($o,false,false,null);ck(strpos(ob_get_clean(),'guest-order')!==false,'guest CTA uses native verified order URL');
ob_start();RGCK_Email_Design::order_button($o,true,false,null);ck(strpos(ob_get_clean(),'admin-order')!==false,'manager CTA uses native edit URL');
ob_start();RGCK_Email_Design::header('<unsafe>',(object)['id'=>'customer_processing_order']);RGCK_Email_Design::email_footer();$s=ob_get_clean();ck(strpos($s,'&lt;unsafe&gt;')!==false,'heading escaped');ck(strpos($s,'transparent-05-copy-1024x204.png')!==false&&strpos($s,'46ee5a2b784aa6f44a7a.png')!==false,'original website logos used');ck(strpos($s,'rg-logo.png')===false&&strpos($s,'ROUN<br>GROUN')===false,'no favicon or retyped substitute');ck(strpos($s,'rg94-art')===false&&strpos($s,'<svg')===false,'no cartoon motif or SVG illustration');ck(strpos($s,'#d7ff71')===false&&strpos($s,'#ff99b5')===false&&strpos($s,'#86ddff')===false,'nonbrand colours removed');ck(substr_count($s,'<!DOCTYPE')===1&&substr_count($s,'</html>')===1,'one matched HTML wrapper');
foreach(['placed','hold','cancelled','shipped','completed','refunded','failed','manager','account','reset']as$key){$html=RGCK_Email_Design::sample_html($key);ck(strpos($html,'transparent-05-copy-1024x204.png')!==false&&strpos($html,'</html>')!==false&&strpos($html,'<script')===false,"$key branded sample renders");if($key==='completed')ck(strpos($html,'Shipped')===false,'completed not relabelled shipped');}

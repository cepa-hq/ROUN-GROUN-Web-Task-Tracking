<?php
function ck($v,$m){if(!$v)throw new Exception($m);echo "PASS $m\n";}
function esc_attr($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function esc_html($s){return esc_attr($s);} function esc_url($s){return esc_attr($s);}
function wp_kses_post($s){return $s;} function wc_get_page_permalink($s){return 'https://example.invalid/my-account/';}
function home_url($s){return 'https://example.invalid'.$s;}
function add_filter(...$a){$GLOBALS['filters'][]=$a;} function add_action(...$a){$GLOBALS['actions'][]=$a;}
function wc_get_product($id){return null;}
class WC_Email {public $id; public $email_type;function style_inline($s){return $s;}}
class Mailer {function email_header($h){echo '<!doctype html><html><body><h1>'.esc_html($h).'</h1>';}
function email_footer(){RGCK_Email_Design::before_template('emails/email-footer.php');echo RGCK_Email_Design::footer('Roun Groun – {WooCommerce}');RGCK_Email_Design::after_template('emails/email-footer.php');echo '</body></html>';}}
class Woo {function mailer(){return new Mailer;}} function WC(){return new Woo;}
require '/email-class.php';
RGCK_Email_Design::boot();
$names=array_merge(array_column($GLOBALS['filters'],0),array_column($GLOBALS['actions'],0));
ck(!array_filter($names,fn($n)=>preg_match('/enabled|recipient|subject|status_changed|payment|send|trigger/',$n)),'no transport, trigger, enabled or recipient hooks');
$plain=['plain_text'=>true,'show_image'=>false,'image_size'=>[32,32]];
ck(RGCK_Email_Design::images($plain)===$plain,'plain item arguments unchanged');
ck(RGCK_Email_Design::images(['plain_text'=>false])['show_image']===true,'HTML product images enabled');
ck(RGCK_Email_Design::footer('Native footer')==='Native footer','plain footer without email object unchanged');
RGCK_Email_Design::before_template('emails/email-footer.php');ck(strpos(RGCK_Email_Design::footer('Roun Groun – {WooCommerce}'),'woocommerce')===false,'HTML native vendor footer replaced');
ck(strpos(RGCK_Email_Design::footer('Custom merchant footer'),'Custom merchant footer')===0,'custom footer retained');
RGCK_Email_Design::after_template('emails/email-footer.php');ck(RGCK_Email_Design::footer('Native footer')==='Native footer','footer context restored');
ob_start();RGCK_Email_Design::status('Unknown',(object)['id'=>'third_party']);ck(ob_get_clean()==='','unknown email does not get invented status');
ob_start();RGCK_Email_Design::status('Complete',(object)['id'=>'customer_completed_order']);$s=ob_get_clean();ck(strpos($s,'Order complete')!==false&&strpos($s,'Shipped')===false,'completed not relabelled shipped');
$css=RGCK_Email_Design::styles('native{}');ck(strpos($css,"native{}\nbody")===0,'CSS starts on real newline');
foreach(['placed','hold','cancelled','shipped','completed','refunded','failed','manager','account','reset']as$key){$html=RGCK_Email_Design::sample_html($key);ck(strpos($html,'<html>')!==false&&strpos($html,'</html>')!==false&&strpos($html,'<script')===false,"$key sample renders without sending");}

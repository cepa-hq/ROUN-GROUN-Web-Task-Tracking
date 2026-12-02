<?php
/**
 * Plugin Name: Roun Groun Checkout Studio
 * Description: Theme-independent, editable WooCommerce checkout with native payments, coupons and shipping. No payment credentials stored here.
 * Version: 1.3.7
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Author: Roun Groun
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;
define('RGCK_VERSION', '1.3.7');
define('RGCK_DIR', __DIR__.'/');
define('RGCK_URL', plugin_dir_url(__FILE__));
require_once RGCK_DIR.'includes/settings.php';
require_once RGCK_DIR.'includes/admin.php';
require_once RGCK_DIR.'includes/results.php';
require_once RGCK_DIR.'includes/checkout.php';
require_once RGCK_DIR.'includes/fields.php';
require_once RGCK_DIR.'includes/cart.php';
add_action('before_woocommerce_init', static function(){
    if(class_exists('Automattic\WooCommerce\Utilities\FeaturesUtil')){
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables',__FILE__,true);
    }
});
add_action('plugins_loaded', static function(){
    RGCK_Admin::boot();
    if(!class_exists('WooCommerce'))return;
    RGCK_Checkout::boot();RGCK_Results::boot();RGCK_Fields::boot();RGCK_Cart::boot();
    RGCK_Email_Design::boot();
}, 300);

/**
 * RG-92 / RG-94, 2 Dec 2026: presentation only, inside existing Checkout Studio.
 * Native Woo templates still own items, totals, addresses, notes and secure URLs.
 * Never call trigger(), send(), save(), payment or order-status APIs here.
 * Enabling an email, transport configuration and dispatch events are separate.
 * Removing this class/boot call restores native presentation; no DB migration.
 * RG-94 changes shell/sections/CTA only after owner visual feedback; no mail is sent.
 */
final class RGCK_Email_Design {
    // RG-94: HTML shell only. Core body templates and plain alternatives stay native.
    public static function boot() {
        add_filter('woocommerce_email_styles', array(__CLASS__, 'styles'), 30, 2);
        add_filter('woocommerce_email_order_items_args', array(__CLASS__, 'images'), 30);
        add_action('woocommerce_email', array(__CLASS__, 'install_shell'), 30);
        if (did_action('woocommerce_email')) self::install_shell(WC()->mailer());
        add_action('woocommerce_email_after_order_table', array(__CLASS__, 'order_button'), 30, 4);
        add_action('admin_menu', array(__CLASS__, 'menu'), 40);
        add_action('admin_init', array(__CLASS__, 'frame'));
    }

    /** WC_Emails registers this action after its own wrapper callbacks. Remove only
     * those two exact callbacks; never remove third-party content or sending hooks.
     * Plain templates do not call HTML wrapper hooks; their content is untouched.
     */
    public static function install_shell($mailer) {
        remove_action('woocommerce_email_header', array($mailer, 'email_header'), 10);
        remove_action('woocommerce_email_footer', array($mailer, 'email_footer'), 10);
        add_action('woocommerce_email_header', array(__CLASS__, 'header'), 10, 2);
        add_action('woocommerce_email_footer', array(__CLASS__, 'email_footer'), 10, 1);
    }

    public static function images($args) {
        if (empty($args['plain_text'])) {
            $args['show_image'] = true;
            $args['image_size'] = array(80, 80);
        }
        return $args;
    }

    /** Event labels follow email IDs, never infer payment or delivery from a heading. */
    private static function labels() {
        return array(
            'customer_processing_order' => array('Order received', '#176954', '#e7f3ec'),
            'customer_on_hold_order' => array('On hold', '#825216', '#fff1d9'),
            'customer_cancelled_order' => array('Cancelled', '#963d49', '#fbecef'),
            'customer_failed_order' => array('Payment needs attention', '#963d49', '#fbecef'),
            'customer_completed_order' => array('Order complete', '#345c8b', '#eaf1fb'),
            'customer_refunded_order' => array('Refund update', '#66508a', '#f1ecf9'),
            'customer_invoice' => array('Order details', '#72383d', '#f6edeb'),
            'customer_note' => array('Order update', '#345c8b', '#eaf1fb'),
            'customer_new_account' => array('Your account', '#176954', '#e7f3ec'),
            'customer_reset_password' => array('Account security', '#66508a', '#f1ecf9'),
            'new_order' => array('New order · Store team', '#176954', '#e7f3ec'),
            'cancelled_order' => array('Cancelled · Store team', '#963d49', '#fbecef'),
            'failed_order' => array('Failed order · Store team', '#963d49', '#fbecef'),
            // Gallery only: not a registered email, order status or sending hook.
            'rgck_shipped_sample' => array('Shipped', '#345c8b', '#eaf1fb'),
        );
    }

    private static $active_email = null;

    /** Vivid accents are decoration; status always has visible words. */
    private static function theme($email = null) {
        $id = is_object($email) && isset($email->id) ? $email->id : '';
        $labels = self::labels();
        $label = isset($labels[$id]) ? $labels[$id][0] : 'Roun Groun update';
        $accent = '#d7ff71'; $soft = '#f2f9dd'; $symbol = '&#10003;';
        if (strpos($id, 'cancelled') !== false || strpos($id, 'failed') !== false) {
            $accent = '#ff99b5'; $soft = '#fff0f5'; $symbol = '&#215;';
        } elseif ($id === 'rgck_shipped_sample' || strpos($id, 'completed') !== false) {
            $accent = '#86ddff'; $soft = '#eaf7ff'; $symbol = '&#10003;';
        } elseif (strpos($id, 'refund') !== false || strpos($id, 'password') !== false) {
            $accent = '#c8b6ff'; $soft = '#f3efff'; $symbol = '&#10003;';
        } elseif (strpos($id, 'hold') !== false) {
            $accent = '#ffd778'; $soft = '#fff7e5'; $symbol = '&#8212;';
        }
        return array('label'=>$label, 'accent'=>$accent, 'soft'=>$soft, 'symbol'=>$symbol);
    }

    /** Rich, email-safe table shell. Rounded corners are progressive decoration;
     * flat colours, text, logo alt text and reading order work without CSS effects.
     * No external font, JavaScript, animated GIF, tracking pixel or remote service.
     */
    public static function header($heading, $email = null) {
        self::$active_email = $email;
        $t = self::theme($email);
        $logo = get_site_icon_url(192);
        echo '<!DOCTYPE html><html lang="'.esc_attr(get_bloginfo('language')).'"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Roun Groun</title></head><body style="margin:0;padding:0;background-color:#ece9f5;"><table id="outer_wrapper" role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:28px 12px;"><div id="wrapper" style="width:100%;max-width:640px;margin:0 auto;">';
        echo '<table class="rg94-brand" role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td width="56" style="padding:0 12px 20px 0;">';
        if ($logo) echo '<img src="'.esc_url($logo).'" alt="Roun Groun RG logo" width="48" height="48" style="display:block;border:0;">';
        echo '</td><td style="padding:0 0 20px;font:800 21px/1.15 Arial,Helvetica,sans-serif;letter-spacing:-.8px;color:#362333;">ROUN<br>GROUN</td><td align="right" style="padding:0 0 20px;font:700 12px/1.5 Arial,Helvetica,sans-serif;color:#61556d;">'.esc_html($t['label']).'</td></tr></table>';
        echo '<table id="template_container" role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:24px;overflow:hidden;"><tr><td><table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td width="25%" height="7" bgcolor="#d7ff71"></td><td width="25%" height="7" bgcolor="#ff99b5"></td><td width="25%" height="7" bgcolor="#86ddff"></td><td width="25%" height="7" bgcolor="#c8b6ff"></td></tr></table>';
        echo '<table id="template_header" role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#72383d;"><tr><td id="header_wrapper" class="rg94-hero-copy" style="padding:34px 20px 34px 30px;vertical-align:middle;"><p class="rg94-badge" style="margin:0 0 16px;display:inline-block;background:'.esc_attr($t['accent']).';border-radius:100px;padding:7px 13px;font:700 12px/1.4 Arial,Helvetica,sans-serif;color:#362333;">'.esc_html($t['label']).'</p><h1 style="margin:0;font:700 32px/1.12 Arial,Helvetica,sans-serif;letter-spacing:-1px;color:#ffffff;">'.esc_html($heading).'</h1></td><td class="rg94-art-cell" width="116" style="padding:24px 24px 24px 0;vertical-align:middle;">';
        // A small geometric parcel motif uses tables and real text, not emoji.
        echo '<table class="rg94-art" role="presentation" width="100" cellpadding="0" cellspacing="0" style="border:2px solid #362333;border-radius:20px;background:'.esc_attr($t['accent']).';"><tr><td align="center" height="23" style="border-bottom:2px solid #362333;padding:0;color:#362333;font:700 12px Arial;">RG</td></tr><tr><td align="center" height="71" style="padding:0;font:700 46px/1 Arial,Helvetica,sans-serif;color:#362333;">'.$t['symbol'].'</td></tr></table><table role="presentation" width="100" cellpadding="0" cellspacing="0"><tr><td width="35" height="10"></td><td width="65" height="10" bgcolor="#ff99b5" style="border-radius:0 0 12px 12px;"></td></tr></table></td></tr></table>';
        echo '</td></tr><tr><td id="body_content" style="padding:28px 30px 8px;"><div id="body_content_inner">';
    }

    public static function email_footer($email = null) {
        $email = $email ?: self::$active_email;
        $foot = apply_filters('woocommerce_email_footer_text', get_option('woocommerce_email_footer_text', ''), $email);
        $bare = trim(wp_strip_all_tags((string)$foot));
        echo '</div></td></tr><tr><td class="rg94-help-pad" style="padding:8px 30px 28px;"><table class="rg94-help" role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f0ecff;border:1px solid #e0d8f6;border-radius:18px;"><tr><td style="padding:20px;font:700 16px/1.4 Arial,Helvetica,sans-serif;color:#362333;">Need assistance?<br><span style="font-size:13px;font-weight:400;color:#61556d;">Our team can help.</span></td><td align="right" style="padding:20px 18px 20px 0;"><a class="rg94-help-link" href="'.esc_url(home_url('/contact/')).'" style="display:inline-block;background:#ffffff;border:1px solid #362333;border-radius:100px;padding:10px 17px;color:#362333;font:700 13px/1.4 Arial,Helvetica,sans-serif;text-decoration:none;white-space:nowrap;">Contact us</a></td></tr></table></td></tr></table>';
        echo '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td style="padding:22px 0 8px;text-align:center;font:800 13px/1.5 Arial,Helvetica,sans-serif;letter-spacing:1px;color:#72383d;">ROUN GROUN</td></tr><tr><td align="center" style="padding:0 0 12px;font:400 12px/1.6 Arial,Helvetica,sans-serif;color:#61556d;"><a href="'.esc_url(wc_get_page_permalink('myaccount')).'" style="color:#61556d;text-decoration:underline;">My account</a> &nbsp; &middot; &nbsp; <a href="'.esc_url(home_url('/contact/')).'" style="color:#61556d;text-decoration:underline;">Contact</a></td></tr></table>';
        // Merchant-written legal/footer copy is preserved, unlike the native vendor credit.
        if ($bare && strcasecmp($bare, 'Roun Groun') !== 0 && strpos((string)$foot, 'woocommerce.com') === false && strpos((string)$foot, '{WooCommerce}') === false) echo '<div style="font:12px/1.5 Arial;color:#61556d;text-align:center;">'.wp_kses_post($foot).'</div>';
        echo '</div></td></tr></table></body></html>';
        self::$active_email = null;
    }

    /** Native ownership/guest verification URLs; no guessed order or reset links. */
    public static function order_button($order, $admin, $plain, $email) {
        if ($plain || !is_a($order, 'WC_Order')) return;
        $url = $admin ? $order->get_edit_order_url() : ($order->get_customer_id() ? $order->get_view_order_url() : $order->get_checkout_order_received_url());
        echo '<p class="rg94-cta-row"><a class="rg94-button" href="'.esc_url($url).'">'.($admin?'Review order':'View order').'</a></p>';
    }

    public static function styles($css, $email = null) {
        return $css . "\n" . self::css();
    }

    public static function css() {
        return <<<'CSS'
body,#outer_wrapper{background-color:#ece9f5;color:#362333;font-family:Arial,Helvetica,sans-serif;}
#outer_wrapper{padding:0;border-spacing:0;width:100%;}
#wrapper{margin:0 auto;padding:0;width:100%;max-width:640px;}
#template_container{background-color:#ffffff;border:0;border-radius:24px!important;box-shadow:none!important;width:100%;}
#template_header{background-color:#72383d;border:0;border-radius:0!important;}
#header_wrapper{padding:34px 20px 34px 30px;}
#header_wrapper h1{font:700 32px/1.12 Arial,Helvetica,sans-serif;color:#ffffff;letter-spacing:-1px;margin:0;text-align:left;text-shadow:none;}
#header_wrapper .rg94-badge{color:#362333;text-transform:uppercase;letter-spacing:.5px;}
#body_content{background-color:#ffffff;padding:28px 30px 8px;}
#body_content_inner{color:#362333;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.65;text-align:left;}
#body_content_inner p{margin:0 0 18px;}
#body_content_inner h2{color:#362333;font-family:Arial,Helvetica,sans-serif;font-size:19px;font-weight:700;letter-spacing:-.4px;line-height:1.4;margin:24px 0 16px;}
#body_content_inner h3{color:#362333;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:700;line-height:1.5;}
#body_content_inner a{color:#72383d;}
#body_content_inner table.td{border:0;border-radius:16px;border-collapse:separate;border-spacing:0 8px;width:100%;margin:0 0 12px;}
#body_content_inner table.td th,#body_content_inner table.td td{border:0;padding:14px 12px;vertical-align:middle;color:#362333;font-size:14px;line-height:1.45;}
#body_content_inner table.td thead th{background:#ffffff;color:#756a7c;font-size:12px;font-weight:700;padding:0 12px 5px;}
#body_content_inner table.td tbody td{background:#f2f4fb;}
#body_content_inner table.td tbody tr td:first-child{border-radius:15px 0 0 15px;font-weight:600;}
#body_content_inner table.td tbody tr td:last-child{border-radius:0 15px 15px 0;font-weight:700;white-space:nowrap;}
#body_content_inner .order_item img{float:left;display:block;width:80px;height:80px;object-fit:contain;border:0;border-radius:12px;background:#ffffff;margin:0 14px 6px 0;}
#body_content_inner .order-item-data td{padding:0 8px 0 0!important;background:transparent!important;border-radius:0!important;}
#body_content_inner .wc-product-name{margin:0;font-size:14px;font-weight:700;}
#body_content_inner table.td tfoot th,#body_content_inner table.td tfoot td{background:#ffffff;padding:6px 12px;color:#756a7c;font-size:13px;}
#body_content_inner table.td tfoot tr:last-child th,#body_content_inner table.td tfoot tr:last-child td{background:#362333;color:#ffffff;font-size:20px;font-weight:700;padding:17px 14px;}
#body_content_inner table.td tfoot tr:last-child th{border-radius:15px 0 0 15px;}
#body_content_inner table.td tfoot tr:last-child td{border-radius:0 15px 15px 0;}
#body_content_inner table.td .order-totals th,#body_content_inner table.td .order-totals td{background:#ffffff;border-radius:0;padding:5px 12px;font-size:13px;color:#756a7c;}
#body_content_inner table.td .order-totals-total th,#body_content_inner table.td .order-totals-total td{background:#362333;color:#ffffff;font-size:20px;font-weight:700;padding:17px 14px;}
#body_content_inner table.td .order-totals-total th{border-radius:15px 0 0 15px;}
#body_content_inner table.td .order-totals-total td{border-radius:0 15px 15px 0;}
#body_content_inner .address,#body_content_inner address{border:1px solid #e6e0ef;border-radius:15px;background:#faf8ff;color:#61556d;font-style:normal;padding:18px;font-size:14px;line-height:1.6;}
#body_content_inner .rg94-button,#body_content_inner .rgck-email-button,#body_content_inner a.button{display:inline-block;background:#d7ff71;border:2px solid #362333;border-radius:100px;color:#362333;font:700 15px/1.5 Arial,Helvetica,sans-serif;padding:14px 28px;text-decoration:none;}
#body_content_inner .rg94-cta-row{margin:24px 0;}
#body_content_inner .rg94-demo-note{font-size:12px;color:#807488;line-height:1.5;}
@media only screen and (max-width:620px){#outer_wrapper>tbody>tr>td{padding:18px 10px!important;}#wrapper{padding:0!important;width:100%!important;}.rg94-brand td{padding-bottom:16px!important;}.rg94-brand td:nth-child(2){font-size:18px!important;}.rg94-brand td:last-child{font-size:11px!important;}#header_wrapper{padding:25px 10px 25px 20px!important;}#header_wrapper h1{font-size:27px!important;letter-spacing:-.7px!important;}.rg94-art-cell{width:80px!important;padding:20px 16px 20px 0!important;}.rg94-art{width:76px!important;}.rg94-art td{font-size:34px!important;height:53px!important;}.rg94-art tr:first-child td{font-size:11px!important;height:18px!important;}.rg94-art-cell>table:last-child{width:76px!important;}#body_content{padding:22px 18px 6px!important;}#body_content_inner{font-size:15px!important;}#body_content_inner h2{font-size:18px!important;}#body_content_inner table.td th,#body_content_inner table.td td{padding:12px 9px!important;font-size:13px!important;}#body_content_inner table.td thead th{font-size:11px!important;padding:0 9px 4px!important;}#body_content_inner table.td tfoot th,#body_content_inner table.td tfoot td{padding:5px 9px!important;}#body_content_inner table.td tfoot tr:last-child th,#body_content_inner table.td tfoot tr:last-child td{padding:15px 12px!important;font-size:19px!important;}#body_content_inner .order_item img{width:60px!important;height:60px!important;margin-right:10px!important;}#body_content_inner .rg94-button,#body_content_inner .rgck-email-button{padding:12px 25px!important;font-size:14px!important;}.rg94-help-pad{padding:6px 18px 22px!important;}.rg94-help td{padding:16px 12px!important;}.rg94-help td:first-child{font-size:15px!important;}.rg94-help-link{padding:9px 13px!important;font-size:12px!important;}#addresses td{display:block!important;width:auto!important;padding:0!important;}}
CSS;
    }

    public static function menu() {
        add_submenu_page('woocommerce', 'Roun Groun email samples', 'Email samples', 'manage_woocommerce', 'rgck-email-samples', array(__CLASS__, 'gallery'));
    }

    private static function samples() {
        return array(
            'placed' => array('Order placed','customer_processing_order','Your order is in.','We have received your order. You can check its current status in your account.'),
            'hold' => array('On hold','customer_on_hold_order','Your order is on hold.','Your order is on hold while we check the next step. This message does not confirm payment.'),
            'cancelled' => array('Cancelled','customer_cancelled_order','Your order has been cancelled.','You can find the cancelled order in your account. If a refund is due, we will share a separate refund update.'),
            'shipped' => array('Shipped · design only','rgck_shipped_sample','Your order is on its way.','Your parcel has been handed to the courier. Use the tracking details below to follow its journey.'),
            'completed' => array('Completed','customer_completed_order','Your order is complete.','Your order has been marked complete. You can see its details in your account.'),
            'refunded' => array('Refunded','customer_refunded_order','A refund update for you.','This sample shows a full refund of ₹1,098. The time it takes to appear depends on the payment provider.'),
            'failed' => array('Payment failed','customer_failed_order','Your payment needs another try.','We could not complete the payment for this order. Check your order in your account before trying again.'),
            'manager' => array('Manager · new order','new_order','A new order needs your attention.','A new customer order is ready to review. Check payment and shipping details before fulfilment.'),
            'account' => array('New account','customer_new_account','Welcome to Roun Groun.','Your account is ready. Keep track of your orders and manage your details in one place.'),
            'reset' => array('Password reset','customer_reset_password','Reset your password.','We received a request to reset your password. If you did not ask for this, you can ignore this email.'),
        );
    }

    private static function sample_key() {
        $key = isset($_GET['sample']) ? sanitize_key(wp_unslash($_GET['sample'])) : 'placed';
        return isset(self::samples()[$key]) ? $key : 'placed';
    }

    /** Read-only admin frame: allowlisted synthetic copy, no customer/order lookup.
     * Capability check applies to both the gallery and direct frame URL.
     * No nonce required for this read-only GET. Never add a send button here.
     */
    public static function frame() {
        if (!isset($_GET['page'], $_GET['rgck_email_frame']) || $_GET['page'] !== 'rgck-email-samples') return;
        if (!current_user_can('manage_woocommerce')) wp_die('You do not have access to these samples.', '', array('response'=>403));
        nocache_headers();
        header('Content-Type: text/html; charset=utf-8');
        header("Content-Security-Policy: frame-ancestors 'self'; form-action 'none'");
        echo self::sample_html(self::sample_key()); // Escaped at each output boundary.
        exit;
    }

    public static function gallery() {
        if (!current_user_can('manage_woocommerce')) return;
        $key = self::sample_key();
        echo '<div class="wrap"><h1>Roun Groun email samples</h1><p>Shared design for WooCommerce emails. These previews use made-up details and do not send an email or create an order.</p><p><strong>Shipped is a design sample only.</strong> Dispatch notifications need a verified courier event. Completed emails keep their existing meaning. Email on/off settings and recipients are unchanged.</p><p>';
        foreach (self::samples() as $slug=>$sample) {
            $url = add_query_arg(array('page'=>'rgck-email-samples','sample'=>$slug), admin_url('admin.php'));
            echo '<a class="button '.($key===$slug?'button-primary':'').'" style="margin:0 5px 8px 0" href="'.esc_url($url).'">'.esc_html($sample[0]).'</a>';
        }
        $src = add_query_arg(array('page'=>'rgck-email-samples','sample'=>$key,'rgck_email_frame'=>1), admin_url('admin.php'));
        echo '</p><p><button type="button" class="button" data-rgck-width="760px">Desktop</button> <button type="button" class="button" data-rgck-width="390px">Mobile</button> <a class="button" href="'.esc_url(admin_url('admin.php?page=wc-settings&tab=email')).'">Email settings and native previews</a></p><div id="rgck-email-viewport" style="width:760px;max-width:100%;"><iframe title="'.esc_attr(self::samples()[$key][0]).' email sample" src="'.esc_url($src).'" style="display:block;width:100%;height:1400px;border:1px solid #ddd5cb;border-radius:12px;background:#ece9f5;"></iframe></div></div><script>document.querySelectorAll("[data-rgck-width]").forEach(function(b){b.addEventListener("click",function(){document.getElementById("rgck-email-viewport").style.width=b.getAttribute("data-rgck-width");});});</script>';
    }

    /** Same native wrapper/inliner and same status renderer as outgoing emails.
     * Body is deliberately synthetic: never call real order, gateway or send hooks.
     * Native Woo previews remain available for exact data/hook integration checks.
     */
    public static function sample_html($key) {
        $samples = self::samples();
        if (!isset($samples[$key])) $key = 'placed';
        $sample = $samples[$key];
        // Woo loads email classes lazily; initialise the mailer before the base email.
        $mailer = WC()->mailer();
        $email = new WC_Email();
        $email->id = $sample[1];
        $email->email_type = 'html';
        ob_start();
        self::header($sample[2], $email);
        echo '<p>Hi '.($key==='manager'?'store team':'Ananya').',</p><p>'.esc_html($sample[3]).'</p>';
        if (in_array($key, array('account','reset'), true)) {
            echo '<p><span class="rgck-email-button">'.($key==='reset'?'Reset password':'Open my account').'</span></p><p class="rg94-demo-note">Preview only. Live account emails keep their own secure links.</p>';
        } else {
            echo '<h2>Order #DEMO-1048 <span style="font-size:13px;font-weight:400;color:#716660;"> · 2 December 2026</span></h2>';
            if ($key==='shipped') echo '<p><strong>Courier:</strong> Sample courier<br><strong>Tracking:</strong> DEMO-TRACKING<br><small>Tracking data is for design review only.</small></p>';
            echo '<table class="td" cellspacing="0" cellpadding="0" width="100%"><thead><tr><th align="left" scope="col">Product</th><th align="center" scope="col">Qty</th><th align="right" scope="col">Amount</th></tr></thead><tbody>';
            foreach (array(array(1099,'Resistance bands',1,'₹699'),array(938,'Liquid chalk',1,'₹399')) as $row) {
                $product = wc_get_product($row[0]);
                $image = $product ? $product->get_image(array(80,80)) : '';
                $name = $product ? $product->get_name() : $row[1];
                echo '<tr class="order_item"><td align="left">'.wp_kses_post($image).esc_html($name).'</td><td align="center">'.esc_html($row[2]).'</td><td align="right" style="white-space:nowrap;">'.esc_html($row[3]).'</td></tr>';
            }
            echo '</tbody><tfoot><tr><th colspan="2" align="left" scope="row">Subtotal</th><td align="right">₹1,098</td></tr><tr><th colspan="2" align="left" scope="row">Shipping</th><td align="right">₹0</td></tr><tr><th colspan="2" align="left" scope="row">Total</th><td align="right"><strong>₹1,098</strong></td></tr></tfoot></table><p style="margin-top:20px;"><span class="rgck-email-button">'.($key==='manager'?'Review order':'View order').'</span></p><p class="rg94-demo-note">Sample amounts and details for design review. Preview buttons are inactive.</p>';
        }
        self::email_footer($email);
        return $email->style_inline(ob_get_clean());
    }
}


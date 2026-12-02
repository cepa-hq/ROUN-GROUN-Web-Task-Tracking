<?php
/**
 * Plugin Name: Roun Groun Checkout Studio
 * Description: Theme-independent, editable WooCommerce checkout with native payments, coupons and shipping. No payment credentials stored here.
 * Version: 1.3.8
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Author: Roun Groun
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;
define('RGCK_VERSION', '1.3.8');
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
 * RG-92 / RG-94 / RG-96, 2 Dec 2026: presentation only, inside existing Checkout Studio.
 * Native Woo templates still own items, totals, addresses, notes and secure URLs.
 * Never call trigger(), send(), save(), payment or order-status APIs here.
 * Enabling an email, transport configuration and dispatch events are separate.
 * Removing this class/boot call restores native presentation; no DB migration.
 * RG-96 replaces rejected playful styling with original logos and brand-only satin.
 * Prior shell, data, plaintext and native-link safeguards remain; no mail is sent.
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
            $args['image_size'] = array(72, 72);
        }
        return $args;
    }

    /** RG-96: premium brand presentation. Status wording remains independent of colour. */
    private static function labels() {
        return array(
            'customer_processing_order'=>'Order received', 'customer_on_hold_order'=>'On hold',
            'customer_cancelled_order'=>'Cancelled', 'customer_failed_order'=>'Payment update',
            'customer_completed_order'=>'Order complete', 'customer_refunded_order'=>'Refund update',
            'customer_invoice'=>'Order details', 'customer_note'=>'Order update',
            'customer_new_account'=>'Your account', 'customer_reset_password'=>'Account security',
            'new_order'=>'New order · Store team', 'cancelled_order'=>'Cancelled · Store team',
            'failed_order'=>'Failed order · Store team', 'rgck_shipped_sample'=>'Shipped',
        );
    }
    private static $active_email = null;
    private static function label($email) {
        $id = is_object($email) && isset($email->id) ? $email->id : '';
        return self::labels()[$id] ?? 'Roun Groun update';
    }

    /** Original website wordmarks, never a site icon/favicon or retyped substitute.
     * Header follows its existing editable logo setting. The footer asset is
     * the identical wordmark served by the live website footer's optimiser.
     * No remote font, SVG illustration, animation or decorative image request.
     */
    private static function logo($footer = false) {
        if ($footer) return home_url('/wp-content/plugins/roun-groun-performance/assets/footer/46ee5a2b784aa6f44a7a.png');
        if (class_exists('RGHC_Header')) {
            $c = RGHC_Header::config();
            if (!empty($c['logo'])) return $c['logo'];
        }
        return home_url('/wp-content/uploads/2025/01/transparent-05-copy-1024x204.png');
    }

    public static function header($heading, $email = null) {
        self::$active_email = $email;
        echo '<!DOCTYPE html><html lang="'.esc_attr(get_bloginfo('language')).'"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Roun Groun</title></head><body style="margin:0;padding:0;background-color:#efe9e1;"><table id="outer_wrapper" role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" class="rg96-outer-cell" style="padding:28px 12px;"><div id="wrapper" style="width:100%;max-width:640px;margin:0 auto;">';
        echo '<table id="template_container" role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#fcf8f2;border:1px solid #ded3c9;border-radius:13px;overflow:hidden;"><tr><td class="rg96-brand" align="center" bgcolor="#72383d" style="padding:28px 24px;background-color:#72383d;background-image:linear-gradient(115deg,#673137 0%,#81494e 47%,#72383d 68%,#673137 100%);border-bottom:1px solid #916167;"><a href="'.esc_url(home_url('/')).'" style="text-decoration:none;"><img src="'.esc_url(self::logo()).'" alt="roun groun" width="224" height="45" style="display:block;width:224px;max-width:100%;height:auto;border:0;margin:0 auto;"></a></td></tr>';
        echo '<tr><td id="header_wrapper" style="padding:30px 32px 24px;background-color:#fcf8f2;background-image:repeating-linear-gradient(0deg,rgba(114,56,61,.018) 0,rgba(114,56,61,.018) 1px,transparent 1px,transparent 4px);border-bottom:1px solid #e3d8cf;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td style="padding:0 0 18px;font:400 11px/1.5 Arial,Helvetica,sans-serif;letter-spacing:1.8px;text-transform:uppercase;color:#72383d;">'.esc_html(self::label($email)).'</td></tr></table><h1 style="margin:0;font:600 29px/1.22 Arial,Helvetica,sans-serif;letter-spacing:-.7px;color:#322d29;">'.esc_html($heading).'</h1></td></tr>';
        echo '<tr><td id="body_content" style="padding:25px 32px 8px;background-color:#ffffff;"><div id="body_content_inner">';
    }

    public static function email_footer($email = null) {
        $email = $email ?: self::$active_email;
        $foot = apply_filters('woocommerce_email_footer_text', get_option('woocommerce_email_footer_text', ''), $email);
        $bare = trim(wp_strip_all_tags((string)$foot));
        echo '</div></td></tr><tr><td class="rg96-help" style="padding:8px 32px 26px;background:#ffffff;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #e3d8cf;"><tr><td style="padding:18px 0 0;font:400 13px/1.5 Arial,Helvetica,sans-serif;color:#766a62;">Need assistance?</td><td align="right" style="padding:18px 0 0;"><a href="'.esc_url(home_url('/contact/')).'" style="font:600 13px/1.5 Arial,Helvetica,sans-serif;color:#72383d;text-decoration:underline;">Contact us</a></td></tr></table></td></tr>';
        echo '<tr><td class="rg96-footer" align="center" style="padding:26px 24px 22px;border-top:1px solid #916167;background-color:#72383d;background-image:linear-gradient(115deg,#673137,#81494e 47%,#72383d 68%,#673137);"><a href="'.esc_url(home_url('/')).'" style="text-decoration:none;"><img src="'.esc_url(self::logo(true)).'" alt="Roun Groun" width="144" height="29" style="display:block;width:144px;max-width:100%;height:auto;margin:0 auto 17px;border:0;"></a><p style="margin:0;font:400 12px/1.6 Arial,Helvetica,sans-serif;color:#efe9e1;"><a href="'.esc_url(wc_get_page_permalink('myaccount')).'" style="color:#efe9e1;text-decoration:underline;">My account</a> &nbsp; &middot; &nbsp; <a href="'.esc_url(home_url('/contact/')).'" style="color:#efe9e1;text-decoration:underline;">Contact</a></p></td></tr></table>';
        if ($bare && strcasecmp($bare, 'Roun Groun') !== 0 && strpos((string)$foot, 'woocommerce.com') === false && strpos((string)$foot, '{WooCommerce}') === false) echo '<div style="padding:16px 0;font:12px/1.5 Arial;color:#766a62;text-align:center;">'.wp_kses_post($foot).'</div>';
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
body,#outer_wrapper{background-color:#efe9e1;color:#322d29;font-family:Arial,Helvetica,sans-serif;}
#outer_wrapper{padding:0;border-spacing:0;width:100%;}
#wrapper{margin:0 auto;padding:0;width:100%;max-width:640px;}
#template_container{background-color:#fcf8f2;border:1px solid #ded3c9;border-radius:13px!important;box-shadow:0 6px 24px rgba(50,45,41,.04)!important;width:100%;}
#header_wrapper{padding:30px 32px 24px;}
#header_wrapper h1{font:600 29px/1.22 Arial,Helvetica,sans-serif;color:#322d29;letter-spacing:-.7px;margin:0;text-align:left;text-shadow:none;}
#body_content{background-color:#ffffff;padding:25px 32px 8px;}
#body_content_inner{color:#322d29;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.65;text-align:left;}
#body_content_inner p{margin:0 0 18px;}
#body_content_inner h2{color:#72383d;font-family:Arial,Helvetica,sans-serif;font-size:17px;font-weight:600;letter-spacing:-.2px;line-height:1.4;margin:25px 0 14px;}
#body_content_inner h3{color:#322d29;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:600;line-height:1.5;}
#body_content_inner a{color:#72383d;}
#body_content_inner table.td{border:0;border-collapse:separate;border-spacing:0 8px;width:100%;margin:0 0 12px;}
#body_content_inner table.td th,#body_content_inner table.td td{border:0;padding:15px 12px;vertical-align:middle;color:#322d29;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.5;}
#body_content_inner table.td thead th{background:#ffffff;color:#81756c;font-size:11px;font-weight:400;text-transform:uppercase;letter-spacing:.7px;padding:0 12px 5px;}
#body_content_inner table.td tbody tr.order_item>td{background:#fcf8f2;border-top:1px solid #e7ded5;border-bottom:1px solid #e7ded5;}
#body_content_inner table.td tbody tr.order_item>td:first-child{border-left:1px solid #e7ded5;border-radius:8px 0 0 8px;font-weight:600;}
#body_content_inner table.td tbody tr.order_item>td:last-child{border-right:1px solid #e7ded5;border-radius:0 8px 8px 0;font-weight:600;white-space:nowrap;}
#body_content_inner .order_item img{float:left;display:block;width:72px;height:72px;object-fit:contain;border:0;border-radius:6px;background:#ffffff;margin:0 14px 6px 0;}
#body_content_inner .order-item-data td{padding:0 8px 0 0!important;background:transparent!important;border-radius:0!important;}
#body_content_inner .wc-product-name{margin:0;font-size:14px;font-weight:600;}
#body_content_inner table.td tfoot th,#body_content_inner table.td tfoot td,#body_content_inner table.td .order-totals th,#body_content_inner table.td .order-totals td{background:#ffffff;border-radius:0;padding:5px 12px;font-size:13px;font-weight:400;color:#81756c;}
#body_content_inner table.td tfoot tr:last-child th,#body_content_inner table.td tfoot tr:last-child td,#body_content_inner table.td .order-totals-total th,#body_content_inner table.td .order-totals-total td{background:#fcf8f2;border-top:1px solid #d7c5bb;border-bottom:1px solid #d7c5bb;color:#72383d;font-size:19px;font-weight:600;padding:17px 14px;}
#body_content_inner .address,#body_content_inner address{border:1px solid #e7ded5;border-radius:8px;background:#fcf8f2;color:#766a62;font-style:normal;padding:18px;font-size:14px;line-height:1.6;}
#body_content_inner .rg94-button,#body_content_inner .rgck-email-button,#body_content_inner a.button{display:inline-block;min-width:142px;text-align:center;background-color:#72383d;background-image:linear-gradient(115deg,#663036 0%,#8d555b 43%,#72383d 60%,#622f34 100%);border:1px solid #7e464c;border-radius:8px;box-shadow:inset 0 1px 0 rgba(239,233,225,.45),inset 0 -1px 0 rgba(50,45,41,.12),0 3px 8px rgba(114,56,61,.12);color:#fcf8f2;font:600 14px/1.5 Arial,Helvetica,sans-serif;letter-spacing:.1px;padding:14px 26px;text-decoration:none;}
#body_content_inner .rg94-cta-row{margin:24px 0;}
#body_content_inner .rg94-demo-note{font-size:11px;color:#968a80;line-height:1.5;}
@media only screen and (max-width:620px){.rg96-outer-cell{padding:16px 10px!important;}#wrapper{padding:0!important;width:100%!important;}.rg96-brand{padding:25px 22px!important;}.rg96-brand img{width:198px!important;height:auto!important;}#header_wrapper{padding:25px 20px 22px!important;}#header_wrapper h1{font-size:25px!important;letter-spacing:-.5px!important;}#body_content{padding:22px 18px 6px!important;}#body_content_inner{font-size:15px!important;}#body_content_inner h2{font-size:16px!important;}#body_content_inner table.td th,#body_content_inner table.td td{padding:12px 9px!important;font-size:13px!important;}#body_content_inner table.td thead th{font-size:10px!important;padding:0 9px 4px!important;}#body_content_inner table.td tfoot th,#body_content_inner table.td tfoot td,#body_content_inner table.td .order-totals th,#body_content_inner table.td .order-totals td{padding:5px 9px!important;}#body_content_inner table.td tfoot tr:last-child th,#body_content_inner table.td tfoot tr:last-child td,#body_content_inner table.td .order-totals-total th,#body_content_inner table.td .order-totals-total td{padding:15px 12px!important;font-size:18px!important;}#body_content_inner .order_item img{width:56px!important;height:56px!important;margin-right:10px!important;}#body_content_inner .rg94-button,#body_content_inner .rgck-email-button{padding:13px 24px!important;font-size:14px!important;}.rg96-help{padding:6px 18px 24px!important;}.rg96-footer{padding:23px 20px!important;}#addresses td{display:block!important;width:auto!important;padding:0!important;}}
CSS;
    }

    public static function menu() {
        add_submenu_page('woocommerce', 'Roun Groun email samples', 'Email samples', 'manage_woocommerce', 'rgck-email-samples', array(__CLASS__, 'gallery'));
    }

    private static function samples() {
        return array(
            'placed' => array('Order placed','customer_processing_order','Order received.','We have received your order. You can check its current status in your account.'),
            'hold' => array('On hold','customer_on_hold_order','Order on hold.','Your order is on hold while we check the next step. This message does not confirm payment.'),
            'cancelled' => array('Cancelled','customer_cancelled_order','Order cancelled.','You can find the cancelled order in your account. If a refund is due, we will share a separate refund update.'),
            'shipped' => array('Shipped · design only','rgck_shipped_sample','Order shipped.','Your parcel has been handed to the courier. Use the tracking details below to follow its journey.'),
            'completed' => array('Completed','customer_completed_order','Order completed.','Your order has been marked complete. You can see its details in your account.'),
            'refunded' => array('Refunded','customer_refunded_order','Refund update.','This sample shows a full refund of ₹1,098. The time it takes to appear depends on the payment provider.'),
            'failed' => array('Payment failed','customer_failed_order','Payment unsuccessful.','We could not complete the payment for this order. Check your order in your account before trying again.'),
            'manager' => array('Manager · new order','new_order','New order received.','A new customer order is ready to review. Check payment and shipping details before fulfilment.'),
            'account' => array('New account','customer_new_account','Your account is ready.','Your account is ready. Keep track of your orders and manage your details in one place.'),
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
        echo '</p><p><button type="button" class="button" data-rgck-width="760px">Desktop</button> <button type="button" class="button" data-rgck-width="390px">Mobile</button> <a class="button" href="'.esc_url(admin_url('admin.php?page=wc-settings&tab=email')).'">Email settings and native previews</a></p><div id="rgck-email-viewport" style="width:760px;max-width:100%;"><iframe title="'.esc_attr(self::samples()[$key][0]).' email sample" src="'.esc_url($src).'" style="display:block;width:100%;height:1400px;border:1px solid #ddd5cb;border-radius:12px;background:#efe9e1;"></iframe></div></div><script>document.querySelectorAll("[data-rgck-width]").forEach(function(b){b.addEventListener("click",function(){document.getElementById("rgck-email-viewport").style.width=b.getAttribute("data-rgck-width");});});</script>';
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
                $image = $product ? $product->get_image(array(72,72)) : '';
                $name = $product ? $product->get_name() : $row[1];
                echo '<tr class="order_item"><td align="left">'.wp_kses_post($image).esc_html($name).'</td><td align="center">'.esc_html($row[2]).'</td><td align="right" style="white-space:nowrap;">'.esc_html($row[3]).'</td></tr>';
            }
            echo '</tbody><tfoot><tr><th colspan="2" align="left" scope="row">Subtotal</th><td align="right">₹1,098</td></tr><tr><th colspan="2" align="left" scope="row">Shipping</th><td align="right">₹0</td></tr><tr><th colspan="2" align="left" scope="row">Total</th><td align="right"><strong>₹1,098</strong></td></tr></tfoot></table><p style="margin-top:20px;"><span class="rgck-email-button">'.($key==='manager'?'Review order':'View order').'</span></p><p class="rg94-demo-note">Sample amounts and details for design review. Preview buttons are inactive.</p>';
        }
        self::email_footer($email);
        return $email->style_inline(ob_get_clean());
    }
}


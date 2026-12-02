<?php
/**
 * Plugin Name: Roun Groun Checkout Studio
 * Description: Theme-independent, editable WooCommerce checkout with native payments, coupons and shipping. No payment credentials stored here.
 * Version: 1.3.6
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Author: Roun Groun
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;
define('RGCK_VERSION', '1.3.6');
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
 * RG-92, 2 Dec 2026: presentation only, inside the existing Checkout Studio.
 * Native Woo templates still own items, totals, addresses, notes and secure URLs.
 * Never call trigger(), send(), save(), payment or order-status APIs here.
 * Enabling an email, transport configuration and dispatch events are separate.
 * Removing this class/boot call restores native presentation; no DB migration.
 */
final class RGCK_Email_Design {
    private static $html_footer = false;
    public static function boot() {
        add_filter('woocommerce_email_styles', array(__CLASS__, 'styles'), 30, 2);
        add_filter('woocommerce_email_order_items_args', array(__CLASS__, 'images'), 30);
        // Core's priority 10 header opens the body; our strip belongs inside it.
        add_action('woocommerce_email_header', array(__CLASS__, 'status'), 20, 2);
        add_filter('woocommerce_email_footer_text', array(__CLASS__, 'footer'), 30, 2);
        add_action('woocommerce_before_template_part', array(__CLASS__, 'before_template'), 10);
        add_action('woocommerce_after_template_part', array(__CLASS__, 'after_template'), 10);
        add_action('admin_menu', array(__CLASS__, 'menu'), 40);
        add_action('admin_init', array(__CLASS__, 'frame'));
    }

    public static function images($args) {
        if (empty($args['plain_text'])) {
            $args['show_image'] = true;
            $args['image_size'] = array(56, 56);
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

    public static function status($heading, $email = null) {
        $labels = self::labels();
        $id = is_object($email) && isset($email->id) ? $email->id : '';
        if (!isset($labels[$id])) return;
        list($label, $ink, $paper) = $labels[$id];
        echo '<table class="rgck-email-state" role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr><td style="background-color:'.esc_attr($paper).';border-left:3px solid '.esc_attr($ink).';color:'.esc_attr($ink).';padding:12px 16px;font-size:13px;font-weight:700;line-height:1.5;">'.esc_html($label).'</td></tr></table>';
    }

    // Legacy plain footer filters do not pass an email object. Track the actual
    // HTML footer template instead, so plain/multipart text stays byte-identical.
    public static function before_template($name) {
        if ($name === 'emails/email-footer.php') self::$html_footer = true;
    }
    public static function after_template($name) {
        if ($name === 'emails/email-footer.php') self::$html_footer = false;
    }
    public static function footer($text, $email = null) {
        if (!self::$html_footer) return $text;
        if (is_object($email) && method_exists($email, 'get_email_type') && $email->get_email_type() === 'plain') return $text;
        // Respect an owner's custom footer; replace only the native vendor credit.
        if (strpos((string)$text, '{WooCommerce}') !== false || strpos((string)$text, '{woocommerce}') !== false || strpos((string)$text, 'woocommerce.com') !== false) {
            $text = 'Roun Groun';
        }
        return $text.'<p><a href="'.esc_url(wc_get_page_permalink('myaccount')).'">My account</a> &nbsp;·&nbsp; <a href="'.esc_url(home_url('/contact/')).'">Need assistance?</a></p>';
    }

    /** Appended to Woo's stylesheet; its inliner supplies client-safe inline CSS.
     * No external fonts, JavaScript, animation, gradients or image-only messages.
     * Layout keeps reading order, native table headings and visible status words.
     */
    public static function styles($css, $email = null) {
        return $css . "\n" . self::css();
    }

    public static function css() {
        return <<<'CSS'
body,#outer_wrapper{background-color:#f1ece6;color:#302a29;font-family:Arial,Helvetica,sans-serif;}
#outer_wrapper{border-spacing:0;padding:28px 12px;width:100%;}
#wrapper{margin:0 auto;padding:0;max-width:600px;width:100%;}
#inner_wrapper{background-color:transparent;border:0;border-spacing:0;}
#template_container{background-color:#fffdf9;border:1px solid #e6ddd4;border-radius:16px;box-shadow:none;overflow:hidden;width:100%;}
#template_header_image{padding:6px 0 18px;text-align:left;}
#template_header_image p{margin:0;}
#template_header_image img{max-width:160px;height:auto;}
.email-logo-text,.email-logo-text a{color:#72383d;font-family:Arial,Helvetica,sans-serif;font-size:19px;font-weight:700;letter-spacing:2px;text-decoration:none;}
#template_header{background-color:#72383d;border-radius:15px 15px 0 0;color:#ffffff;}
#header_wrapper{padding:30px 32px;text-align:left;}
#header_wrapper h1{color:#ffffff;font-family:Arial,Helvetica,sans-serif;font-size:27px;font-weight:700;letter-spacing:-.5px;line-height:1.25;margin:0;text-align:left;text-shadow:none;}
#body_content{background-color:#fffdf9;}
#body_content>table>tbody>tr>td,#body_content>table>tr>td{padding:28px 32px 12px;}
#body_content_inner_cell{padding:28px 32px 12px;}
#body_content_inner{color:#302a29;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.65;text-align:left;}
#body_content_inner p{margin:0 0 20px;}
#body_content_inner h2{color:#72383d;font-family:Arial,Helvetica,sans-serif;font-size:18px;font-weight:700;line-height:1.4;margin:28px 0 14px;}
#body_content_inner h3{color:#302a29;font-family:Arial,Helvetica,sans-serif;font-size:16px;font-weight:700;line-height:1.5;}
#body_content_inner a{color:#72383d;text-decoration:underline;}
#body_content_inner .rgck-email-state{margin:0 0 24px;border:0;}
#body_content_inner .rgck-email-state td{padding:12px 16px;border:0;border-left-width:3px;border-left-style:solid;}
#body_content_inner table.td{border:1px solid #e6ddd4;border-collapse:collapse;width:100%;}
#body_content_inner table.td th,#body_content_inner table.td td{border-color:#e6ddd4;padding:14px 12px;color:#302a29;vertical-align:top;font-size:14px;line-height:1.5;}
#body_content_inner table.td thead th{background-color:#f5f0e9;color:#695b56;font-size:12px;font-weight:700;}
#body_content_inner table.td tfoot th,#body_content_inner table.td tfoot td{background-color:#faf6f0;}
#body_content_inner .order_item img{width:56px;height:56px;object-fit:contain;border:1px solid #eee5db;border-radius:8px;background-color:#fff;}
#body_content_inner .address,#body_content_inner address{border:1px solid #e6ddd4;border-radius:8px;color:#544a45;font-style:normal;padding:16px;font-size:14px;line-height:1.6;}
#template_footer td{padding:12px 0;}
#template_footer #credit{color:#716660;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.6;text-align:center;}
#template_footer #credit p{margin:0 0 8px;}
#template_footer #credit a{color:#72383d;text-decoration:underline;}
#body_content_inner a.button,#body_content_inner .rgck-email-button{background-color:#72383d;border-radius:7px;color:#ffffff;display:inline-block;font-size:14px;font-weight:700;line-height:1.5;padding:13px 20px;text-decoration:none;}
@media only screen and (max-width:620px){#outer_wrapper{padding:16px 8px!important;}#wrapper{width:100%!important;padding:0!important;}#header_wrapper{padding:25px 20px!important;}#header_wrapper h1{font-size:24px!important;}#body_content_inner_cell{padding:22px 18px 8px!important;}#body_content>table>tbody>tr>td,#body_content>table>tr>td{padding:22px 18px 8px!important;}#body_content_inner{font-size:15px!important;}#body_content_inner table.td th,#body_content_inner table.td td{padding:11px 8px!important;font-size:13px!important;}#body_content_inner .order_item img{width:44px!important;height:44px!important;}#template_header_image{padding:4px 4px 16px!important;}#addresses td{display:block!important;width:auto!important;padding:0!important;}}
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
        echo '</p><p><button type="button" class="button" data-rgck-width="760px">Desktop</button> <button type="button" class="button" data-rgck-width="390px">Mobile</button> <a class="button" href="'.esc_url(admin_url('admin.php?page=wc-settings&tab=email')).'">Email settings and native previews</a></p><div id="rgck-email-viewport" style="width:760px;max-width:100%;"><iframe title="'.esc_attr(self::samples()[$key][0]).' email sample" src="'.esc_url($src).'" style="display:block;width:100%;height:1200px;border:1px solid #ddd5cb;border-radius:12px;background:#f1ece6;"></iframe></div></div><script>document.querySelectorAll("[data-rgck-width]").forEach(function(b){b.addEventListener("click",function(){document.getElementById("rgck-email-viewport").style.width=b.getAttribute("data-rgck-width");});});</script>';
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
        $mailer->email_header($sample[2]);
        self::status($sample[2], $email);
        echo '<p>Hi '.($key==='manager'?'store team':'Ananya').',</p><p>'.esc_html($sample[3]).'</p>';
        if (in_array($key, array('account','reset'), true)) {
            echo '<p><span class="rgck-email-button">'.($key==='reset'?'Reset password':'Open my account').'</span></p><p style="font-size:13px;color:#716660;">Preview only. Live account emails keep their own secure links.</p>';
        } else {
            echo '<h2>Order #DEMO-1048 <span style="font-size:13px;font-weight:400;color:#716660;"> · 2 December 2026</span></h2>';
            if ($key==='shipped') echo '<p><strong>Courier:</strong> Sample courier<br><strong>Tracking:</strong> DEMO-TRACKING<br><small>Tracking data is for design review only.</small></p>';
            echo '<table class="td" cellspacing="0" cellpadding="0" width="100%"><thead><tr><th align="left" scope="col">Product</th><th align="center" scope="col">Qty</th><th align="right" scope="col">Amount</th></tr></thead><tbody>';
            foreach (array(array(1099,'Resistance bands',1,'₹699'),array(938,'Liquid chalk',1,'₹399')) as $row) {
                $product = wc_get_product($row[0]);
                $image = $product ? $product->get_image(array(56,56)) : '';
                $name = $product ? $product->get_name() : $row[1];
                echo '<tr class="order_item"><td align="left">'.wp_kses_post($image).'<br>'.esc_html($name).'</td><td align="center">'.esc_html($row[2]).'</td><td align="right" style="white-space:nowrap;">'.esc_html($row[3]).'</td></tr>';
            }
            echo '</tbody><tfoot><tr><th colspan="2" align="left" scope="row">Subtotal</th><td align="right">₹1,098</td></tr><tr><th colspan="2" align="left" scope="row">Shipping</th><td align="right">₹0</td></tr><tr><th colspan="2" align="left" scope="row">Total</th><td align="right"><strong>₹1,098</strong></td></tr></tfoot></table><p style="margin-top:20px;"><span class="rgck-email-button">'.($key==='manager'?'Review order':'View order').'</span></p><p style="font-size:13px;color:#716660;">Sample amounts and details for design review. Preview buttons are inactive.</p>';
        }
        $mailer->email_footer();
        return $email->style_inline(ob_get_clean());
    }
}


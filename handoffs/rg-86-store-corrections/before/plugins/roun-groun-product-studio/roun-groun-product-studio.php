<?php
/**
 * Plugin Name: Roun Groun Product Studio
 * Description: Editable product presentation, calm contents and care cards, universal variation choices and a native WooCommerce quantity stepper. Includes theme-independent native Buy now and preserves purchase validation.
 * Version: 1.3.4
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Author: Roun Groun
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;
define('RGPS_FILE', __FILE__);
define('RGPS_DIR', __DIR__ . '/');
define('RGPS_VERSION', '1.3.4');
require_once RGPS_DIR . 'includes/icons.php';
require_once RGPS_DIR . 'includes/config.php';
require_once RGPS_DIR . 'includes/catalogue-features.php';
require_once RGPS_DIR . 'includes/admin.php';
require_once RGPS_DIR . 'includes/frontend.php';
require_once RGPS_DIR . 'includes/buy-now.php';
require_once RGPS_DIR . 'includes/reviews.php';

add_action('init', function () {
    register_post_meta('product', '_rgps', array(
        'single' => true, 'type' => 'object', 'default' => array(),
        'sanitize_callback' => 'rgps_sanitize_config',
        'auth_callback' => function ($allowed, $key, $id) { return current_user_can('edit_post', $id); },
        'show_in_rest' => array('schema' => rgps_config_schema()),
    ));
}, 20);

add_action('admin_notices', function () {
    if (!class_exists('WooCommerce') && current_user_can('activate_plugins')) {
        echo '<div class="notice notice-warning"><p>Roun Groun Product Studio needs WooCommerce. Its storefront features are currently inactive.</p></div>';
    }
});


<?php
/**
 * Plugin Name: Roun Groun Performance
 * Description: Reversible font repairs, context-aware asset loading and identical-byte footer asset delivery. RG-19 / RG-41. Lightweight, validated customer journey tracking (RG-45).
 * Version: 1.5.6
 * Requires PHP: 7.4
 * Author: Roun Groun
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;

final class RG_Performance {
    const VERSION = '1.5.6';
    const HERO_ATTACHMENT = 1523;
    const GEIST_MEDIUM_HASH = 'e9902f087951c34c76324f70c454f86223f8426cbf3a540c16c930260b6742be';

    public static function boot() {
        add_action('after_setup_theme', array(__CLASS__, 'product_image_size'));
        add_filter('option_rank-math-options-general', array(__CLASS__, 'production_robots'));
        add_filter('pre_update_option_rank-math-options-general', array(__CLASS__, 'production_robots'));
        add_filter('option_kirki_downloaded_font_files', array(__CLASS__, 'font_paths'));
        add_action('wp', array(__CLASS__, 'staging_product_tags'), 5);
        add_filter('woocommerce_gla_disable_gtag_tracking', array(__CLASS__, 'staging_ads'), 20);
        add_action('wp_enqueue_scripts', array(__CLASS__, 'unused_search'), PHP_INT_MAX);
        add_action('admin_post_rgperf_checks', array(__CLASS__, 'checks'));
        add_filter('do_shortcode_tag', array(__CLASS__, 'faststart_hero'), 20, 2);
        add_action('wp_enqueue_scripts', array(__CLASS__, 'trim_presentations'), 21000);
        add_action('wp_print_styles', array(__CLASS__, 'trim_presentations'), 2);
        add_action('wp_print_footer_scripts', array(__CLASS__, 'trim_presentations'), 2);
        add_filter('render_block_core/html', array(__CLASS__, 'footer_assets'), 50, 2);
    }

    /** RG-118: fill the mobile gallery gap between 300px and 750px.
     * WordPress includes this un-cropped derivative only in matching srcsets.
     */
    public static function product_image_size() {
        add_image_size('rg-product-600', 600, 600, false);
    }

    /** The staging clone still uses the production Ads destination. Google's
     * integration checks this filter before WordPress resolves the route.
     */
    public static function staging_ads($disabled) {
        return $disabled || (wp_parse_url(home_url('/'), PHP_URL_HOST) === 'testarea.roungroun.com' &&
            apply_filters('rgperf_isolate_staging_google_ads', true));
    }

    /** Keep GTM's data layer while suppressing the live container on staging products. */
    public static function staging_product_tags() {
        if (!function_exists('is_product') || !is_product() ||
            wp_parse_url(home_url('/'), PHP_URL_HOST) !== 'testarea.roungroun.com' ||
            !apply_filters('rgperf_isolate_staging_product_tags', true)) return;
        $options = $GLOBALS['gtm4wp_options'] ?? array();
        if (strtoupper(trim($options['gtm-code'] ?? '')) === 'GTM-KL2B7P56') {
            $GLOBALS['gtm4wp_options']['gtm-code'] = '';
        }
    }

    /**
     * RG-112 migration incident: staging's exact blanket robots override was
     * copied to public production, while WordPress correctly allowed indexing.
     * On the configured production host only, fall back to WordPress/Rank Math
     * generated robots for THIS known override. Native admin/Woo exclusions and
     * the sitemap remain generated normally. Do not force indexing on staging,
     * override WordPress privacy, rewrite custom rules or touch other options.
     * Read filter also covers a database import which bypasses update_option;
     * save filter prevents re-saving the known bad value through normal UI.
     * Deliberate temporary production blocking can use WordPress Reading privacy
     * or rgperf_production_robots_guard=false. No public endpoint or DB writes.
     */
    public static function production_robots($options) {
        if (!is_array($options) || (string)get_option('blog_public') !== '1' ||
            !apply_filters('rgperf_production_robots_guard', true)) return $options;
        $host = strtolower((string)wp_parse_url(home_url('/'), PHP_URL_HOST));
        if (!in_array($host, array('roungroun.com', 'www.roungroun.com'), true)) return $options;
        $rules = $options['robots_txt_content'] ?? null;
        if (is_string($rules) && preg_match('~\A\s*User-agent:[ \t]*\*[ \t]*\R[ \t]*Disallow:[ \t]*/\s*\z~i', $rules)) {
            $options['robots_txt_content'] = '';
        }
        return $options;
    }

    /**
     * RG-19: original MP4 moov index was AFTER 9.3 MB mdat. PSI fetched
     * overlapping ranges (~17.25 MiB combined). ffmpeg -map 0 -c copy
     * -movflags +faststart moves the index to the start, WITHOUT re-encoding.
     * Encoded video AND audio stream SHA256 hashes match the original exactly.
     * Keep autoplay, controls, sound, duration, quality and every animation.
     * Only replace this exact known source inside the Home Studio shortcode.
     * Future different media, missing attachment, admin and other pages pass
     * through. Original attachment/settings are untouched; deactivate to undo.
     * Attachment ID belongs to staging: validate mapping before any migration.
     */
    public static function faststart_hero($html, $tag) {
        if ($tag !== 'roun_groun_home' || is_admin() || !class_exists('WP_HTML_Tag_Processor')) return $html;
        $file = get_attached_file(self::HERO_ATTACHMENT);
        $url = wp_get_attachment_url(self::HERO_ATTACHMENT);
        if (!$url || !$file || !is_readable($file) || filesize($file) !== 9356360 || basename($file) !== 'roun-groun-hero-faststart.mp4') return $html;
        $processor = new WP_HTML_Tag_Processor($html);
        while ($processor->next_tag('SOURCE')) {
            $src = $processor->get_attribute('src');
            if (!is_string($src)) continue;
            $host = wp_parse_url($src, PHP_URL_HOST);
            if ($host && $host !== wp_parse_url(home_url('/'), PHP_URL_HOST)) continue;
            if (wp_parse_url($src, PHP_URL_PATH) !== '/wp-content/uploads/2025/09/RounGroun_Landing-page_Hero-Banner-video_1-1.mp4') continue;
            $processor->set_attribute('src', $url);
        }
        return $processor->get_updated_html();
    }

    /**
     * RG-19 incident: a staging migration left old absolute filesystem paths in
     * Kirki's font map. Its downloader replaces CURRENT WP_CONTENT_DIR with a
     * public URL, so an OLD root survives and becomes a browser URL. Google PSI
     * downloaded ~176.5 KiB of HTML for the Latin font, not a valid WOFF2.
     * Repair only readable, existing local font files, in memory. Never change
     * stored options, font family/weight, remote origins or vendor source.
     * Deactivating this plugin immediately restores the unfiltered option.
     */
    public static function font_paths($files) {
        if (!is_array($files)) return $files;
        foreach ($files as $remote => $old) {
            if (!is_string($old) || !preg_match('~/wp-content/fonts/([a-zA-Z0-9_-]+/[a-zA-Z0-9_.-]+\.(?:woff2?|ttf|otf))$~', str_replace('\\', '/', $old), $m)) continue;
            $candidate = wp_normalize_path(WP_CONTENT_DIR . '/fonts/' . $m[1]);
            if (is_file($candidate) && is_readable($candidate)) $files[$remote] = $candidate;
        }
        return $files;
    }

    public static function owned_route() {
        if (is_admin() || is_feed() || is_embed() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) return false;
        if (!class_exists('RGHC_Header') || !RGHC_Header::active() || empty(RGHC_Header::config()['search'])) return false;
        if (function_exists('is_checkout') && is_checkout()) return false;
        return is_front_page() || (function_exists('is_shop') && is_shop()) || (function_exists('is_product') && is_product()) || (class_exists('RGHC_Search') && RGHC_Search::results_request());
    }

    /** Leave an asset alone whenever an enqueued dependency chain requires it. */
    private static function depends_on($scripts, $handle, $target, $visited = array()) {
        if ($handle === $target) return true;
        if (isset($visited[$handle]) || empty($scripts->registered[$handle])) return false;
        $visited[$handle] = true;
        foreach ($scripts->registered[$handle]->deps as $dep) {
            if (self::depends_on($scripts, $dep, $target, $visited)) return true;
        }
        return false;
    }

    public static function unused_search() {
        if (!self::owned_route() || !wp_script_is('rghc-header', 'enqueued')) return;
        $scripts = wp_scripts();
        foreach ($scripts->queue as $handle) {
            if ($handle !== 'flatsome-live-search' && self::depends_on($scripts, $handle, 'flatsome-live-search')) return;
        }
        // RG-19: Luminous uses its own vanilla UI/index and does not call this
        // jQuery autocomplete. No WooCommerce, gallery, cart or payment assets
        // are unloaded. Non-owned routes and header-disabled fallback retain it.
        wp_dequeue_script('flatsome-live-search');
    }


    /**
     * RG-41 guardrails: presentation roots ONLY. Never deregister dependencies,
     * trim jQuery, gateways, cart fragments, attribution, analytics or the
     * shared RGH_Store_UI service. Another enqueued root may still need a
     * dependency; the normal resolver must remain able to include it.
     * Keep native wishlist screens/explicit embeds and unknown builder pages.
     * All toggles are filters for rapid rollback, with no new public endpoint.
     */
    public static function frontend_safe() {
        if (is_admin() || is_feed() || is_embed() || wp_doing_ajax() ||
            (defined('REST_REQUEST') && REST_REQUEST) || !apply_filters('rgperf_frontend_enabled', true)) return false;
        if (!class_exists('RGHC_Header') || !RGHC_Header::active()) return false;
        $id = get_queried_object_id();
        if ($id && get_post_meta($id, '_elementor_edit_mode', true) === 'builder') return false;
        return is_page() || is_front_page() || is_search() || is_404() ||
            (function_exists('is_shop') && is_shop()) ||
            (function_exists('is_product_taxonomy') && is_product_taxonomy()) ||
            (function_exists('is_product') && is_product() && function_exists('rgps_active') && rgps_active());
    }
    // RG-116: shared by delivery guards as well as presentation trimming.
    public static function context_content() {
        static $text = null;
        if ($text !== null) return $text;
        global $post;
        $text = $post && isset($post->post_content) ? (string)$post->post_content : '';
        // Reusable blocks and widget HTML can contain an explicit native form.
        $seen = array(); $pending = array($text);
        if (class_exists('RGHC_Footer')) {
            $c = RGHC_Footer::config(); $id = absint($c['pattern_id'] ?? 0);
            if ($id) { $block = get_post($id); if ($block) $pending[] = $block->post_content; }
        }
        foreach (array('widget_text', 'widget_custom_html', 'widget_block') as $key) {
            $pending[] = wp_json_encode(get_option($key, array()));
        }
        if ($post && isset($post->ID)) {
            // Product Studio rich-content fields are meta; inspect locally only.
            $pending[] = wp_json_encode(get_post_meta($post->ID));
        }
        for ($i=0; $i<count($pending) && $i<24; $i++) {
            $part=(string)$pending[$i]; $text .= "\n".$part;
            if (preg_match_all('/<!--\s*wp:block\s+\{[^>]*"ref"\s*:\s*(\d+)/', $part, $m)) {
                foreach ($m[1] as $id) {
                    $id=absint($id); if (isset($seen[$id])) continue; $seen[$id]=true;
                    $block=get_post($id); if ($block) $pending[]=$block->post_content;
                }
            }
        }
        return $text;
    }
    public static function trim_presentations() {
        if (!self::frontend_safe()) return;
        $text=self::context_content();

        // RG-90: the recovery page has no product/checkout or countdown content.
        // Its branded cart/auth dialogs retain their own styles and all handlers.
        // Dequeue roots only; leave registrations/dependency resolution intact.
        if (is_404() && apply_filters('rgperf_trim_404_presentations', true)) {
            foreach (array('woocommerce-layout','woocommerce-smallscreen','woocommerce-general') as $h) wp_dequeue_style($h);
            if (stripos($text, 'hurrytimer') === false) {
                wp_dequeue_style('hurrytimer');
                foreach (array('hurryt-cookie','hurryt-countdown','hurrytimer') as $h) wp_dequeue_script($h);
            }
        }

        $native_wishlist=(function_exists('is_account_page') && is_account_page() && function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('wishlist')) ||
            is_page((int)get_option('yith_wcwl_wishlist_page_id')) ||
            has_shortcode($text, 'yith_wcwl_wishlist') || has_shortcode($text, 'yith_wcwl_add_to_wishlist') ||
            stripos($text, 'wp:yith') !== false;
        if (!$native_wishlist && class_exists('RGH_Store_UI') && class_exists('RGCS_Studio_View') &&
            wp_script_is('rgh-store-ui', 'enqueued') && apply_filters('rgperf_trim_native_wishlist', true)) {
            wp_dequeue_script('yith-wcwl-add-to-wishlist');
            wp_dequeue_style('yith-wcwl-add-to-wishlist');
            wp_dequeue_style('yith-wcwl-main');
        }
        // Contact retains its existing integration even if its editable HTML
        // currently uses Callback Companion rather than a CF7 shortcode.
        $form=has_shortcode($text, 'contact-form-7') || stripos($text, 'wp:contact-form-7/') !== false ||
            stripos($text, 'wpcf7') !== false || is_page('contact');
        if (!$form && apply_filters('rgperf_trim_unused_forms', true)) {
            wp_dequeue_script('contact-form-7'); wp_dequeue_script('swv'); wp_dequeue_style('contact-form-7');
        }
        // This only removes the monolithic legacy block bundle. Keep native
        // core styles and every Woo block's own required assets/registration.
        if (stripos($text, 'wp:woocommerce/') === false && apply_filters('rgperf_trim_block_bundle', true)) {
            wp_dequeue_style('wc-blocks-style');
        }
    }
    /**
     * Same bytes, same typefaces/logo, no new layout or motion. The original
     * editable pattern is NEVER rewritten. Unknown future payloads pass through.
     * File names are content-addressed, so replacing an asset cannot reuse a
     * stale URL. Deactivate or filter rgperf_footer_assets_enabled false to undo.
     */
    public static function shared_product_medium_font() {
        static $url;
        if ($url !== null) return $url;
        $relative = 'plugins/rg-customer-studio/assets/geist.woff';
        $file = WP_CONTENT_DIR . '/' . $relative;
        $url = is_readable($file) && hash_file('sha256', $file) === self::GEIST_MEDIUM_HASH
            ? content_url($relative) : '';
        return $url;
    }

    public static function footer_assets($html, $block = array()) {
        if (is_admin() || (defined('REST_REQUEST') && REST_REQUEST) ||
            strpos($html, 'rgf-frame') === false || strpos($html, 'data-rgf') === false ||
            !apply_filters('rgperf_footer_assets_enabled', true)) return $html;
        static $manifest = null;
        if ($manifest === null) {
            $file=__DIR__.'/footer-assets.json';
            $manifest=is_readable($file) ? json_decode(file_get_contents($file), true) : array();
            if (!is_array($manifest)) $manifest=array();
        }
        $html = preg_replace_callback('~data:(font/woff|image/png);base64,([A-Za-z0-9+/=]+)~', function($m) use ($manifest) {
            $bytes=base64_decode($m[2], true); if ($bytes === false) return $m[0];
            $hash=hash('sha256', $bytes); $a=$manifest[$hash] ?? null;
            if (!$a || ($a['mime'] ?? '') !== $m[1] || strlen($bytes) !== ($a['bytes'] ?? -1) ||
                !preg_match('~^assets/footer/[a-f0-9]{20}\.(?:woff|png)$~', (string)($a['file'] ?? ''))) return $m[0];
            $path=__DIR__.'/'.$a['file'];
            if (!is_readable($path) || filesize($path) !== $a['bytes'] || hash_file('sha256', $path) !== $hash) return $m[0];
            if ($hash === self::GEIST_MEDIUM_HASH && function_exists('is_product') &&
                is_product() && function_exists('rgps_active') && rgps_active()) {
                $shared = self::shared_product_medium_font();
                if ($shared) return esc_url($shared);
            }
            return esc_url(plugins_url($a['file'], __FILE__));
        }, $html);
        // RG-116: the existing footer logo is below the page's primary content.
        // Native lazy loading still discovers it when the footer nears view.
        if (class_exists('WP_HTML_Tag_Processor')) {
            $images=new WP_HTML_Tag_Processor($html);
            while ($images->next_tag('IMG')) {
                if (!preg_match('/(?:^|\s)rgf-hero-wordmark(?:\s|$)/',(string)$images->get_attribute('class'))) continue;
                if ($images->get_attribute('loading')===null) $images->set_attribute('loading','lazy');
                $images->set_attribute('decoding','async');
            }
            $html=$images->get_updated_html();
        }
        return $html;
    }

    /** Read-only admin diagnostics, deliberately no public debug endpoint. */
    public static function checks() {
        if (!current_user_can('manage_options')) wp_die('Administrator access required.', '', array('response' => 403));
        nocache_headers();
        $fonts = get_option('kirki_downloaded_font_files', array());
        $font_count = 0;
        foreach ((array)$fonts as $path) {
            if (is_string($path) && strpos(wp_normalize_path($path), wp_normalize_path(WP_CONTENT_DIR . '/fonts/')) === 0 && is_readable($path)) $font_count++;
        }
        $routes = array('Home' => home_url('/'), 'Shop' => function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/'), 'Search' => add_query_arg(array('s'=>'bands', 'post_type'=>'product', 'rghc_results'=>1), home_url('/')));
        if (function_exists('wc_get_product')) { $product = wc_get_product(1099); if ($product) $routes['Product'] = $product->get_permalink(); }
        foreach (get_posts(array('post_type'=>array('page','product'),'post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC')) as $entry) { $routes[$entry->post_title.' #'.$entry->ID]=get_permalink($entry); }
        foreach (get_terms(array('taxonomy'=>'product_cat','hide_empty'=>false)) as $term) { $link=get_term_link($term); if (!is_wp_error($link)) $routes['Category: '.$term->name]=$link; }
        header('Content-Type: text/html; charset=' . get_bloginfo('charset'));
        ?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Roun Groun · Performance checks</title>
        <style>body{margin:0;padding:20px;background:#efe9e1;color:#322d29;font:16px/1.5 system-ui}h1{font-size:24px}button,a{font:inherit}button{padding:8px 14px;margin:4px;border:1px solid #d1c7bd;border-radius:8px;background:white;color:#72383d;cursor:pointer}iframe{display:block;background:white;border:1px solid #d1c7bd;height:820px;max-width:none}label{margin-right:8px}.viewport{overflow:auto;max-width:100%;padding:8px 0}select{font:inherit;padding:8px}small{display:block}</style>
        <h1>Performance checks · <?php echo esc_html(self::VERSION); ?></h1>
        <p id="font-result"><?php echo (int)$font_count; ?> existing local font mappings available. No options or business records changed.</p>
        <p>Rollback: deactivate Roun Groun Performance. No presentation stylesheet is added. Journey tracking can be disabled separately in Tools.</p>
        <label for="route">Page</label><select id="route"><?php foreach ($routes as $name=>$url) echo '<option value="'.esc_url($url).'">'.esc_html($name).'</option>'; ?></select>
        <div id="widths"><?php foreach (array(320,390,768,1280) as $width) echo '<button type="button" data-width="'.(int)$width.'">'.(int)$width.'px</button>'; ?></div>
        <small id="size">390px viewport</small><div class="viewport"><iframe id="preview" title="Live staging page" width="390" src="<?php echo esc_url($routes['Home']); ?>"></iframe></div>
        <script>document.querySelector('#widths').addEventListener('click',function(e){var w=e.target.dataset.width;if(!w)return;document.querySelector('#preview').width=w;document.querySelector('#size').textContent=w+'px viewport';});document.querySelector('#route').addEventListener('change',function(e){document.querySelector('#preview').src=e.target.value;});</script>
        <script src="<?php echo esc_url(plugins_url('admin-audit.js', __FILE__)); ?>?ver=<?php echo esc_attr(self::VERSION); ?>"></script>
        </html><?php
        exit;
    }
}
RG_Performance::boot();

// RG45: optional isolated analytics module; never remove existing payment integration hooks.
if (is_readable(__DIR__.'/includes/behaviour.php')) require_once __DIR__.'/includes/behaviour.php';

// RG-90: invalidate only the modified cart file on recovery pages. Normal routes
// keep their existing URL and eager startup. This is not a new public endpoint.
add_filter('script_loader_src', function ($src, $handle) {
    if ($handle === 'rgcs-cart' && !is_admin() && is_404()) return add_query_arg('rg90', '1', $src);
    return $src;
}, 20, 2);

/**
 * RG-108: shared cache policy. Public presentation may be cached; current
 * commerce/session/form data may not. Explicit LSCache signals are necessary:
 * a no-store response header alone did not prevent cached REST responses.
 */
final class RG_Commerce_Cache {
    private static $changed = array();
    private static $tagged = array();

    public static function boot() {
        add_filter('rest_pre_dispatch', array(__CLASS__, 'rest'), PHP_INT_MAX, 3);
        add_filter('rest_post_dispatch', array(__CLASS__, 'rest_headers'), PHP_INT_MAX, 3);
        add_action('template_redirect', array(__CLASS__, 'private_page'), 0);
        add_action('template_redirect', array(__CLASS__, 'public_product_ttl'), 99);
        foreach (array('woocommerce_product_get_price', 'woocommerce_product_variation_get_price',
            'woocommerce_product_get_stock_status', 'woocommerce_product_variation_get_stock_status') as $hook) {
            add_filter($hook, array(__CLASS__, 'product_tag'), 100, 2);
        }
        foreach (array('save_post_product', 'save_post_product_variation', 'woocommerce_update_product',
            'woocommerce_update_product_variation', 'woocommerce_product_set_stock',
            'woocommerce_variation_set_stock', 'woocommerce_product_set_stock_status',
            'woocommerce_variation_set_stock_status') as $hook) {
            add_action($hook, array(__CLASS__, 'product_changed'), 100);
        }
        add_action('before_delete_post', array(__CLASS__, 'before_delete'));
        // Flush before LiteSpeed sends its purge headers (shutdown priority 0),
        // including REST saves whose response may be finalized earlier.
        add_action('litespeed_purge_finalize', array(__CLASS__, 'purge_changes'));
        add_action('shutdown', array(__CLASS__, 'purge_changes'), -100);
    }

    /** RG-118: retain the native cache policy and purge tags. Extend the
     * ordinary guest product's one-hour base TTL. LiteSpeed/Woo may shorten
     * this further (for example at a scheduled sale boundary).
     */
    public static function public_product_ttl() {
        if (!has_action('litespeed_control_set_ttl') || !function_exists('is_product') || !is_product() ||
            is_user_logged_in() || is_preview() || post_password_required() ||
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || !empty($_GET) ||
            !empty($_COOKIE['woocommerce_items_in_cart'])) {
            return;
        }
        foreach (array_keys($_COOKIE) as $name) {
            if (strpos($name, 'wp_woocommerce_session_') === 0) {
                return;
            }
        }
        if ((int) apply_filters('litespeed_control_ttl', 0) === HOUR_IN_SECONDS) {
            do_action('litespeed_control_set_ttl', 8 * HOUR_IN_SECONDS, 'Roun Groun public product TTL');
        }
    }

    public static function live_route($route) {
        return (bool) preg_match('~^/(?:rgh|rgfs|wc/store)(?:/|$)~', $route);
    }

    public static function no_cache() {
        if (!defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); }
        do_action('litespeed_control_set_nocache', 'Roun Groun live commerce/session data');
        if (!headers_sent()) {
            nocache_headers();
            header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
            header('Vary: Cookie', false);
        }
    }

    public static function rest($result, $server, $request) {
        // Home Studio also calls rest_do_request while building public HTML.
        // Only an actual incoming REST request may change the outer response.
        if (defined('REST_REQUEST') && REST_REQUEST && self::live_route($request->get_route())) { self::no_cache(); }
        return $result;
    }

    public static function rest_headers($response, $server, $request) {
        if (self::live_route($request->get_route())) {
            if (defined('REST_REQUEST') && REST_REQUEST) { self::no_cache(); }
            $response->header('Cache-Control', 'private, no-store, no-cache, must-revalidate, max-age=0');
            $response->header('Vary', 'Cookie');
        }
        return $response;
    }

    public static function private_page() {
        if ((function_exists('is_account_page') && is_account_page())
            || (function_exists('is_cart') && is_cart())
            || (function_exists('is_checkout') && is_checkout())
            || get_query_var('rgfs_form') || (class_exists('RGR_Centre') && RGR_Centre::mode())) {
            self::no_cache();
        }
    }

    public static function product_tag($value, $product) {
        if (is_admin() || !$product instanceof WC_Product) { return $value; }
        foreach (array_filter(array($product->get_id(), $product->get_parent_id())) as $id) {
            if (!isset(self::$tagged[$id])) {
                self::$tagged[$id] = true;
                do_action('litespeed_tag_add_post', $id);
            }
        }
        return $value;
    }

    public static function product_changed($product) {
        $id = $product instanceof WC_Product ? $product->get_id() : absint($product);
        if (!$id) { return; }
        self::$changed[$id] = true;
        $parent = wp_get_post_parent_id($id);
        if ($parent) { self::$changed[$parent] = true; }
    }

    public static function before_delete($id) {
        if (in_array(get_post_type($id), array('product', 'product_variation'), true)) {
            self::product_changed($id);
        }
    }

    public static function purge_changes() {
        if (!self::$changed) { return; }
        // One batch per request, after Woo saves metadata/terms/stock. Product
        // tags invalidate every custom card placement, including query variants.
        $ids = array_keys(self::$changed);
        self::$changed = array();
        $ids[] = absint(get_option('page_on_front'));
        if (function_exists('wc_get_page_id')) { $ids[] = wc_get_page_id('shop'); }
        foreach (array_unique(array_filter($ids, static function($id){ return $id > 0; })) as $id) {
            do_action('litespeed_purge_post', $id);
        }
    }
}
RG_Commerce_Cache::boot();

/** RG-114: delivery only. No cache, transaction, identity or stored-content writes. */
final class RG_Site_Delivery {
    private static $inline_bytes = 0;
    private static $script_bytes = 0;
    public static function owned() {
        if (is_admin() || is_preview() || is_feed() || is_embed() || wp_doing_ajax() ||
            (defined('REST_REQUEST') && REST_REQUEST) || !apply_filters('rgperf_site_delivery_enabled', true)) return false;
        return RG_Performance::frontend_safe() || (class_exists('RGCK_Checkout') && RGCK_Checkout::active());
    }
    private static function product_page() {
        return function_exists('is_product') && is_product() &&
            function_exists('rgps_active') && rgps_active() && self::owned();
    }

    /** Keep shared assets cacheable. WordPress retains head placement when a
     * remaining head consumer needs one of these registrations.
     */
    public static function product_script_groups() {
        $scripts = wp_scripts();
        $handles = array(
            'jquery', 'jquery-core', 'jquery-migrate', 'underscore', 'wp-util',
            'jquery-blockui', 'wc-jquery-blockui', 'wc-add-to-cart',
            'js-cookie', 'wc-js-cookie', 'woocommerce', 'wc-cart-fragments',
            'wc-add-to-cart-variation', 'wc-single-product',
        );
        foreach ($handles as $handle) {
            if (isset($scripts->registered[$handle])) {
                $scripts->add_data($handle, 'group', 1);
            }
        }
    }

    /** Galleries are attached to the Woo variation response. For products with
     * many combinations, keep only the selected combination on the wire.
     */
    public static function variation_threshold($threshold) {
        return min((int) $threshold, 6);
    }

    private const GALLERY_SIZES = '(max-width: 740px) calc(100vw - 34px), (max-width: 980px) calc(50vw - 36px), (max-width: 1280px) calc(53vw - 57px), 615px';
    private static $gallery_hero = 0;

    public static function product_image_sizes($props) {
        if (!empty($props['srcset'])) {
            $props['sizes'] = self::GALLERY_SIZES;
        }
        return $props;
    }

    public static function gallery_options($options) {
        $options['preloadImages'] = false;
        return $options;
    }

    public static function remember_gallery_hero($id, $attachments, $product) {
        if ($product->get_id() === get_queried_object_id()) {
            self::$gallery_hero = (int) $id;
        }
        return $id;
    }

    public static function register() {
        if (!self::owned()) return;
        if (self::product_page()) {
            add_action('wp_print_scripts', array(__CLASS__, 'product_script_groups'), PHP_INT_MAX);
            add_filter('woocommerce_ajax_variation_threshold', array(__CLASS__, 'variation_threshold'), 20);
            add_filter('rtwpvg_get_image_props', array(__CLASS__, 'product_image_sizes'), 30);
            add_filter('rtwpvg_slider_js_options', array(__CLASS__, 'gallery_options'), 30);
            add_filter('rtwpvg_post_thumbnail_id', array(__CLASS__, 'remember_gallery_hero'), PHP_INT_MAX, 3);
        }
        add_filter('style_loader_tag', array(__CLASS__, 'style'), 120, 2);
        add_filter('script_loader_tag', array(__CLASS__, 'password_loader'), 120, 3);
        add_filter('script_loader_tag', array(__CLASS__, 'blocking_script'), 130, 3);
        add_filter('rtwpvg_gallery_image_inner_html', array(__CLASS__, 'gallery_image'), 120, 5);
        add_filter('script_loader_src', array(__CLASS__, 'asset_version'), 120, 2);
        add_filter('style_loader_src', array(__CLASS__, 'asset_version'), 120, 2);
        add_action('wp_head', array(__CLASS__, 'early_resources'), 2);
        add_action('wp_footer', array(__CLASS__, 'activate'), -100);
        add_action('wp_enqueue_scripts', array(__CLASS__, 'trim'), PHP_INT_MAX);
        add_action('wp_print_styles', array(__CLASS__, 'trim'), 3);
        add_action('wp_print_footer_scripts', array(__CLASS__, 'trim'), 3);
        // Native Unicode stays native; branded UI uses SVG. Admin/editor/mail untouched.
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_action('wp_enqueue_scripts', 'wp_enqueue_emoji_styles');
        wp_dequeue_style('wp-emoji-styles');
    }
    /** RG-116: identical trusted local bytes, at the same parser position.
     * Native inline callers keep their synchronous dependencies and ordering.
     * Deferred/async/module/SRI scripts and unknown sources stay untouched.
     */
    public static function blocking_script($html,$handle,$src) {
        if (!self::owned() || self::product_page() || !class_exists('WP_HTML_Tag_Processor')) return $html;
        $core=array('jquery-core'=>'js/jquery/jquery.min.js','jquery-migrate'=>'js/jquery/jquery-migrate.min.js',
            'underscore'=>'js/underscore.min.js','wp-util'=>'js/wp-util.min.js',
            'wp-hooks'=>'js/dist/hooks.min.js','wp-i18n'=>'js/dist/i18n.min.js');
        $woo=array('wc-js-cookie'=>'js-cookie/js.cookie.min.js','woocommerce'=>'frontend/woocommerce.min.js',
            'wc-country-select'=>'frontend/country-select.min.js','wc-address-i18n'=>'frontend/address-i18n.min.js',
            'wc-custom-place-order-button'=>'frontend/utils/custom-place-order-button.min.js');
        if (isset($core[$handle])) $expected=includes_url($core[$handle]);
        elseif (isset($woo[$handle])) $expected=content_url('/plugins/woocommerce/assets/js/'.$woo[$handle]);
        elseif ($handle==='rgcs-signin') $expected=content_url('/plugins/rg-customer-studio/assets/signin.js');
        elseif (in_array($handle,array('jquery-blockui','wc-jquery-blockui'),true)) $expected=content_url('/plugins/woocommerce/assets/js/jquery-blockui/jquery.blockUI.min.js');
        elseif ($handle==='password-strength-meter') $expected=admin_url('js/password-strength-meter.min.js');
        else return $html;
        $url=wp_parse_url($src);$allow=wp_parse_url($expected);
        if (!$url || ($url['host']??'')!==($allow['host']??'') || ($url['path']??'')!==($allow['path']??'')) return $html;
        $tag=new WP_HTML_Tag_Processor($html);if (!$tag->next_tag('SCRIPT')) return $html;
        $actual=wp_parse_url((string)$tag->get_attribute('src'));
        if (!$actual || ($actual['host']??'')!==($url['host']??'') || ($actual['path']??'')!==($url['path']??'')) return $html;
        foreach (array('async','defer','integrity','onload','nomodule') as $attr) if ($tag->get_attribute($attr)!==null) return $html;
        $type=$tag->get_attribute('type');if ($type && !in_array(strtolower($type),array('text/javascript','application/javascript'),true)) return $html;
        $file=self::local_asset($src,'js');
        if (!$file || self::$script_bytes+filesize($file)>262144) return $html;
        $js=file_get_contents($file);if ($js===false || stripos($js,'</script')!==false) return $html;
        self::$script_bytes+=strlen($js);
        $attrs=array('id'=>$tag->get_attribute('id')?:$handle.'-js','data-rg116-inline'=>'1');
        if ($type) $attrs['type']=$type;
        if ($tag->get_attribute('nonce')) $attrs['nonce']=$tag->get_attribute('nonce');
        return wp_get_inline_script_tag($js,$attrs);
    }
    /** Resolve only local content/includes/admin public assets, with realpath containment. */
    public static function local_asset($href,$extension) {
        $url=wp_parse_url($href);if (!$url || !isset($url['host'],$url['path'])) return false;
        $roots=array(array(content_url('/'),WP_CONTENT_DIR));
        if (defined('ABSPATH') && defined('WPINC')) {
            $roots[]=array(includes_url('/'),ABSPATH.WPINC);
            $roots[]=array(admin_url('/'),ABSPATH.'wp-admin');
        }
        foreach ($roots as $pair) {
            $base=wp_parse_url($pair[0]);
            if (($url['host']??'')!==($base['host']??'') || strpos($url['path'],$base['path'])!==0) continue;
            $root=realpath($pair[1]);$file=realpath($pair[1].'/'.substr($url['path'],strlen($base['path'])));
            if ($root && $file && strpos($file,$root.DIRECTORY_SEPARATOR)===0 &&
                pathinfo($file,PATHINFO_EXTENSION)===$extension && is_readable($file) && filesize($file)>0) return $file;
        }
        return false;
    }
    public static function asset_version($src, $handle) {
        if ($handle === 'rgh-home') return add_query_arg('rg-delivery','114-1',$src);
        if (!in_array($handle,array('rtwpvg','rtwpvg-slider'),true)) return $src;
        // Vendor uses defined(WP_DEBUG), not its value, so WP_DEBUG=false still
        // produces a new time() URL per request. Keep vendor bytes unchanged.
        $url=wp_parse_url($src); $base=wp_parse_url(content_url('/plugins/woo-product-variation-gallery/assets/'));
        if (!$url || ($url['host']??'')!==($base['host']??'') || strpos($url['path']??'',$base['path'])!==0) return $src;
        $relative=substr($url['path'],strlen($base['path']));
        if (!preg_match('~^(?:css|js)/(?:slick-)?rtwpvg(?:\.min)?\.(?:css|js)$~',$relative)) return $src;
        $file=WP_CONTENT_DIR.'/plugins/woo-product-variation-gallery/assets/'.$relative;
        if (!is_readable($file)) return $src;
        $src=add_query_arg('ver','rg114-'.filemtime($file).'-'.filesize($file),$src);
        return $handle==='rtwpvg'?self::gallery_asset($src,$file):$src;
    }
    /** RG-114: keep an identical first gallery instead of replacing its LCP node.
     * Only exact reviewed Radius sources qualify. Future vendor updates fall
     * back unchanged. Output is public static JS, content-addressed and atomic;
     * no execution endpoint, vendor edit, customer data or database write.
     */
    public static function gallery_asset($src,$file) {
        if (!function_exists('is_product') || !is_product() || !function_exists('rgps_active') || !rgps_active()) return $src;
        $known=array(
            'rtwpvg.js'=>'54116fd48a528fafeff193d36e52f6f8022f8477d7a8f87f273f1d73cfeae73e',
            'rtwpvg.min.js'=>'a127e3eb1d88d2a9ec8a71655acbead7c86ecd12e53d369855dc757966333771'
        );
        $name=basename($file);
        if (!isset($known[$name]) || !is_readable($file) || hash_file('sha256',$file)!==$known[$name]) return $src;
        $js=file_get_contents($file); if ($js===false) return $src;
        $min=$name==='rtwpvg.min.js';
        $anchor=$min?'this._item.trigger("before_rtwpvg_load",[i]);':"this._item.trigger('before_rtwpvg_load', [images]);";
        if (substr_count($js,$anchor)!==1) return $src;
        $guard=<<<'JS'
if((function(ctx,images){try{
 if(ctx.is_grid_layout||!Array.isArray(images)||images.length<2||!ctx._item[0].closest('.rgps-gallery-shell'))return false;
 const wrapper=ctx._slider.find('.swiper-wrapper').get(0),rail=ctx._thumbnail.find('.swiper-wrapper').get(0);
 if(!wrapper||!rail)return false;
 const frames=Array.from(wrapper.children).filter(el=>el.matches('.rtwpvg-gallery-image:not(.swiper-slide-duplicate)'));
 const thumbs=Array.from(rail.children).filter(el=>el.matches('.rtwpvg-thumbnail-image:not(.swiper-slide-duplicate)'));
 if(frames.length!==images.length||thumbs.length!==images.length)return false;
 const equal=(el,data,attrs)=>!!el&&attrs.every(pair=>String(el.getAttribute('data-rg-gallery-'+pair[0])??el.getAttribute(pair[0])??'')===String(data[pair[1]]==null?'':data[pair[1]]));
 const attrs=[['src','src'],['alt','alt'],['title','title'],['data-caption','caption'],['data-src','full_src'],['data-large_image','full_src'],['data-large_image_width','full_src_w'],['data-large_image_height','full_src_h'],['srcset','srcset'],['sizes','sizes'],['width','src_w'],['height','src_h']];
 const small=[['src','gallery_thumbnail_src'],['alt','alt'],['title','title'],['width','gallery_thumbnail_src_w'],['height','gallery_thumbnail_src_h']];
 return images.every((data,index)=>data&&data.src&&!data.rtwpvg_video_link&&!data.extra_params&&!frames[index].querySelector('video,iframe')&&equal(frames[index].querySelector('.rtwpvg-single-image-container img'),data,attrs)&&equal(thumbs[index].querySelector('img'),data,small));
}catch(ignore){return false;}})(this,__RG_IMAGES__)){
 if(this.swiperSlider&&typeof this.swiperSlider.slideTo==='function')this.swiperSlider.slideTo(0,0);
 this.init();this.imagesLoaded();this.hasVideo();this.removeLoading();return;
}
JS;
        $guard=str_replace('__RG_IMAGES__',$min?'i':'images',$guard);
        $js=str_replace($anchor,$anchor.$guard,$js);
        $template_anchor = $min ? 'i.map((function(i){return wp.template("rtwpvg-slider-template")(i)}))' : "images.map(function (image) {\n          var template = wp.template('rtwpvg-slider-template');\n          return template(image);\n        })";
        if (substr_count($js, $template_anchor) !== 1) return $src;
        $template = <<<'JS'
(function(ctx, images) {
 const render = wp.template('rtwpvg-slider-template');
 const ownedSlider = ctx.slider_enabled && !ctx.is_grid_layout && ctx._item[0].closest('.rgps-gallery-shell');
 return images.map(function(image, index) {
  const markup = render(image);
  if (!ownedSlider || !index || !image.src || !image.gallery_thumbnail_src || image.rtwpvg_video_link || image.extra_params) return markup;
  const fragment = document.createElement('template');
  fragment.innerHTML = markup;
  const node = fragment.content.querySelector('.rtwpvg-single-image-container img');
  if (!node) return markup;
  node.setAttribute('data-rg-gallery-src', node.getAttribute('src'));
  node.setAttribute('data-rg-gallery-srcset', node.getAttribute('srcset') || '');
  node.removeAttribute('srcset');
  node.setAttribute('src', image.gallery_thumbnail_src);
  node.setAttribute('loading', 'lazy');
  node.setAttribute('decoding', 'async');
  node.setAttribute('fetchpriority', 'low');
  return fragment.innerHTML;
 });
})(this,__RG_IMAGES__)
JS;
        $js = str_replace($template_anchor, str_replace('__RG_IMAGES__', $min ? 'i' : 'images', $template), $js);
        $hash=hash('sha256',$js); $upload=wp_upload_dir(null,false);
        if (!empty($upload['error']) || empty($upload['basedir']) || empty($upload['baseurl'])) return $src;
        $dir=rtrim($upload['basedir'],'/').'/roun-groun-delivery';
        if (!is_dir($dir) && !wp_mkdir_p($dir)) return $src;
        $output='radius-'.substr($hash,0,24).'.js'; $target=$dir.'/'.$output;
        if (!is_file($target) || hash_file('sha256',$target)!==$hash) {
            $temp=@tempnam($dir,'rg-radius-');
            if ($temp===false) return $src;
            if (dirname($temp)!==$dir) { @unlink($temp); return $src; }
            if (@file_put_contents($temp,$js,LOCK_EX)!==strlen($js)) { @unlink($temp); return $src; }
            @chmod($temp,0644);
            if (!@rename($temp,$target)) { @unlink($temp); return $src; }
        }
        $query=wp_parse_url($src,PHP_URL_QUERY);
        return rtrim($upload['baseurl'],'/').'/roun-groun-delivery/'.$output.($query?'?'.$query:'');
    }
    public static function trim() {
        if (self::product_page()) {
            $styles = wp_styles();
            if (isset($styles->registered['rtwpvg'])) {
                $style = $styles->registered['rtwpvg'];
                // Radius uses only search and arrow icons. Existing Studio SVGs
                // handle zoom and the CSS below supplies the gallery arrows.
                $style->deps = array_diff($style->deps, array('dashicons'));
            }
        }
        // RG-116: these custom pages render their own catalogue, dialogs and
        // forms. Keep native Woo sheets for every native commerce/embedded UI.
        $native=(function_exists('is_account_page') && is_account_page()) ||
            (function_exists('is_cart') && is_cart()) || (function_exists('is_checkout') && is_checkout()) ||
            (function_exists('is_product') && is_product()) || is_page(array('return-request','cancellation-request'));
        $custom=(is_front_page() && wp_script_is('rgh-home','enqueued')) ||
            (((function_exists('is_shop') && is_shop()) || (function_exists('is_product_taxonomy') && is_product_taxonomy())) && wp_style_is('rgi-shop-gallery','enqueued')) ||
            (is_search() && class_exists('RGHC_Search') && RGHC_Search::results_request()) || is_404() ||
            is_page(array('contact','about','about-roun-groun','shipping-policy','privacy-policy','terms-and-conditions','refund_returns','refund-returns'));
        $content=RG_Performance::context_content();
        if ($custom && !$native && stripos($content,'wp:woocommerce/')===false &&
            !preg_match('/\[(?:(?:woocommerce|product|wc_)[\w-]*|add_to_cart(?:_url)?|shop_messages|recent_products|sale_products|best_selling_products|top_rated_products|featured_products)\b/i',$content)) {
            foreach (array('woocommerce-layout','woocommerce-smallscreen','woocommerce-general','brands-styles') as $h) wp_dequeue_style($h);
        }
        // The dedicated wishlist route is rendered by RGCS_Account::wishlist,
        // not the old stored YITH shortcode. Keep YITH's PHP manager/storage and
        // custom RGH_Store_UI transport, remove only its unused React UI root.
        $custom_wishlist = class_exists('RGCS_Studio') && class_exists('RGCS_Account') &&
            is_page((int)get_option('yith_wcwl_wishlist_page_id'));
        $checkout = class_exists('RGCK_Checkout') && RGCK_Checkout::active();
        if ($custom_wishlist || $checkout) {
            wp_dequeue_script('yith-wcwl-add-to-wishlist');
            wp_dequeue_style('yith-wcwl-add-to-wishlist');
            wp_dequeue_style('yith-wcwl-main');
            // Dependencies remain registered; any other queued consumer retains them.
        }
        // Be conservative with automatically inserted campaigns: any published
        // campaign keeps all countdown assets, even without a post shortcode.
        if (defined('HURRYT_POST_TYPE') && post_type_exists(HURRYT_POST_TYPE)) {
            $counts = wp_count_posts(HURRYT_POST_TYPE);
            if ($counts && empty($counts->publish)) {
                wp_dequeue_style('hurrytimer');
                foreach (array('hurryt-cookie', 'hurryt-countdown', 'hurrytimer') as $h) wp_dequeue_script($h);
            }
        }
    }
    public static function activate() {
        wp_print_inline_script_tag("document.querySelectorAll('link[data-rg-parallel-style]').forEach(function(l){l.rel='stylesheet';l.removeAttribute('as');});", array('id'=>'rg114-activate-styles'));
        if (self::product_page()) {
            wp_print_inline_script_tag(<<<'JS'
document.querySelectorAll('.rgps-gallery-shell .rtwpvg-slider').forEach(function(slider) {
    function load(image) {
        const src = image.getAttribute('data-rg-gallery-src');
        if (!src) return;
        const candidates = image.getAttribute('data-rg-gallery-srcset');
        if (candidates) image.setAttribute('srcset', candidates);
        image.setAttribute('src', src);
        image.removeAttribute('data-rg-gallery-src');
        image.removeAttribute('data-rg-gallery-srcset');
    }
    const observer = 'IntersectionObserver' in window ? new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (!entry.isIntersecting || entry.intersectionRatio < 0.1) return;
            observer.unobserve(entry.target);
            load(entry.target);
        });
    }, {root:slider, threshold:0.1}) : null;
    function watch() {
        if (observer) observer.disconnect();
        slider.querySelectorAll('img[data-rg-gallery-src]').forEach(function(image) {
            if (observer) observer.observe(image);
            else load(image);
        });
    }
    watch();
    const wrapper = slider.querySelector('.swiper-wrapper');
    if (wrapper && 'MutationObserver' in window) {
        new MutationObserver(watch).observe(wrapper, {childList:true});
    }
});
JS
            , array('id'=>'rg118-gallery-demand'));
        }
    }
    public static function style($html, $handle) {
        $critical = array('rghc-header','rghc-shell','rghc-ui-vectors',
            'roun-groun-about','rgcb-contact-page','rgcb-page-symbols',
            'rgps-store','rgps-polish','rgps-comfort','rtwpvg','swiper',
            'rgck','rgck-refinement','rgck-editor','rgcm-clarity',
            'woocommerce-layout','woocommerce-smallscreen','woocommerce-general','select2','brands-styles','dashicons','hurrytimer',
            'contact-form-7','rg-shipping-page');
        $account = (function_exists('is_account_page') && is_account_page()) ||
            is_page((int)get_option('yith_wcwl_wishlist_page_id')) ||
            is_page(array('return-request','cancellation-request'));
        $catalogue = (function_exists('is_shop') && is_shop()) ||
            (function_exists('is_product_taxonomy') && is_product_taxonomy()) || is_search();
        if ($account || (function_exists('is_cart') && is_cart())) {
            $critical = array_merge($critical, array('rgcs-cart','rgcs-integration','rgcs-account',
                'rga-refinement','rga-account-quality','rga-order-status','rga-delivery-scene','rgr-centre','rgr-calm'));
        }
        if ($catalogue) $critical = array_merge($critical, array('rgcs-catalogue','rgh-store-ui','rgi-shop-gallery'));
        $parallel = array('rgh-store-ui','rgcs-cart','rgcs-integration','rgh-modal-controls',
            'rgcs-catalogue','rgcs-account','rga-refinement','rgps-reviews','rgrv-reviews','rgh-product-reach');
        $product = self::product_page();
        if ($product) {
            // Studio CSS owns the initial layout. Load native Woo rules for
            // controls, notices and embeds without placing them before first paint.
            $secondary = array('woocommerce-layout', 'woocommerce-smallscreen',
                'woocommerce-general', 'brands-styles', 'dashicons', 'select2');
            $critical = array_diff($critical, $secondary);
            $parallel = array_merge($parallel, $secondary);
        }
        // Retained native Woo form styles stay critical. trim() alone decides
        // whether the current custom route has no native presentation consumer.
        if (!in_array($handle, array_merge($critical,$parallel), true) || !class_exists('WP_HTML_Tag_Processor')) return $html;
        $tag = new WP_HTML_Tag_Processor($html);
        if (!$tag->next_tag('LINK') || $tag->get_attribute('rel') !== 'stylesheet') return $html;
        if (!in_array($handle, $critical, true)) {
            $tag->set_attribute('rel','preload'); $tag->set_attribute('as','style');
            $tag->set_attribute('data-rg-parallel-style','1');
            if ($product) {
                $tag->set_attribute('fetchpriority', 'low');
            }
            return $tag->get_updated_html().'<noscript>'.$html.'</noscript>';
        }
        $href = $tag->get_attribute('href');
        $file = self::local_asset($href,'css');
        if (!$file || self::$inline_bytes+filesize($file)>524288) return $html;
        $css = file_get_contents($file);
        if ($css===false || stripos($css,'@import')!==false || stripos($css,'</style')!==false) return $html;
        // Preserve exact rules, original cascade positions/media and original URL bases.
        $css = preg_replace_callback('~url\(\s*(?:"([^"]*)"|\'([^\']*)\'|([^)\s]*))\s*\)~i', static function($m) use($href) {
            $v=$m[1]!==''?$m[1]:($m[2]!==''?$m[2]:($m[3]??''));
            if ($v==='' || preg_match('~^(?:[a-z][a-z0-9+.-]*:|//|#)~i',$v)) return $m[0];
            return 'url("'.str_replace(array('\\','"',"\r","\n"),array('\\\\','\\"','',''),WP_Http::make_absolute_url($v,$href)).'")';
        },$css);
        if ($css===null) return $html;
        if ($product && $handle === 'rgps-polish') {
            $relative = 'plugins/roun-groun-product-studio/assets/fonts/geist-500.woff';
            $font = WP_CONTENT_DIR . '/' . $relative;
            $shared = RG_Performance::shared_product_medium_font();
            if ($shared && is_readable($font) && hash_file('sha256', $font) === RG_Performance::GEIST_MEDIUM_HASH) {
                $css = str_replace('url("' . content_url($relative) . '")', 'url("' . $shared . '")', $css);
            }
        }
        $css=preg_replace('/^\s*@charset\s+["\'][^"\']+["\'];\s*/i','',$css);
        self::$inline_bytes+=strlen($css);
        $attrs=array('id'=>$handle.'-css','media'=>$tag->get_attribute('media')?:'all','data-rg-initial-style'=>'1');
        if ($tag->get_attribute('nonce')) $attrs['nonce']=$tag->get_attribute('nonce');
        return '<style'.wp_sanitize_script_attributes($attrs).'>'.$css.'</style>';
    }
    public static function early_resources() {
        if (self::product_page()) {
            // Match the native gallery's source selection. Omitting href keeps
            // browsers without responsive preload support from fetching a
            // second candidate. The image element already has an eager fallback.
            $product = wc_get_product(get_queried_object_id());
            $image_id = $product ? $product->get_image_id() : 0;
            $image_size = apply_filters('woocommerce_gallery_image_size', 'woocommerce_single');
            $srcset = $image_id ? wp_get_attachment_image_srcset($image_id, $image_size) : false;
            if ($srcset) {
                echo '<link rel="preload" as="image" fetchpriority="high" imagesrcset="' .
                    esc_attr($srcset) . '" imagesizes="' . esc_attr(self::GALLERY_SIZES) . '">';
            }
        }
        if (!is_front_page()) echo '<link rel="preload" as="font" type="font/woff" crossorigin href="'.esc_url(content_url('plugins/rg-customer-studio/assets/geist.woff')).'">'."\n";
        if (self::product_page()) {
            // The Studio image carousel is square. Keep its outer geometry when
            // Radius clears its inline wrapper height during a variation rebuild.
            echo '<style id="rg118-gallery-space">.rgps-gallery-shell .rtwpvg-slider:has(.rtwpvg-single-image-container):not(:has(.rtwpvg-single-video-container)){aspect-ratio:1/1;overflow:hidden}.rgps-gallery-shell .rtwpvg-slider:has(.rtwpvg-single-image-container):not(:has(.rtwpvg-single-video-container))>.swiper-wrapper{min-height:100%}</style>';
            // Radius hides its entire gallery until JS/images initialize. Expose
            // only the first frame while loading; completed/variation states keep
            // the vendor's own slider. No duplicate image or second gallery.
            // Radius blur/gray selectors add a class to the container. The
            // owned-shell selector must outrank those variants, including their
            // filter:blur(5px), or LCP still waits for gallery initialization.
            // Only the loading state changes; initialized/variation UI is native.
            echo '<style id="rg114-gallery-first-frame">.rgps-enabled .rgps-gallery-shell .rtwpvg-images .rtwpvg-wrapper.loading-rtwpvg .rtwpvg-container{opacity:1;visibility:visible;filter:none}.rgps-enabled .rgps-gallery-shell .rtwpvg-wrapper.loading-rtwpvg::after{display:none}.rtwpvg-wrapper.loading-rtwpvg .rtwpvg-slider .swiper-wrapper{display:flex}.rtwpvg-wrapper.loading-rtwpvg .rtwpvg-slider .swiper-slide{flex:0 0 100%;max-width:100%}.rtwpvg-wrapper.loading-rtwpvg .rtwpvg-slider{overflow:hidden}</style>';
            echo '<style id="rg118-gallery-icons">.rgps-gallery-shell .dashicons-arrow-left-alt2::before,.rgps-gallery-shell .dashicons-arrow-right-alt2::before{content:"";display:inline-block;vertical-align:.12em;width:.48em;height:.48em;border:solid currentColor;border-width:0 .09em .09em 0;transform:rotate(135deg)}.rgps-gallery-shell .dashicons-arrow-right-alt2::before{transform:rotate(-45deg)}.rgps-gallery-shell .dashicons-search:empty::before,.rgps-gallery-shell .dashicons-search:has(.screen-reader-text)::before{content:"";display:inline-block;width:.65em;height:.65em;border:.11em solid currentColor;border-radius:50%}.rgps-gallery-shell .dashicons-search:empty::after,.rgps-gallery-shell .dashicons-search:has(.screen-reader-text)::after{content:"";display:inline-block;width:.35em;height:.11em;background:currentColor;transform:translate(-.02em,.05em) rotate(45deg);transform-origin:left}</style>';
        }
    }
    public static function gallery_image($html,$image,$template,$attachment_id,$options) {
        if (!function_exists('is_product') || !is_product() || !function_exists('rgps_active') || !rgps_active() || !class_exists('WP_HTML_Tag_Processor')) return $html;
        $p=wc_get_product(get_queried_object_id()); if (!$p) return $html;
        $main=(int)$attachment_id===(self::$gallery_hero ?: (int)$p->get_image_id());
        $tag=new WP_HTML_Tag_Processor($html); if (!$tag->next_tag('IMG')) return $html;
        $tag->set_attribute('loading',$main?'eager':'lazy');
        $tag->set_attribute('decoding','async');
        $tag->set_attribute('fetchpriority',$main?'high':'low');
        if (!$main && self::$gallery_hero && !empty($options['is_main_thumbnail']) &&
            !empty($image['gallery_thumbnail_src']) && empty($image['rtwpvg_video_link']) &&
            function_exists('rtwpvg') && rtwpvg()->get_option('upgrade_slider_scripts') &&
            apply_filters('rtwpvg_thumbnail_position', 'bottom') !== 'grid') {
            // Keep the native image node and zoom metadata. Native lazy loading
            // and imagesLoaded may fetch near-offscreen slides even before a swipe.
            $src = $tag->get_attribute('src');
            if (is_string($src) && $src !== '') {
                $tag->set_attribute('data-rg-gallery-src', $src);
                $tag->set_attribute('data-rg-gallery-srcset', (string)$tag->get_attribute('srcset'));
                $tag->set_attribute('src', $image['gallery_thumbnail_src']);
                $tag->remove_attribute('srcset');
            }
        }
        // Full-resolution data-src/zoom, srcset and all vendor event hooks remain.
        return $tag->get_updated_html();
    }
    public static function password_loader($html,$handle,$src) {
        if ($handle!=='zxcvbn-async') return $html;
        // Keep native WP/Woo scoring and submit validation. Load the 800KB scorer
        // only when a native new-password control is used, never at window.load
        // on an ordinary login page. No strength rules or server handlers change.
        $js=<<<'JS'
(()=>{'use strict';let pending=null;const selector='#reg_password,#account_password,#password_1';
function load(){if(typeof window.zxcvbn==='function')return Promise.resolve();if(pending)return pending;
 pending=new Promise((ok,bad)=>{const s=document.createElement('script');s.src=_zxcvbnSettings.src;s.async=true;s.dataset.rgPasswordScorer='loading';
 s.onload=()=>{s.dataset.rgPasswordScorer='loaded';document.querySelectorAll(selector).forEach(el=>{if(window.jQuery)jQuery(el).trigger('keyup').trigger('change');});ok();};
 s.onerror=()=>{s.dataset.rgPasswordScorer='failed';pending=null;s.remove();bad(new Error('Password checker unavailable'));};document.head.appendChild(s);});return pending;}
function request(e){if(e.target.matches(selector))load().catch(()=>{});}
document.addEventListener('focusin',request,true);document.addEventListener('input',request,true);
document.addEventListener('submit',e=>{const form=e.target;if(!(form instanceof HTMLFormElement))return;
 const input=form.querySelector(selector);if(!input||!input.value||typeof window.zxcvbn==='function')return;
 e.preventDefault();e.stopImmediatePropagation();if(form.dataset.rgPasswordPending)return;form.dataset.rgPasswordPending='1';form.setAttribute('aria-busy','true');const button=e.submitter;
 load().then(()=>{delete form.dataset.rgPasswordPending;form.removeAttribute('aria-busy');if(button&&button.disabled)return;
 if(form.requestSubmit)form.requestSubmit(button||undefined);else if(button)button.click();
 }).catch(()=>{delete form.dataset.rgPasswordPending;form.removeAttribute('aria-busy');let msg=form.querySelector('[data-rg-password-error]');if(!msg){msg=document.createElement('p');msg.dataset.rgPasswordError='';msg.setAttribute('role','alert');form.appendChild(msg);}msg.textContent='The password check could not load. Please check your connection and try again.';});
},true);document.querySelectorAll(selector).forEach(el=>{if(el.value)load().catch(()=>{});});})();
JS;
        $attrs=array('id'=>'rg114-password-loader');
        if (class_exists('WP_HTML_Tag_Processor')) { $tag=new WP_HTML_Tag_Processor($html); if($tag->next_tag('SCRIPT') && $tag->get_attribute('nonce')) $attrs['nonce']=$tag->get_attribute('nonce'); }
        return wp_get_inline_script_tag($js,$attrs);
    }
}
add_action('wp',array('RG_Site_Delivery','register'),30);


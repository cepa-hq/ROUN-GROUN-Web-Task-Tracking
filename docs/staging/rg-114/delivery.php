<?php
/** RG-114: delivery only. No cache, transaction, identity or stored-content writes. */
final class RG_Site_Delivery {
    private static $inline_bytes = 0;
    public static function owned() {
        if (is_admin() || is_preview() || is_feed() || is_embed() || wp_doing_ajax() ||
            (defined('REST_REQUEST') && REST_REQUEST) || !apply_filters('rgperf_site_delivery_enabled', true)) return false;
        return RG_Performance::frontend_safe() || (class_exists('RGCK_Checkout') && RGCK_Checkout::active());
    }
    public static function register() {
        if (!self::owned()) return;
        add_filter('style_loader_tag', array(__CLASS__, 'style'), 120, 2);
        add_filter('script_loader_tag', array(__CLASS__, 'password_loader'), 120, 3);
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
        return is_readable($file)?add_query_arg('ver','rg114-'.filemtime($file).'-'.filesize($file),$src):$src;
    }
    public static function trim() {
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
    }
    public static function style($html, $handle) {
        $critical = array('rghc-header','rghc-shell','rghc-ui-vectors',
            'roun-groun-about','rgcb-contact-page','rgcb-page-symbols',
            'rgps-store','rgps-polish','rgps-comfort','rtwpvg','swiper',
            'rgck','rgck-refinement','rgck-editor','rgcm-clarity');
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
        // Native Woo CSS may style visible account/cart/product/checkout forms.
        // Only defer it on wholly custom information/collection/404 surfaces.
        if (!$account && !(function_exists('is_cart') && is_cart()) &&
            !(function_exists('is_checkout') && is_checkout()) && !(function_exists('is_product') && is_product())) {
            $parallel = array_merge($parallel, array('woocommerce-layout','woocommerce-smallscreen','woocommerce-general'));
        }
        if (!in_array($handle, array_merge($critical,$parallel), true) || !class_exists('WP_HTML_Tag_Processor')) return $html;
        $tag = new WP_HTML_Tag_Processor($html);
        if (!$tag->next_tag('LINK') || $tag->get_attribute('rel') !== 'stylesheet') return $html;
        if (!in_array($handle, $critical, true)) {
            $tag->set_attribute('rel','preload'); $tag->set_attribute('as','style');
            $tag->set_attribute('data-rg-parallel-style','1');
            return $tag->get_updated_html().'<noscript>'.$html.'</noscript>';
        }
        $href = $tag->get_attribute('href');
        $base = wp_parse_url(content_url('/')); $url = wp_parse_url($href);
        if (!$url || ($url['host'] ?? '') !== ($base['host'] ?? '') ||
            strpos($url['path'] ?? '', $base['path']) !== 0) return $html;
        $root = realpath(WP_CONTENT_DIR);
        $file = realpath(WP_CONTENT_DIR.'/'.substr($url['path'],strlen($base['path'])));
        if (!$root || !$file || strpos($file,$root.DIRECTORY_SEPARATOR)!==0 ||
            pathinfo($file,PATHINFO_EXTENSION)!=='css' || !is_readable($file) ||
            !filesize($file) || self::$inline_bytes+filesize($file)>327680) return $html;
        $css = file_get_contents($file);
        if ($css===false || stripos($css,'@import')!==false || stripos($css,'</style')!==false) return $html;
        // Preserve exact rules, original cascade positions/media and original URL bases.
        $css = preg_replace_callback('~url\(\s*(?:"([^"]*)"|\'([^\']*)\'|([^)\s]*))\s*\)~i', static function($m) use($href) {
            $v=$m[1]!==''?$m[1]:($m[2]!==''?$m[2]:($m[3]??''));
            if ($v==='' || preg_match('~^(?:[a-z][a-z0-9+.-]*:|//|#)~i',$v)) return $m[0];
            return 'url("'.str_replace(array('\\','"',"\r","\n"),array('\\\\','\\"','',''),WP_Http::make_absolute_url($v,$href)).'")';
        },$css);
        if ($css===null) return $html;
        $css=preg_replace('/^\s*@charset\s+["\'][^"\']+["\'];\s*/i','',$css);
        self::$inline_bytes+=strlen($css);
        $attrs=array('id'=>$handle.'-css','media'=>$tag->get_attribute('media')?:'all','data-rg-initial-style'=>'1');
        if ($tag->get_attribute('nonce')) $attrs['nonce']=$tag->get_attribute('nonce');
        return '<style'.wp_sanitize_script_attributes($attrs).'>'.$css.'</style>';
    }
    public static function early_resources() {
        if (!is_front_page()) echo '<link rel="preload" as="font" type="font/woff" crossorigin href="'.esc_url(content_url('plugins/rg-customer-studio/assets/geist.woff')).'">'."\n";
        if (function_exists('is_product') && is_product() && function_exists('rgps_active') && rgps_active()) {
            // Radius hides its entire gallery until JS/images initialize. Expose
            // only the first frame while loading; completed/variation states keep
            // the vendor's own slider. No duplicate image or second gallery.
            echo '<style id="rg114-gallery-first-frame">body .rtwpvg-images .rtwpvg-wrapper.loading-rtwpvg .rtwpvg-container{opacity:1;visibility:visible}.rtwpvg-wrapper.loading-rtwpvg .rtwpvg-slider .swiper-wrapper{display:flex}.rtwpvg-wrapper.loading-rtwpvg .rtwpvg-slider .swiper-slide{flex:0 0 100%;max-width:100%}.rtwpvg-wrapper.loading-rtwpvg .rtwpvg-slider{overflow:hidden}</style>';
        }
    }
    public static function gallery_image($html,$image,$template,$attachment_id,$options) {
        if (!function_exists('is_product') || !is_product() || !function_exists('rgps_active') || !rgps_active() || !class_exists('WP_HTML_Tag_Processor')) return $html;
        $p=wc_get_product(get_queried_object_id()); if (!$p) return $html;
        $main=(int)$attachment_id===(int)$p->get_image_id();
        $tag=new WP_HTML_Tag_Processor($html); if (!$tag->next_tag('IMG')) return $html;
        $tag->set_attribute('loading',$main?'eager':'lazy');
        $tag->set_attribute('decoding','async');
        $tag->set_attribute('fetchpriority',$main?'high':'low');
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

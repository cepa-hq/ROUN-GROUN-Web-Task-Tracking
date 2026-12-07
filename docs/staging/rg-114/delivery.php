<?php
/** RG-114: public delivery assets only; no customer or transaction writes. */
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
 const equal=(el,data,attrs)=>!!el&&attrs.every(pair=>String(el.getAttribute(pair[0])||'')===String(data[pair[1]]==null?'':data[pair[1]]));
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
            // Radius blur/gray selectors add a class to the container. The
            // owned-shell selector must outrank those variants, including their
            // filter:blur(5px), or LCP still waits for gallery initialization.
            // Only the loading state changes; initialized/variation UI is native.
            echo '<style id="rg114-gallery-first-frame">.rgps-enabled .rgps-gallery-shell .rtwpvg-images .rtwpvg-wrapper.loading-rtwpvg .rtwpvg-container{opacity:1;visibility:visible;filter:none}.rgps-enabled .rgps-gallery-shell .rtwpvg-wrapper.loading-rtwpvg::after{display:none}.rtwpvg-wrapper.loading-rtwpvg .rtwpvg-slider .swiper-wrapper{display:flex}.rtwpvg-wrapper.loading-rtwpvg .rtwpvg-slider .swiper-slide{flex:0 0 100%;max-width:100%}.rtwpvg-wrapper.loading-rtwpvg .rtwpvg-slider{overflow:hidden}</style>';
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

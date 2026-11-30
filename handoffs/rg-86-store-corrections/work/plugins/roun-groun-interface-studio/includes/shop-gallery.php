<?php
/**
 * RG-35 Gallery shop SHELL. Catalogue Studio owns all product cards, images,
 * badges, prices, ratings, wishlist state, profiles and quicklook controllers.
 * Do not copy its grid or mutate its files here. Native commerce query/form
 * parameters remain the filter engine; no second product array or endpoint.
 * Preserve the existing payment templates and their authorization paths.
 */
defined('ABSPATH') || exit;
final class RGI_Shop_Gallery {
    const OPTION = 'rgi_shop_gallery';
    private static $opened = false;
    private static $term_cache = null;
    private static $attribute_cache = null;

    public static function boot() {
        add_action('wp', array(__CLASS__, 'configure'), 80);
        add_action('template_redirect', array(__CLASS__, 'clean_query'), 9);
        add_action('wp_enqueue_scripts', array(__CLASS__, 'assets'), 10020);
        add_filter('body_class', array(__CLASS__, 'body_class'));
        add_action('admin_menu', array(__CLASS__, 'menu'));
        add_action('admin_init', array(__CLASS__, 'register'));
    }
    public static function defaults() {
        return array('enabled'=>1, 'eyebrow'=>'The Roun Groun collection',
            'heading'=>'Room for', 'accent'=>'your next move.',
            'description'=>'Explore gear for strength training, outdoor adventures and everyday movement. Find what fits your plans.',
            'collection'=>'Explore the collection', 'filter_label'=>'Filter products',
            'help_heading'=>'Need a hand choosing?', 'help_text'=>'Talk to the Roun Groun team.');
    }
    public static function settings() { return array_merge(self::defaults(), (array)get_option(self::OPTION, array())); }
    public static function active() {
        return !is_admin() && !is_feed() && !is_embed() && function_exists('is_shop') && self::settings()['enabled'] &&
            (is_shop() || is_product_taxonomy() || (is_search() && get_query_var('post_type') === 'product'));
    }
    public static function body_class($classes) { if (self::active()) { $classes[]='rgshop-gallery'; } return $classes; }
    public static function configure() {
        if (!self::active()) { return; }
        // Only replace archive introduction/controls. Shared card and loop
        // template callbacks, query ordering, purchase and tracking stay intact.
        remove_action('woocommerce_before_shop_loop', array('RGCS_Catalogue','archive_intro'), 5);
        remove_action('woocommerce_no_products_found', array('RGCS_Catalogue','archive_intro'), 5);
        remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
        remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
        add_action('woocommerce_before_shop_loop', array(__CLASS__, 'open'), 1);
        add_action('woocommerce_after_shop_loop', array(__CLASS__, 'close'), 100);
        add_action('woocommerce_no_products_found', array(__CLASS__, 'open'), 1);
        add_action('woocommerce_no_products_found', array(__CLASS__, 'close'), 100);
    }
    public static function assets() {
        if (!self::active()) { return; }
        wp_enqueue_style('rgi-shop-gallery', plugins_url('../assets/shop-gallery.css',__FILE__), array(), RGI_Studio::VERSION);
        wp_enqueue_script('rgi-shop-gallery', plugins_url('../assets/shop-gallery.js',__FILE__), array(), RGI_Studio::VERSION, array('in_footer'=>true,'strategy'=>'defer'));
    }
    public static function value($key) {
        return isset($_GET[$key]) && is_scalar($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public GET navigation
    }
    public static function clean_query() {
        if (!self::active() || ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') { return; }
        $empty=array();
        foreach (array('product_cat','min_price','max_price') as $key) {
            if (isset($_GET[$key]) && is_scalar($_GET[$key]) && self::value($key)==='') { $empty[]=$key; }
        }
        // Native price filters interpret an empty maximum as zero. The JS
        // form omits empty fields; this canonical fallback also supports no-JS.
        if ($empty) { wp_safe_redirect(remove_query_arg($empty),302); exit; }
    }
    public static function category() {
        $requested=self::value('product_cat');
        if ($requested) { return sanitize_title($requested); }
        if (is_product_category()) { $term=get_queried_object(); return $term instanceof WP_Term ? $term->slug : ''; }
        return '';
    }
    public static function terms() {
        if (self::$term_cache !== null) { return self::$term_cache; }
        $terms=get_terms(array('taxonomy'=>'product_cat','hide_empty'=>true,'orderby'=>'name'));
        if (is_wp_error($terms)) { return array(); }
        self::$term_cache=array_values(array_filter($terms, function($term){return $term->slug !== 'uncategorized';}));
        return self::$term_cache;
    }
    public static function attributes() {
        if (self::$attribute_cache !== null) { return self::$attribute_cache; }
        $result=array();
        foreach (wc_get_attribute_taxonomies() as $attribute) {
            $taxonomy=wc_attribute_taxonomy_name($attribute->attribute_name);
            if (!taxonomy_exists($taxonomy)) { continue; }
            $terms=get_terms(array('taxonomy'=>$taxonomy,'hide_empty'=>true));
            if (is_wp_error($terms) || !$terms) { continue; }
            $result[]=array('name'=>$attribute->attribute_name,'label'=>$attribute->attribute_label,'terms'=>$terms);
        }
        self::$attribute_cache=$result; return $result;
    }
    public static function persistent_query() {
        $out=array();
        foreach (array('orderby','min_price','max_price','s') as $key) { $v=self::value($key); if ($v!=='') { $out[$key]=$v; } }
        foreach (self::attributes() as $attribute) {
            $key='filter_'.$attribute['name']; $v=self::value($key);
            if ($v!=='') { $out[$key]=$v; $out['query_type_'.$attribute['name']]='or'; }
        }
        if (isset($out['s'])) { $out['post_type']='product'; }
        return $out;
    }
    public static function active_count() {
        $n=self::category() ? 1 : 0;
        if (self::value('min_price')!=='' || self::value('max_price')!=='') { $n++; }
        foreach (self::attributes() as $attribute) { if (self::value('filter_'.$attribute['name'])!=='') { $n++; } }
        return $n;
    }
    public static function icon($name) {
        $paths=array(
            'all'=>'<circle cx="24" cy="24" r="17"/><ellipse cx="24" cy="24" rx="9" ry="17"/><path d="M7 24h34"/>',
            'training'=>'<path d="M14 24h20M5 21v6m38-6v6"/><rect x="8" y="14" width="7" height="20" rx="2"/><rect x="33" y="14" width="7" height="20" rx="2"/>',
            'outdoors'=>'<path d="m5 38 15-25 12 25H5Zm21-12 6-10 12 22H32M16 20l4 5 4-5"/><circle cx="35" cy="8" r="3"/>',
            'bag'=>'<path d="M12 15h24l2 27H10l2-27Z"/><path d="M18 18V11a6 6 0 0 1 12 0v7"/>',
            'filter'=>'<path d="M6 12h36M6 24h36M6 36h36M16 6v12m16 0v12m-16 0v12"/>',
            'chevron'=>'<path d="m14 20 10 10 10-10"/>',
            'search'=>'<circle cx="21" cy="21" r="12"/><path d="m30 30 10 10"/>',
            'chat'=>'<path d="M40 29a6 6 0 0 1-6 6H16L6 42V12a6 6 0 0 1 6-6h22a6 6 0 0 1 6 6v17Z"/><path d="M14 16h18m-18 8h12"/>',
            'book'=>'<path d="M6 8h14l4 4 4-4h14v32H28l-4 2-4-2H6V8Zm18 4v30"/>',
            'parcel'=>'<path d="m6 14 18-8 18 8v22l-18 8-18-8V14Zm0 0 18 8 18-8m-18 8v22M14 10l20 8v10"/>',
            'close'=>'<path d="m13 13 22 22M35 13 13 35"/>');
        return '<svg viewBox="0 0 48 48" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'.($paths[$name]??$paths['all']).'</svg>';
    }
    public static function scene() {
        // Meaningful, original SVG: a dumbbell, a mountain trail and a tote.
        // No bitmap, canvas, blur filter or animation dependency is downloaded.
        return '<div class="rgshop-scene"><svg viewBox="0 0 520 330" role="img" aria-label="Training equipment, an outdoor trail and an everyday tote"><defs><linearGradient id="rgshop-paper" x2="1" y2="1"><stop stop-color="#fffdf9"/><stop offset="1" stop-color="#e9ded1"/></linearGradient><linearGradient id="rgshop-metal" x2="0" y2="1"><stop stop-color="#b9978c"/><stop offset=".5" stop-color="#efe3d8"/><stop offset="1" stop-color="#99706c"/></linearGradient></defs><path d="M35 270c110-42 335-42 450 0" fill="none" stroke="#cdbbb0"/><path d="M90 292h340" stroke="#ded1c5"/><g class="rgshop-scene-trail"><rect x="165" y="24" width="201" height="245" rx="88" fill="#e7dbcd"/><rect x="176" y="35" width="179" height="223" rx="79" fill="url(#rgshop-paper)" stroke="#cbb7a9"/><circle cx="297" cy="92" r="14" fill="#d8bcb0"/><path d="m190 177 56-84 58 84h-114Zm91-38 28-42 34 62M231 115l15 16 14-17" fill="none" stroke="#72383d" stroke-width="2" stroke-linejoin="round"/><path d="M257 177c-38 18 60 27 3 48-15 5-34 12-39 23" fill="none" stroke="#b59b8b" stroke-width="3" stroke-linecap="round"/><text x="264" y="70" text-anchor="middle">EXPLORE</text></g><g class="rgshop-scene-weight"><rect x="31" y="116" width="177" height="143" rx="25" transform="rotate(-9 120 190)" fill="#f9f2e9" stroke="#cab4a8"/><rect x="72" y="164" width="90" height="13" rx="5" transform="rotate(-9 120 190)" fill="url(#rgshop-metal)" stroke="#72383d"/><rect x="60" y="143" width="19" height="56" rx="5" transform="rotate(-9 120 190)" fill="#72383d"/><rect x="153" y="143" width="19" height="56" rx="5" transform="rotate(-9 120 190)" fill="#72383d"/><path d="m64 145 9-1m85-13 9-1" stroke="#c99da1" stroke-width="2"/><text x="121" y="229" text-anchor="middle" transform="rotate(-9 120 190)">TRAIN</text></g><g class="rgshop-scene-bag"><rect x="338" y="127" width="149" height="147" rx="25" transform="rotate(8 410 200)" fill="#e5d7c8" stroke="#c4aa99"/><g transform="rotate(8 410 200)"><path d="M378 170h64l6 68h-76l6-68Z" fill="url(#rgshop-paper)" stroke="#72383d" stroke-width="2"/><path d="M392 174v-18a18 18 0 0 1 36 0v18" fill="none" stroke="#72383d" stroke-width="3" stroke-linecap="round"/><path d="M381 179h57" stroke="#d1b9a9"/><text x="410" y="214" text-anchor="middle" class="rgshop-scene-wordmark">roun groun</text><text x="410" y="256" text-anchor="middle">EVERYDAY</text></g></g><path d="M119 76v16m-8-8h16M409 82v12m-6-6h12" stroke="#a37572" stroke-width="1.7" stroke-linecap="round"/><circle cx="81" cy="101" r="3" fill="#d0aaa0"/></svg><p>One collection. Many ways to move.</p></div>';
    }
    public static function open() {
        if (self::$opened || !self::active()) { return; }
        self::$opened=true; $c=self::settings(); $terms=self::terms(); $cat=self::category();
        $total=(int)wc_get_loop_prop('total', 0);
        echo '<section class="rgshop-hero"><div class="rgshop-hero-copy"><p class="rgshop-eyebrow">'.esc_html($c['eyebrow']).'</p>';
        if (is_product_taxonomy() || is_search()) {
            echo '<h1>'.esc_html(is_search() ? 'Search results' : woocommerce_page_title(false)).'</h1>';
        } else { echo '<h1>'.esc_html($c['heading']).'<br><span>'.esc_html($c['accent']).'</span></h1>'; }
        echo '<p class="rgshop-intro">'.esc_html($c['description']).'</p><a class="rgshop-explore" href="'.esc_url(wc_get_page_permalink('shop').'#rgshop-collection').'">Explore all products<span aria-hidden="true"></span></a></div>'.self::scene().'</section>';
        echo '<nav class="rgshop-categories" aria-label="Shop by collection"><a class="rgshop-category" href="'.esc_url(wc_get_page_permalink('shop')).'"'.(!$cat?' aria-current="page"':'').'>'.self::icon('all').'<span><strong>All products</strong><small>The complete collection</small></span></a>';
        foreach ($terms as $term) {
            $url=get_term_link($term); if (is_wp_error($url)) { continue; }
            $name=html_entity_decode($term->name,ENT_QUOTES,'UTF-8');
            $outdoor=preg_match('/outdoor|camp|hik|adventure/i',$term->slug);
            $home=preg_match('/home|everyday|carry|bag/i',$term->slug);
            $icon=$outdoor?'outdoors':($home?'bag':'training');
            echo '<a class="rgshop-category" href="'.esc_url(add_query_arg(self::persistent_query(),$url)).'"'.($cat===$term->slug?' aria-current="page"':'').'>'.self::icon($icon).'<span><strong>'.esc_html($name).'</strong><small>'.esc_html($outdoor?'Explore a little further':($home?'Gear for your daily plans':'Strength & movement')).'</small></span></a>';
        }
        echo '</nav><section id="rgshop-collection" class="rgshop-collection" aria-labelledby="rgshop-collection-title"><div class="rgshop-section-heading"><div><p class="rgshop-eyebrow">Find your fit</p><h2 id="rgshop-collection-title">'.esc_html($c['collection']).'</h2></div><span class="rgshop-section-note">Explore the collection, your way.</span></div><div class="rgshop-layout"><aside class="rgshop-sidebar">';
        self::filters($terms);
        echo '<div class="rgshop-assistance">'.self::icon('chat').'<p>'.esc_html($c['help_heading']).'</p><a href="'.esc_url(home_url('/contact/')).'">'.esc_html($c['help_text']).'</a></div></aside><div class="rgshop-results"><div class="rgshop-toolbar"><p class="rgshop-result-count" role="status">'.esc_html(sprintf(_n('%s product','%s products',$total,'roun-groun'),number_format_i18n($total))).'</p>';
        if (woocommerce_product_loop()) { woocommerce_catalog_ordering(); }
        echo '</div>';
        if (self::active_count() || self::value('s')) {
            echo '<div class="rgshop-filter-status"><span>'.esc_html(self::value('s') ? 'Search: '.self::value('s') : 'Your filters are applied').'</span><a href="'.esc_url(wc_get_page_permalink('shop')).'">Clear filters</a></div>';
        }
        // The next HTML is the ACTUAL shared catalogue loop. Do not render a
        // copied product grid, wrap each card, or attach a second action handler.
    }
    public static function filters($terms) {
        $attributes=self::attributes(); $exclude=array('product_cat','min_price','max_price','paged','product-page','submit');
        foreach ($attributes as $a) { $exclude[]='filter_'.$a['name']; $exclude[]='query_type_'.$a['name']; }
        $n=self::active_count(); $c=self::settings();
        $action=wc_get_page_permalink('shop');
        // Collection is an explicit GET selection. Submit to the shop base so
        // clearing/changing it cannot retain a conflicting taxonomy permalink.
        echo '<details class="rgshop-filter-menu" id="rgshop-filter-menu"><summary>'.self::icon('filter').'<span>'.esc_html($c['filter_label']).'</span>'.($n?'<b class="rgshop-filter-count">'.esc_html($n).'</b>':'').self::icon('chevron').'</summary><div class="rgshop-filter-panel"><form method="get" action="'.esc_url($action).'" class="rgshop-filter-form"><p class="rgshop-filter-intro">Narrow down your selection.</p>';
        wc_query_string_form_fields(null,$exclude);
        echo '<label class="rgshop-field"><span>Collection</span><span class="rgshop-select"><select name="product_cat"><option value="">All products</option>';
        foreach ($terms as $term) { echo '<option value="'.esc_attr($term->slug).'" '.selected(self::category(),$term->slug,false).'>'.esc_html(html_entity_decode($term->name,ENT_QUOTES,'UTF-8')).'</option>'; }
        echo '</select>'.self::icon('chevron').'</span></label><fieldset class="rgshop-price"><legend>Price range</legend><div><label><span>Minimum price</span><input type="number" name="min_price" min="0" step="any" inputmode="decimal" placeholder="Min ₹" value="'.esc_attr(self::value('min_price')).'"></label><label><span>Maximum price</span><input type="number" name="max_price" min="0" step="any" inputmode="decimal" placeholder="Max ₹" value="'.esc_attr(self::value('max_price')).'"></label></div></fieldset>';
        foreach ($attributes as $a) {
            $key='filter_'.$a['name'];
            echo '<label class="rgshop-field"><span>'.esc_html($a['label']).'</span><span class="rgshop-select"><select name="'.esc_attr($key).'"><option value="">All options</option>';
            foreach ($a['terms'] as $term) { echo '<option value="'.esc_attr($term->slug).'" '.selected(self::value($key),$term->slug,false).'>'.esc_html($term->name).'</option>'; }
            echo '</select>'.self::icon('chevron').'</span></label><input type="hidden" name="'.esc_attr('query_type_'.$a['name']).'" value="or">';
        }
        echo '<div class="rgshop-filter-actions"><button type="submit">Apply filters</button><a href="'.esc_url(wc_get_page_permalink('shop')).'">Reset filters</a></div></form></div></details>';
    }
    public static function close() {
        if (!self::$opened) { return; }
        echo '</div></div></section><section class="rgshop-service-strip" aria-label="Shopping information"><a href="'.esc_url(wc_get_page_permalink('shop').'#rgshop-collection').'">'.self::icon('book').'<span><strong>Know what you’re choosing.</strong><small>Detailed information on every product page.</small></span></a><a href="'.esc_url(home_url('/contact/')).'">'.self::icon('parcel').'<span><strong>Plan your delivery.</strong><small>Ask us about delivery and returns.</small></span></a><a href="'.esc_url(home_url('/contact/')).'">'.self::icon('chat').'<span><strong>We’re here to help.</strong><small>Speak with the Roun Groun team.</small></span></a></section>';
        self::$opened=false;
    }
    public static function menu() { add_submenu_page('woocommerce','Roun Groun Shop Page','Shop page','manage_woocommerce','rgi-shop-gallery',array(__CLASS__,'admin')); }
    public static function register() {
        register_setting('rgi_shop_gallery_group',self::OPTION,array('type'=>'array','sanitize_callback'=>array(__CLASS__,'sanitize'),'default'=>self::defaults()));
        add_filter('option_page_capability_rgi_shop_gallery_group',function(){return 'manage_woocommerce';});
    }
    public static function sanitize($raw) {
        $out=self::defaults(); $raw=is_array($raw)?$raw:array();
        $out['enabled']=empty($raw['enabled'])?0:1;
        foreach ($out as $key=>$value) { if ($key==='enabled') { continue; } $out[$key]=isset($raw[$key])&&is_scalar($raw[$key])?mb_substr(sanitize_text_field($raw[$key]),0,$key==='description'?500:160):$value; }
        return $out;
    }
    public static function admin() {
        if (!current_user_can('manage_woocommerce')) { return; }
        $c=self::settings();
        echo '<div class="wrap"><h1>Roun Groun shop page</h1><p>Edit the Gallery page introduction and controls. Product cards, features, prices and sizes stay in Catalogue / Product Studio. Categories and attribute filters update automatically from your products.</p><form method="post" action="options.php">';
        settings_fields('rgi_shop_gallery_group');
        echo '<table class="form-table"><tr><th>Gallery layout</th><td><label><input type="checkbox" name="'.esc_attr(self::OPTION).'[enabled]" value="1" '.checked($c['enabled'],1,false).'> Enable Gallery shop shell</label></td></tr>';
        foreach (array('eyebrow'=>'Intro label','heading'=>'Main heading','accent'=>'Heading second line','description'=>'Introduction','collection'=>'Collection heading','filter_label'=>'Filter dropdown label','help_heading'=>'Assistance heading','help_text'=>'Assistance link text') as $key=>$label) {
            echo '<tr><th><label for="rgi-shop-'.esc_attr($key).'">'.esc_html($label).'</label></th><td>';
            if ($key==='description') { echo '<textarea class="large-text" rows="3" id="rgi-shop-'.esc_attr($key).'" name="'.esc_attr(self::OPTION).'['.esc_attr($key).']">'.esc_textarea($c[$key]).'</textarea>'; }
            else { echo '<input class="regular-text" id="rgi-shop-'.esc_attr($key).'" name="'.esc_attr(self::OPTION).'['.esc_attr($key).']" value="'.esc_attr($c[$key]).'">'; }
            echo '</td></tr>';
        }
        echo '</table>'; submit_button('Save shop page'); echo '</form></div>';
    }
}

/** RG-86: Shop remains in the Woo product-archive sitemap. Remove only the
 * duplicate page entry, preserving every product and the canonical shop URL. */
add_filter('rank_math/sitemap/entry', function ($url,$type,$object) {
    if ($type==='post' && isset($object->ID,$object->post_type) && $object->post_type==='page'
        && function_exists('wc_get_page_id') && (int)$object->ID===(int)wc_get_page_id('shop')) return false;
    return $url;
},20,3);

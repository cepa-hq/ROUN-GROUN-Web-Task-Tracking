<?php defined('ABSPATH')||exit; ?>
<div class="rghc-slot" style="--rghc-height:<?php echo (int)$c['height']; ?>px">
<header id="rghc-header" class="rghc-ui" style="--rghc-bg:<?php echo esc_attr($c['background']); ?>;--rghc-fg:<?php echo esc_attr($c['foreground']); ?>;--rghc-surface:<?php echo esc_attr($c['surface']); ?>;--rghc-ink:<?php echo esc_attr($c['ink']); ?>;--rghc-logo:<?php echo (int)$c['logo_width']; ?>px;--rghc-mobile-logo:<?php echo (int)$c['mobile_logo_width']; ?>px;--rghc-height:<?php echo (int)$c['height']; ?>px" data-effect="<?php echo esc_attr($effect); ?>" data-density="<?php echo (int)$c['density']; ?>" data-mobile-effects="<?php echo (int)$c['mobile_effects']; ?>">
<canvas class="rghc-effects" aria-hidden="true"></canvas><div class="rghc-bar">
<div class="rghc-side rghc-left"><button type="button" class="rghc-icon-btn rghc-menu-trigger" data-rghc-open="rghc-menu" aria-controls="rghc-menu" aria-expanded="false" aria-label="Open menu"><?php echo self::icon('menu'); ?></button>
<?php if($c['search']): ?><button type="button" class="rghc-utility rghc-search-trigger" data-rghc-open="rghc-search" aria-controls="rghc-search" aria-expanded="false" aria-label="Search products"><?php echo self::icon('search'); ?><span class="rghc-label">Search</span></button><?php endif; ?>
<nav class="rghc-primary" aria-label="Primary navigation"><?php self::render_links($links); ?></nav></div>
<?php
// RG-116: use the existing logo derivatives at its actual CSS display widths.
// The configured source and centered layout remain the fallback for any logo.
$logo_key='logo-image-'.md5((string)$c['logo']);
$logo_id=wp_cache_get($logo_key,'rghc-public-assets');
if ($logo_id===false) {
    $logo_id=attachment_url_to_postid($c['logo']);
    if (!$logo_id) {
        $logo_id=attachment_url_to_postid(preg_replace('/-\d+x\d+(?=\.[a-z0-9]+(?:\?|$))/i','',$c['logo']));
        $logo_meta=$logo_id?wp_get_attachment_metadata($logo_id):array();
        $logo_files=array(basename($logo_meta['file']??''));
        foreach (($logo_meta['sizes']??array()) as $logo_size) $logo_files[]=$logo_size['file']??'';
        if (!in_array(basename((string)wp_parse_url($c['logo'],PHP_URL_PATH)),$logo_files,true)) $logo_id=0;
    }
    wp_cache_set($logo_key,(int)$logo_id,'rghc-public-assets',HOUR_IN_SECONDS);
}
$logo_srcset=$logo_id?wp_get_attachment_image_srcset((int)$logo_id,'full'):false;
$logo_sizes='(max-width:340px) 140px, (max-width:500px) '.(int)$c['mobile_logo_width'].'px, (max-width:1024px) 190px, '.(int)$c['logo_width'].'px';
?>
<a class="rghc-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Roun Groun home"><img src="<?php echo esc_url($c['logo']); ?>"<?php if($logo_srcset): ?> srcset="<?php echo esc_attr($logo_srcset); ?>" sizes="<?php echo esc_attr($logo_sizes); ?>"<?php endif; ?> width="1024" height="204" alt="roun groun" fetchpriority="high" decoding="async"></a>
<div class="rghc-side rghc-right">
<?php if($c['account']): ?><details class="rghc-account rghc-native-detail rghc-hover"><summary class="rghc-utility" aria-label="Account menu"><?php echo self::icon('account'); ?><span class="rghc-label rghc-customer-name"><?php echo esc_html($c['account_label']); ?></span></summary><nav class="rghc-dropdown rghc-account-content" aria-label="Your account"><?php self::render_links($accounts); ?></nav></details><?php endif; ?>
<?php if($c['cart']&&function_exists('wc_get_cart_url')): ?><details class="rghc-cart-control rghc-native-detail rghc-hover"><summary class="rghc-utility rghc-cart-trigger" data-rgcs-bag aria-label="Open cart"><span class="rghc-cart-icon"><?php echo self::icon('cart'); ?><span class="rghc-cart-count count" <?php if(!$count)echo 'hidden'; ?>><?php echo (int)$count; ?></span></span><span class="rghc-label"><?php echo esc_html($c['cart_label']); ?></span></summary><div class="rghc-dropdown rghc-cart-popover"><div class="rghc-popover-heading"><h2>Your cart</h2><button class="rghc-icon-btn" type="button" data-rghc-shut aria-label="Close cart"><?php echo self::icon('close'); ?></button></div><div class="rghc-cart-content"><p role="status">Loading cart…</p><a href="<?php echo esc_url(self::cart_url()); ?>">View cart</a></div></div></details><?php endif; ?>
</div></div></header></div>
<dialog id="rghc-menu" class="rghc-ui rghc-mobile-menu" aria-labelledby="rghc-menu-title"><div class="rghc-menu-top"><h2 id="rghc-menu-title">Menu</h2><button class="rghc-icon-btn" type="button" data-rghc-close aria-label="Close menu"><?php echo self::icon('close'); ?></button></div><nav aria-label="Mobile navigation"><?php self::render_links(self::mobile_links($c),'',true); ?></nav><nav class="rghc-mobile-account" aria-label="Account and assistance"><a href="<?php echo esc_url(self::account_url()); ?>"><?php echo self::menu_icon('account'); ?><span class="rghc-menu-label rghc-customer-name"><?php echo esc_html($c['account_label']); ?></span><?php echo self::icon('arrow'); ?></a><a href="<?php $wish=(int)get_option('yith_wcwl_wishlist_page_id');echo esc_url($wish?get_permalink($wish):home_url('/wishlist/')); ?>"><?php echo self::menu_icon('heart'); ?><span class="rghc-menu-label">Wishlist</span><?php echo self::icon('arrow'); ?></a><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php echo self::menu_icon('contact'); ?><span class="rghc-menu-label">Contact</span><?php echo self::icon('arrow'); ?></a></nav></dialog>
<?php if($c['search']): ?><dialog id="rghc-search" class="rghc-ui rghc-search-dialog" aria-labelledby="rghc-search-title"><div class="rghc-search-inner"><div class="rghc-popover-heading"><h2 id="rghc-search-title">Search</h2><button type="button" class="rghc-icon-btn" data-rghc-close aria-label="Close search"><?php echo self::icon('close'); ?></button></div><?php RGHC_Search::form('rghc-live-query'); ?><div class="rghc-search-layout"><aside class="rghc-search-cats" aria-label="Search categories"><?php RGHC_Search::categories(); ?></aside><div><p class="rghc-search-count" role="status" aria-live="polite">Loading products…</p><div class="rghc-search-grid" id="rghc-live-results"></div></div></div><div class="rghc-search-bottom"><a class="rghc-action rghc-all-results" href="<?php echo esc_url(RGHC_Search::url()); ?>">View all results <?php echo self::icon('arrow'); ?></a></div></div></dialog><?php endif; ?>
<div id="rghc-live-message" class="rghc-ui rghc-live-message" role="status" aria-live="polite"></div>
<noscript><nav class="rghc-ui rghc-noscript" aria-label="Website links"><?php self::render_links($links); ?><a href="<?php echo esc_url(self::account_url()); ?>">My account</a><a href="<?php echo esc_url(self::cart_url()); ?>">Cart</a><?php RGHC_Search::form('rghc-noscript-query'); ?></nav></noscript>


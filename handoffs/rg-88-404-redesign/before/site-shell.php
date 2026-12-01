<?php
/** Original Roun Groun host; keep business renderers, native hooks and SEO data. */
defined('ABSPATH') || exit;
RGHC_Shell::open();
?>
<main id="main" class="rghc-shell-main">
<?php
if (function_exists('is_product') && is_product()) {
    while (have_posts()) { the_post(); wc_get_template_part('content','single-product'); }
} elseif (function_exists('is_shop') && (is_shop() || is_product_taxonomy() || (is_search() && get_query_var('post_type')==='product'))) {
    echo '<div class="rghc-shop-shell">';
    do_action('woocommerce_before_main_content');
    do_action('woocommerce_shop_loop_header');
    if (woocommerce_product_loop()) {
        do_action('woocommerce_before_shop_loop');
        woocommerce_product_loop_start();
        if (wc_get_loop_prop('total')) { while (have_posts()) { the_post(); do_action('woocommerce_shop_loop'); wc_get_template_part('content','product'); } }
        woocommerce_product_loop_end();
        do_action('woocommerce_after_shop_loop');
    } else { do_action('woocommerce_no_products_found'); }
    do_action('woocommerce_after_main_content');
    echo '</div>';
} elseif (is_singular()) {
    while (have_posts()) { the_post();
        if (post_password_required()) { echo get_the_password_form(); }
        else { the_content(); wp_link_pages(); }
    }
} elseif (is_404()) {
    echo '<section class="rghc-basic-page"><h1>Page not found</h1><p>We couldn’t find this page. You can continue browsing our products.</p><a href="'.esc_url(function_exists('wc_get_page_permalink')?wc_get_page_permalink('shop'):home_url('/')).'">Browse products</a></section>';
} else {
    echo '<section class="rghc-basic-page">';
    if (is_search()) { echo '<h1>Search results</h1>'; } else { the_archive_title('<h1>','</h1>'); }
    if (have_posts()) { while (have_posts()) { the_post(); echo '<article><h2><a href="'.esc_url(get_permalink()).'">'.esc_html(get_the_title()).'</a></h2>'; the_excerpt(); echo '</article>'; } the_posts_pagination(); }
    else { echo '<p>No results found. Please try another search.</p>'; get_search_form(); }
    echo '</section>';
}
?>
</main>
<?php RGHC_Shell::close(); ?>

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
    /** RG-88: Only real 404 responses render this recovery panel. Keep the
     * native status, document, SEO, header/footer and all commerce branches.
     * Search is an ordinary GET to the established first-party results route;
     * no theme search widget, JavaScript dependency or new request handler. */
    $rghc_lost_shop = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
    ?>
    <style id="rghc-lost-style">
    .rghc-lost,.rghc-lost *,.rghc-lost *::before,.rghc-lost *::after{box-sizing:border-box}
    .rghc-lost{--lost-wine:#72383d;--lost-ink:#352b2a;--lost-muted:#756762;--lost-teal:#356e67;--lost-line:#e8dcd3;width:min(1160px,calc(100% - 48px));margin:clamp(24px,5vw,64px) auto 56px;font-family:inherit;color:var(--lost-ink);text-align:left}
    .rghc-lost h1,.rghc-lost p{margin:0;font-family:inherit}
    .rghc-lost a{color:inherit;text-decoration:none;box-shadow:none}
    .rghc-lost svg{display:block;width:22px;height:22px;flex-shrink:0;fill:none;stroke:currentColor;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}
    .rghc-lost a:focus-visible,.rghc-lost button:focus-visible,.rghc-lost input:focus-visible{outline:3px solid var(--lost-teal);outline-offset:4px}
    .rghc-lost-card{position:relative;isolation:isolate;overflow:hidden;border:1px solid var(--lost-line);border-radius:30px;background:linear-gradient(120deg,#fffdf9 30%,#f6ece2);box-shadow:0 18px 60px -44px #72383d80}
    .rghc-lost-card::before{content:"";position:absolute;inset:0 0 auto;height:4px;background:linear-gradient(90deg,#72383d,#b78857 44%,#7da69b);z-index:1}
    .rghc-lost-hero{display:grid;grid-template-columns:1.2fr 1fr;align-items:center;gap:32px;padding:clamp(28px,4.2vw,52px)}
    .rghc-lost-copy{position:relative;z-index:1;min-width:0}
    .rghc-lost .rghc-lost-label{display:inline-flex;align-items:center;gap:8px;margin-bottom:20px;font-size:12px;font-weight:600;letter-spacing:.13em;text-transform:uppercase;color:var(--lost-wine)}
    .rghc-lost-label::before{content:"";width:7px;height:7px;border-radius:50%;background:var(--lost-wine);box-shadow:0 0 0 5px #72383d0c}
    .rghc-lost h1{font-size:clamp(32px,3.7vw,48px);font-weight:650;line-height:1.12;letter-spacing:-.045em;color:var(--lost-ink);text-wrap:balance}
    .rghc-lost .rghc-lost-intro{max-width:37ch;margin-top:16px;font-size:16px;line-height:1.65;color:var(--lost-muted);font-weight:400}
    .rghc-lost-form{margin:28px 0 0;width:100%}
    .rghc-lost-form label{display:block;margin-bottom:10px;font-size:13px;font-weight:600;letter-spacing:0;color:var(--lost-ink)}
    .rghc-lost-field{display:flex;align-items:center;gap:12px;padding:7px 7px 7px 16px;min-width:0;border:1px solid #cdbbb0;border-radius:16px;background:#fff;box-shadow:0 5px 20px -15px #72383d66;transition:border-color .18s,box-shadow .18s}
    .rghc-lost-field:focus-within{border-color:var(--lost-teal);box-shadow:0 0 0 3px #356e671a}
    .rghc-lost-field>svg{width:20px;height:20px;color:var(--lost-muted)}
    .rghc-lost input[type=search]{display:block;flex:1;width:0;min-width:0;height:44px;margin:0;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none;color:var(--lost-ink);font-size:16px;font-weight:400;line-height:1.4;font-family:inherit;letter-spacing:0;outline-offset:2px}
    .rghc-lost input[type=search]::placeholder{color:#8a7b74;opacity:1}
    .rghc-lost button[type=submit]{display:inline-flex;justify-content:center;align-items:center;gap:10px;flex-shrink:0;min-height:46px;min-width:92px;margin:0;padding:0 16px;border:1px solid var(--lost-wine);border-radius:10px;background:var(--lost-wine);color:#fffaf6;font-size:13px;font-weight:600;line-height:1.2;font-family:inherit;letter-spacing:0;text-transform:none;box-shadow:none;cursor:pointer;transition:background .18s,transform .18s}
    .rghc-lost button[type=submit]:hover{background:#54272c;transform:translateY(-1px)}
    .rghc-lost button[type=submit] svg{width:16px;height:16px}
    .rghc-lost-suggestions{display:flex;flex-wrap:wrap;align-items:center;gap:4px 14px;margin-top:12px;font-size:12px;line-height:1.5}
    .rghc-lost-suggestions>span{color:var(--lost-muted)}
    .rghc-lost-suggestions a{display:inline-flex;align-items:center;min-height:44px;color:var(--lost-wine);font-weight:500;text-decoration:underline;text-decoration-color:#c8a6a2;text-underline-offset:4px;transition:text-decoration-color .18s}
    .rghc-lost-suggestions a:hover{text-decoration-color:var(--lost-wine)}
    .rghc-lost-art{position:relative;display:grid;place-items:center;min-width:0;aspect-ratio:1.15;color:var(--lost-wine)}
    .rghc-lost-art::before{content:"";position:absolute;width:92%;aspect-ratio:1;border:1px solid #72383d0e;border-radius:50%;background:radial-gradient(circle,#ffffffc2 0 42%,transparent 65%);box-shadow:0 0 0 25px #ffffff25,0 0 0 55px #ffffff12}
    .rghc-lost-art::after{content:"";position:absolute;inset:9%;border:1px dashed #ad8d6b55;border-radius:50%;transform:rotate(-20deg) scaleY(.58)}
    .rghc-lost-numerals{position:relative;z-index:1;display:flex;align-items:center;justify-content:center;gap:0;width:100%;font-size:clamp(120px,13vw,172px);font-weight:650;line-height:1;letter-spacing:-.09em;filter:drop-shadow(0 14px 15px #72383d12)}
    .rghc-lost-four{background:linear-gradient(140deg,#a26868,#72383d 56%,#4d2429);background-clip:text;-webkit-background-clip:text;color:transparent;padding-right:.04em}
    .rghc-lost-lens{position:relative;display:grid;place-items:center;width:.76em;height:.91em;margin:0 .015em 0 .04em;border-radius:50%;border:1px solid #a8786466;background:linear-gradient(130deg,#fdf4e7 2%,#e4c6a3 24%,#fff8ef 44%,#bb8c6e 70%,#f8e6d2 96%);box-shadow:inset 0 0 0 6px #fff6e759,0 8px 25px -14px #72383d80;transform:rotate(16deg);animation:rghc-lost-float 6s ease-in-out infinite}
    .rghc-lost-lens::before{content:"";position:absolute;inset:13%;border-radius:50%;border:1px solid #d2c1aa;background:linear-gradient(145deg,#fffdfa,#f5ebdd);box-shadow:inset 0 3px 10px #a0876719}
    .rghc-lost-lens svg{position:relative;width:52%;height:52%;color:var(--lost-teal);stroke-width:1.15;transform:rotate(-16deg)}
    .rghc-lost-star{position:absolute;z-index:1;color:#ae8152;top:14%;right:7%;width:21px!important;height:21px!important}
    .rghc-lost-dot{position:absolute;z-index:1;bottom:15%;left:8%;width:9px;height:9px;border-radius:50%;background:#356e67;box-shadow:0 0 0 7px #356e670b}
    .rghc-lost-nav{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid var(--lost-line);background:#ffffff65}
    .rghc-lost-nav a{display:flex;align-items:center;gap:15px;min-width:0;padding:25px 28px;transition:background .18s}
    .rghc-lost-nav a+a{border-left:1px solid var(--lost-line)}
    .rghc-lost-nav a:hover{background:#fffaf2}
    .rghc-lost-nav .rghc-lost-nav-icon{display:grid;place-items:center;flex-shrink:0;width:42px;height:42px;border:1px solid #72383d16;border-radius:13px;background:#72383d07;color:var(--lost-wine)}
    .rghc-lost-nav a:nth-child(2) .rghc-lost-nav-icon{background:#356e6709;border-color:#356e6722;color:var(--lost-teal)}
    .rghc-lost-nav a:nth-child(3) .rghc-lost-nav-icon{background:#b788570c;border-color:#b7885726;color:#8a603b}
    .rghc-lost-nav strong{display:block;font-size:14px;font-weight:600;line-height:1.4;letter-spacing:-.01em}
    .rghc-lost-nav small{display:block;margin-top:3px;font-size:12px;line-height:1.5;color:var(--lost-muted);font-weight:400}
    .rghc-lost-nav .rghc-lost-arrow{margin-left:auto;width:17px;height:17px;color:var(--lost-muted)}
    @keyframes rghc-lost-float{0%,100%{transform:translateY(0) rotate(16deg)}50%{transform:translateY(-5px) rotate(19deg)}}
    @media(max-width:900px){.rghc-lost-hero{gap:20px;padding:32px}.rghc-lost-nav a{padding:22px 18px;gap:10px}.rghc-lost-nav small{font-size:11px}.rghc-lost-nav .rghc-lost-arrow{display:none}.rghc-lost-numerals{font-size:130px}.rghc-lost-suggestions{column-gap:12px}}
    @media(max-width:680px){.rghc-lost{width:calc(100% - 28px);margin:22px auto 32px}.rghc-lost-card{border-radius:23px}.rghc-lost-hero{grid-template-columns:1fr;gap:5px;padding:22px}.rghc-lost-art{grid-row:1;aspect-ratio:auto;height:164px;width:min(100%,300px);justify-self:center;margin:0 0 12px}.rghc-lost-art::before{width:70%;height:145px;aspect-ratio:auto}.rghc-lost-numerals{font-size:146px;width:250px;max-width:100%}.rghc-lost-lens{height:.84em;width:.73em}.rghc-lost-art::after{inset:0 3%;transform:rotate(-20deg) scaleY(.64)}.rghc-lost-star{top:2%;right:1%}.rghc-lost-dot{bottom:5%;left:2%}.rghc-lost .rghc-lost-label{margin-bottom:13px;font-size:11px}.rghc-lost h1{font-size:34px}.rghc-lost .rghc-lost-intro{font-size:14px;margin-top:12px;max-width:38ch}.rghc-lost-form{margin-top:22px}.rghc-lost-field{gap:8px;padding-left:11px;border-radius:13px}.rghc-lost button[type=submit]{min-width:66px;padding:0 12px}.rghc-lost button[type=submit] svg{display:none}.rghc-lost-suggestions{gap:0 13px;font-size:11px;margin-top:8px}.rghc-lost-suggestions>span{flex-basis:100%}.rghc-lost-nav{grid-template-columns:1fr}.rghc-lost-nav a{padding:17px 22px;gap:13px}.rghc-lost-nav a+a{border-left:0;border-top:1px solid var(--lost-line)}.rghc-lost-nav small{font-size:12px}.rghc-lost-nav .rghc-lost-arrow{display:block}.rghc-lost-nav .rghc-lost-nav-icon{width:38px;height:38px;border-radius:11px}}
    @media(prefers-reduced-motion:reduce){.rghc-lost *{animation:none!important;transition:none!important}.rghc-lost button[type=submit]:hover{transform:none}}
    </style>
    <section class="rghc-lost" aria-labelledby="rghc-lost-heading">
      <div class="rghc-lost-card">
        <div class="rghc-lost-hero">
          <div class="rghc-lost-copy">
            <p class="rghc-lost-label">Error 404</p>
            <h1 id="rghc-lost-heading">Page not found.</h1>
            <p class="rghc-lost-intro">The link may have changed, or the address may be incorrect. Let’s help you find what you need.</p>
            <form class="rghc-lost-form" role="search" aria-label="Find products" action="<?php echo esc_url(home_url('/')); ?>" method="get">
              <label for="rghc-lost-query">What are you looking for?</label>
              <div class="rghc-lost-field">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg>
                <input id="rghc-lost-query" type="search" name="s" placeholder="Search products" required maxlength="120" enterkeyhint="search" aria-label="Search products on Roun Groun">
                <input type="hidden" name="post_type" value="product">
                <input type="hidden" name="rghc_results" value="1">
                <button type="submit">Search<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h16m-6-6 6 6-6 6"/></svg></button>
              </div>
            </form>
            <nav class="rghc-lost-suggestions" aria-label="Product search suggestions">
              <span>Try a quick search</span>
              <?php foreach (array('Resistance bands','Liquid chalk','Camping stove') as $rghc_lost_term) : ?>
                <a href="<?php echo esc_url(add_query_arg(array('s'=>$rghc_lost_term,'post_type'=>'product','rghc_results'=>1),home_url('/'))); ?>"><?php echo esc_html($rghc_lost_term); ?></a>
              <?php endforeach; ?>
            </nav>
          </div>
          <div class="rghc-lost-art" aria-hidden="true">
            <svg class="rghc-lost-star" viewBox="0 0 24 24" focusable="false"><path d="M12 2c0 7 3 10 10 10-7 0-10 3-10 10C12 15 9 12 2 12 9 12 12 9 12 2Z"/></svg>
            <div class="rghc-lost-numerals"><span class="rghc-lost-four">4</span><span class="rghc-lost-lens"><svg viewBox="0 0 64 64" focusable="false"><circle cx="32" cy="32" r="25"/><path d="m41 23-5 13-13 5 5-13 13-5Z"/><path d="M32 7v5m0 40v5M7 32h5m40 0h5"/></svg></span><span class="rghc-lost-four">4</span></div>
            <span class="rghc-lost-dot"></span>
          </div>
        </div>
        <nav class="rghc-lost-nav" aria-label="Find your way back">
          <a href="<?php echo esc_url($rghc_lost_shop); ?>"><span class="rghc-lost-nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 7h14l1 14H4L5 7Zm3 0V5a4 4 0 0 1 8 0v2"/></svg></span><span><strong>Shop all products</strong><small>Explore the full collection.</small></span><svg class="rghc-lost-arrow" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 5 7 7-7 7"/></svg></a>
          <a href="<?php echo esc_url(home_url('/')); ?>"><span class="rghc-lost-nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m3 10 9-7 9 7v11H3V10Zm6 11v-8h6v8"/></svg></span><span><strong>Back to home</strong><small>A fresh place to start.</small></span><svg class="rghc-lost-arrow" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 5 7 7-7 7"/></svg></a>
          <a href="<?php echo esc_url(home_url('/contact/')); ?>"><span class="rghc-lost-nav-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5H4l-2 2v-9.5A8.5 8.5 0 0 1 10.5 4h2a8.5 8.5 0 0 1 8.5 7.5Z"/><path d="M7 11h10M7 15h6"/></svg></span><span><strong>Need assistance?</strong><small>Talk to the Roun Groun team.</small></span><svg class="rghc-lost-arrow" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 5 7 7-7 7"/></svg></a>
        </nav>
      </div>
    </section>
    <?php
    unset($rghc_lost_shop,$rghc_lost_term);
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

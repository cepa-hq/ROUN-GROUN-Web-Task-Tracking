<?php
defined('ABSPATH') || exit;

/** All added customer-facing copy is represented in this editable field map. */
function rgps_fields() {
    return array(
        'presentation' => array('label' => 'Gallery & introduction', 'fields' => array(
            'gallery_kicker' => array('Gallery punchline', 'text', ''),
            'gallery_footer' => array('Gallery footer text', 'text', ''),
            'eyebrow' => array('Text above product title', 'text', ''),
            'subheading' => array('Product subheading', 'text', ''),
            'price_note' => array('Note beside price', 'text', ''),
            'benefits' => array('Benefit lines — one per line', 'textarea', ''),
            'technical_link' => array('Technical details shortcut label', 'text', 'See specifications, materials & what’s included'),
            'cart_label' => array('Add-to-cart button label (blank keeps WooCommerce)', 'text', ''),
            'buy_label' => array('Flatsome Buy now label (blank keeps theme)', 'text', ''),
            'checkout_note' => array('Note below purchase form', 'text', ''),
        )),
        'navigation' => array('label' => 'Section navigation', 'fields' => array(
            'nav_overview' => array('Overview link', 'text', 'Overview'),
            'nav_technical' => array('Technical link', 'text', 'Technical details'),
            'nav_contents' => array('Contents link', 'text', 'Contents & care'),
            'nav_delivery' => array('Delivery link', 'text', 'Delivery & returns'),
            'nav_reviews' => array('Reviews link', 'text', 'Reviews'),
        )),
        'interactions' => array('label' => 'Gallery, wishlist & delivery controls', 'fields' => array(
            'gallery_help' => array('Gallery help text', 'text', 'A closer look? Tap a photo to explore.'),
            'wishlist_add' => array('Wishlist add action / accessible label', 'text', 'Add to wishlist'),
            'wishlist_remove' => array('Wishlist remove action / accessible label', 'text', 'Remove from wishlist'),
            'wishlist_tooltip' => array('Wishlist hover text', 'text', 'Wishlist'),
            'quantity_label' => array('Quantity control label', 'text', 'Quantity'),
            'quantity_decrease' => array('Quantity decrease accessible label', 'text', 'Decrease quantity'),
            'quantity_increase' => array('Quantity increase accessible label', 'text', 'Increase quantity'),
            'delivery_title' => array('PIN checker heading', 'text', 'Let’s get it to your doorstep.'),
            'pincode_placeholder' => array('PIN input placeholder', 'text', 'Your 6-digit PIN code'),
            'pincode_label' => array('PIN input accessible label', 'text', 'Six-digit Indian PIN code'),
            'pincode_check' => array('PIN check button label', 'text', 'Check'),
            'pincode_hint' => array('PIN checker initial note', 'text', 'Check delivery availability and timing for your PIN code.'),
            'pincode_wait' => array('PIN checker loading text', 'text', 'Checking delivery availability…'),
            'pincode_invalid' => array('PIN validation message', 'text', 'Please enter a valid six-digit Indian PIN code.'),
            'trust_shipping' => array('Shipping icon link title', 'text', 'Shipping in India'),
            'trust_shipping_note' => array('Shipping icon link note', 'text', 'Check your PIN code'),
            'trust_returns' => array('Returns icon link title', 'text', 'Returns & eligibility'),
            'trust_returns_note' => array('Returns icon link note', 'text', 'Policy applies'),
            'trust_support' => array('Support icon link title', 'text', 'Real humans'),
            'trust_support_note' => array('Support icon link note', 'text', 'Here to help'),
        )),
        'technical' => array('label' => 'Technical information', 'fields' => array(
            'technical_kicker' => array('Technical section kicker', 'text', 'Our commitment to transparency'),
            'technical_heading' => array('Technical section heading', 'text', 'Specifications & product details'),
            'technical_intro' => array('Technical introduction', 'html', ''),
            'table_caption' => array('Table caption', 'text', 'Full product specifications'),
            'column_label' => array('Specification column heading', 'text', 'Specification'),
            'column_value' => array('Value column heading', 'text', 'Product information'),
            'technical_note' => array('Technical footnote / limitations', 'html', ''),
        )),
        'contents' => array('label' => 'Contents, usage & care', 'fields' => array(
            'contents_kicker' => array('Contents section kicker', 'text', 'Nothing important left out'),
            'contents_heading' => array('Contents section heading', 'text', 'Materials, contents & care'),
            'contents_note' => array('Contents section introduction (blank hides)', 'text', 'A little know-how goes a long way.'),
            'composition_heading' => array('Materials / ingredients heading', 'text', 'Materials & ingredients'),
            'composition_html' => array('Materials / ingredients content', 'html', ''),
            'box_heading' => array('Package contents heading', 'text', 'What’s in the box?'),
            'box_html' => array('Package contents', 'html', ''),
            'usage_heading' => array('Usage heading', 'text', 'How to use'),
            'usage_html' => array('Usage directions', 'html', ''),
            'care_heading' => array('Care heading', 'text', 'Care & important information'),
            'care_html' => array('Care, warnings and limitations', 'html', ''),
            'media_caption' => array('Contents media caption', 'text', ''),
            'media_alt' => array('Image alternate text (blank uses Media Library alt)', 'text', ''),
            'media_heading' => array('Compact media card heading', 'text', 'A closer look'),
            'media_hint' => array('Compact media card description', 'text', 'Explore the product visual at your own pace.'),
            'media_open_label' => array('Expand media label', 'text', 'Open product visual'),
            'media_close_label' => array('Collapse media label', 'text', 'Close product visual'),
        )),
        'delivery' => array('label' => 'Shipping, returns & support', 'fields' => array(
            'delivery_kicker' => array('Delivery section kicker', 'text', 'Before you check out'),
            'delivery_heading' => array('Delivery section heading', 'text', 'Delivery, returns & support'),
            'shipping_heading' => array('Shipping card heading', 'text', 'Shipping & delivery'),
            'shipping_html' => array('Shipping summary', 'html', ''),
            'shipping_label' => array('Shipping policy link label', 'text', 'Read shipping details'),
            'shipping_url' => array('Shipping URL (blank uses global setting)', 'url', ''),
            'returns_heading' => array('Returns card heading', 'text', 'Returns & eligibility'),
            'returns_html' => array('Returns summary / product-specific exceptions', 'html', ''),
            'returns_label' => array('Returns policy link label', 'text', 'Read the returns policy'),
            'returns_url' => array('Returns URL (blank uses global setting)', 'url', ''),
            'support_heading' => array('Support card heading', 'text', 'A question before buying?'),
            'support_html' => array('Support summary', 'html', ''),
            'support_label' => array('Support link label', 'text', 'Talk to Roun Groun'),
            'support_url' => array('Contact URL (blank uses global setting)', 'url', ''),
        )),
        'bulk' => array('label' => 'Bulk order banner', 'fields' => array(
            'bulk_kicker' => array('Bulk banner kicker', 'text', ''),
            'bulk_heading' => array('Bulk banner heading (blank hides banner)', 'text', ''),
            'bulk_html' => array('Bulk banner content', 'html', ''),
            'bulk_label' => array('Bulk banner button label', 'text', ''),
            'bulk_url' => array('Bulk banner destination (blank uses contact URL)', 'url', ''),
        )),
    );
}

function rgps_defaults() {
    $out = array('enabled' => false, 'include_attributes' => true, 'show_original_description' => true,
        'show_navigation' => true, 'care_doodle' => true, 'media_type' => 'none', 'media_id' => 0, 'poster_id' => 0,
        'swatch_attribute' => '', 'specs' => array(), 'swatches' => array());
    foreach (rgps_fields() as $group) {
        foreach ($group['fields'] as $key => $field) { $out[$key] = $field[2]; }
    }
    return $out;
}

function rgps_config_schema() {
    $props = array();
    foreach (rgps_defaults() as $key => $value) {
        if (is_bool($value)) { $props[$key] = array('type' => 'boolean'); }
        elseif (is_int($value)) { $props[$key] = array('type' => 'integer', 'minimum' => 0); }
        elseif (is_string($value)) { $props[$key] = array('type' => 'string'); }
    }
    foreach (array('specs' => array('label','value'), 'swatches' => array('value','color')) as $key => $columns) {
        $row = array(); foreach ($columns as $col) { $row[$col] = array('type' => 'string'); }
        $props[$key] = array('type' => 'array', 'maxItems' => 200, 'items' => array('type' => 'object', 'properties' => $row, 'additionalProperties' => false));
    }
    return array('type' => 'object', 'properties' => $props, 'additionalProperties' => false);
}

/** Whitelist inputs, reject markup/scripts/foreign media types, and cap work. */
function rgps_sanitize_config($input) {
    $input = is_array($input) ? $input : array(); $clean = rgps_defaults();
    foreach (array('enabled','include_attributes','show_original_description','show_navigation','care_doodle') as $key) {
        $clean[$key] = array_key_exists($key,$input) ? !empty($input[$key]) : rgps_defaults()[$key];
    }
    foreach (rgps_fields() as $group) {
        foreach ($group['fields'] as $key => $f) {
            $value = isset($input[$key]) && is_scalar($input[$key]) ? (string) $input[$key] : $f[2];
            $value = substr($value, 0, $f[1] === 'html' ? 50000 : 8000);
            $clean[$key] = $f[1] === 'html' ? wp_kses_post($value) : ($f[1] === 'url' ? esc_url_raw($value, array('http','https')) : sanitize_textarea_field($value));
        }
    }
    $clean['media_type'] = in_array($input['media_type'] ?? '', array('none','image','video'), true) ? $input['media_type'] : 'none';
    foreach (array('media_id','poster_id') as $key) {
        $id = absint($input[$key] ?? 0); $mime = $id ? (string) get_post_mime_type($id) : '';
        $needed = $key === 'poster_id' || $clean['media_type'] === 'image' ? 'image/' : 'video/';
        $clean[$key] = $id && get_post_type($id) === 'attachment' && strpos($mime, $needed) === 0 ? $id : 0;
    }
    $clean['swatch_attribute'] = sanitize_title(is_scalar($input['swatch_attribute'] ?? '') ? (string)($input['swatch_attribute'] ?? '') : '');
    foreach (array_slice((array)($input['specs'] ?? array()), 0, 200) as $row) {
        if (!is_array($row) || !is_scalar($row['label'] ?? '') || !is_scalar($row['value'] ?? '')) { continue; }
        $label = sanitize_text_field(substr((string)($row['label'] ?? ''),0,300));
        $value = sanitize_textarea_field(substr((string)($row['value'] ?? ''),0,4000));
        if ($label !== '' && $value !== '') { $clean['specs'][] = array('label'=>$label,'value'=>$value); }
    }
    foreach (array_slice((array)($input['swatches'] ?? array()),0,200) as $row) {
        if (!is_array($row) || !is_scalar($row['value'] ?? '') || !is_scalar($row['color'] ?? '')) { continue; }
        $value = sanitize_text_field((string)($row['value'] ?? '')); $color = sanitize_hex_color((string)($row['color'] ?? ''));
        if ($value !== '' && $color) { $clean['swatches'][] = array('value'=>$value,'color'=>$color); }
    }
    return $clean;
}

function rgps_config($product = null) {
    if (!$product) { $product = function_exists('wc_get_product') ? wc_get_product(get_queried_object_id()) : null; }
    $saved = $product ? $product->get_meta('_rgps', true) : array();
    return array_merge(rgps_defaults(), is_array($saved) ? $saved : array());
}

function rgps_active($product = null) {
    if (!$product) { $product = function_exists('wc_get_product') ? wc_get_product(get_queried_object_id()) : null; }
    return $product && $product->is_type(array('simple','variable')) && !empty(rgps_config($product)['enabled']);
}

function rgps_global() {
    return array_merge(array('wine'=>'#72383d','paper'=>'#fcfaf7','cream'=>'#efe9e1',
        'shipping_url'=>home_url('/shipping-policy/'),'returns_url'=>home_url('/refund-returns/'),'support_url'=>home_url('/contact/')),
        (array)get_option('rgps_settings', array()));
}

/** RG-86: Persist portable Studio HTML for REST, feeds and future product edits.
 * Studio-disabled products keep native descriptions. No recursive save and no
 * changes to inventory, prices, galleries, variations or purchase validation. */
function rgps_portable_description($product, $config = null) {
    $c = is_array($config) ? $config : rgps_config($product); $out = '';
    if (!empty($c['technical_heading'])) $out .= '<h2>'.esc_html($c['technical_heading']).'</h2>';
    if (!empty($c['technical_intro'])) $out .= wpautop(wp_kses_post($c['technical_intro']));
    if (!empty($c['specs'])) {
        $out .= '<table><caption>'.esc_html($c['table_caption']).'</caption><thead><tr><th scope="col">'.esc_html($c['column_label']).'</th><th scope="col">'.esc_html($c['column_value']).'</th></tr></thead><tbody>';
        foreach ($c['specs'] as $row) if (!empty($row['label']) && isset($row['value'])) $out .= '<tr><th scope="row">'.esc_html($row['label']).'</th><td>'.esc_html($row['value']).'</td></tr>';
        $out .= '</tbody></table>';
    }
    if (!empty($c['technical_note'])) $out .= wpautop(wp_kses_post($c['technical_note']));
    foreach (array('composition','box','usage','care','shipping','returns','support') as $key) {
        if (empty($c[$key.'_html'])) continue;
        if (!empty($c[$key.'_heading'])) $out .= '<h2>'.esc_html($c[$key.'_heading']).'</h2>';
        $out .= wpautop(wp_kses_post($c[$key.'_html']));
        if (in_array($key,array('shipping','returns','support'),true)) {
            $g=rgps_global(); $url=$c[$key.'_url'] ?: $g[$key.'_url'];
            if ($url && !empty($c[$key.'_label'])) $out .= '<p><a href="'.esc_url($url).'">'.esc_html($c[$key.'_label']).'</a></p>';
        }
    }
    return trim($out);
}
/** Never remove a sole category, or a custom default with a different slug. */
function rgps_named_category_ids($ids) {
    $ids=array_values(array_unique(array_map('intval',(array)$ids)));
    if (count($ids)<2) return $ids;
    $term=get_term_by('slug','uncategorized','product_cat');
    return $term && !is_wp_error($term) ? array_values(array_diff($ids,array((int)$term->term_id))) : $ids;
}
add_action('woocommerce_before_product_object_save', function ($p) {
    if (!$p->is_type(array('simple','variable'))) return;
    if (rgps_active($p)) { $html=rgps_portable_description($p); if ($html!=='' && $p->get_description('edit')!==$html) $p->set_description($html); }
    $p->set_category_ids(rgps_named_category_ids($p->get_category_ids('edit')));
},90);
// Quick edit, import and direct taxonomy assignments also use this hook.
add_action('set_object_terms', function ($id,$terms,$tt_ids,$taxonomy) {
    static $busy=false;
    if ($busy || $taxonomy!=='product_cat' || get_post_type($id)!=='product') return;
    $ids=wp_get_object_terms($id,'product_cat',array('fields'=>'ids')); if (is_wp_error($ids)) return;
    $remove=array_diff($ids,rgps_named_category_ids($ids)); if (!$remove) return;
    $busy=true; try { wp_remove_object_terms($id,array_values($remove),'product_cat'); } finally { $busy=false; }
},90,4);
/** Written item measurements drive Product schema; shipping/package weights
 * remain separate. Unknown measurements are omitted, never guessed. */
function rgps_written_measurements($c) {
    $out=array(); $map=array('item length'=>'depth','bottle length'=>'depth','folded length'=>'depth','bag length'=>'depth','whistle length'=>'depth','item width'=>'width','bottle width'=>'width','folded width'=>'width','bag width'=>'width','bottle depth'=>'height','folded depth'=>'height','bag height'=>'height','item weight'=>'weight','listed item weight'=>'weight','bag weight'=>'weight','combined band weight'=>'weight');
    foreach ((array)($c['specs'] ?? array()) as $row) {
        $label=strtolower(trim($row['label'] ?? '')); $value=str_replace(',','',$row['value'] ?? '');
        if ($label==='whistle diameter') { if (preg_match('/^\s*([0-9]+(?:\.[0-9]+)?)\s*(mm|cm)\b/i',$value,$m)) { $v=(float)$m[1]/(strtolower($m[2])==='mm'?10:1); $out['width']=$v; $out['height']=$v; } continue; }
        if (!isset($map[$label])) continue; $key=$map[$label];
        if (preg_match('/^\s*([0-9]+(?:\.[0-9]+)?)\s*(mm|cm|kg|grams?|g)\b/i',$value,$m)) {
            $unit=strtolower($m[2]); $v=(float)$m[1];
            if ($key==='weight' && in_array($unit,array('kg','g','gram','grams'),true)) $out[$key]=$unit==='kg'?$v:$v/1000;
            elseif ($key!=='weight' && in_array($unit,array('mm','cm'),true)) $out[$key]=$unit==='mm'?$v/10:$v;
        }
    }
    return $out;
}
add_filter('rank_math/json_ld', function ($data) {
    if (!function_exists('is_product') || !is_product()) return $data;
    $p=wc_get_product(get_queried_object_id()); if (!rgps_active($p)) return $data;
    $m=rgps_written_measurements(rgps_config($p));
    $apply=function (&$node) use (&$apply,$m) {
        if (!is_array($node)) return;
        if (($node['@type'] ?? '')==='Product') { foreach (array('weight','depth','width','height') as $key) { if (!isset($m[$key])) { unset($node[$key]); continue; } $node[$key]=array('@type'=>'QuantitativeValue','unitCode'=>$key==='weight'?'KGM':'CMT','value'=>(string)$m[$key]); } return; }
        foreach ($node as &$child) if (is_array($child)) $apply($child); unset($child);
    };
    $apply($data); return $data;
},99);

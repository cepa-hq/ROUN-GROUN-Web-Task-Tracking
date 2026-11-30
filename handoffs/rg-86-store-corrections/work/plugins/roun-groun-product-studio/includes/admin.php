<?php
defined('ABSPATH') || exit;

add_filter('woocommerce_product_data_tabs', function ($tabs) {
    $tabs['rgps'] = array('label'=>'Roun Groun Page Studio','target'=>'rgps_panel','class'=>array('show_if_simple','show_if_variable'),'priority'=>85);
    return $tabs;
});
add_action('woocommerce_product_data_panels', 'rgps_admin_panel');

function rgps_admin_panel() {
    global $product_object;
    $p = $product_object ?: wc_get_product(get_the_ID());
    if (!$p || !current_user_can('edit_post', $p->get_id())) { return; }
    $c = rgps_config($p);
    echo '<div id="rgps_panel" class="panel woocommerce_options_panel hidden"><div class="rgps-admin">';
    echo '<h2>Roun Groun Page Studio</h2><p>One product, all its presentation controls. Product name, short description, price, gallery, inventory and variations stay in the standard WooCommerce fields. No header or footer changes.</p>';
    wp_nonce_field('rgps_save_'.$p->get_id(), 'rgps_nonce');
    rgps_catalogue_features_editor($p);
    foreach (array('enabled'=>'Enable the Studio layout for this product','show_navigation'=>'Show section navigation','include_attributes'=>'Show native WooCommerce attributes, weight and dimensions in technical details','show_original_description'=>'Also show the generated product description in a separate Description tab') as $key=>$label) {
        echo '<label class="rgps-check"><input type="hidden" name="rgps['.esc_attr($key).']" value="0"><input type="checkbox" name="rgps['.esc_attr($key).']" value="1" '.checked(!empty($c[$key]),true,false).'> '.esc_html($label).'</label>';
    }
    echo '<p class="rgps-help">When Studio is enabled, these specification and care fields also update the standard product description used by catalogue APIs and feeds. Edit that content here: the native description is rebuilt on product save. Turning Studio off keeps the saved portable description and uses the native layout. Blank optional content hides its item.</p>';
    foreach (rgps_fields() as $group_key=>$group) {
        echo '<details class="rgps-editor-group"'.($group_key==='presentation'?' open':'').'><summary>'.esc_html($group['label']).'</summary>';
        foreach ($group['fields'] as $key=>$field) { rgps_admin_field($key,$field,$c[$key]); }
        if ($group_key==='technical') { rgps_admin_repeater('specs',$c['specs']); }
        if ($group_key==='contents') {
            echo '<p class="rgps-help">The four reading cards stay visible. Empty content hides its card. Existing images and videos now open in a compact expandable visual card.</p>';
            echo '<label class="rgps-check"><input type="hidden" name="rgps[care_doodle]" value="0"><input type="checkbox" name="rgps[care_doodle]" value="1" '.checked(!empty($c['care_doodle']),true,false).'> Show the small decorative SVG in the contents header</label>';
            echo '<div class="rgps-field"><label for="rgps_media_type">Contents & care media type</label><select id="rgps_media_type" name="rgps[media_type]">';
            foreach (array('none'=>'No media','image'=>'Image / animated GIF','video'=>'Uploaded video with playback controls') as $value=>$label) {
                echo '<option value="'.esc_attr($value).'" '.selected($c['media_type'],$value,false).'>'.esc_html($label).'</option>';
            }
            echo '</select></div>';
            foreach (array('media_id'=>'Contents image/video','poster_id'=>'Video poster image') as $key=>$label) {
                echo '<div class="rgps-field rgps-media-field"><label for="rgps_'.$key.'">'.esc_html($label).'</label><input id="rgps_'.$key.'" type="number" min="0" name="rgps['.$key.']" value="'.esc_attr($c[$key]).'" class="rgps-attachment-id"><button type="button" class="button rgps-select-media" data-target="rgps_'.$key.'">Choose from Media Library</button> <button type="button" class="button rgps-clear-media" data-target="rgps_'.$key.'">Clear</button><div class="rgps-media-preview">';
                if ($c[$key]) { echo wp_get_attachment_image($c[$key],'thumbnail'); echo '<span> Attachment #'.esc_html($c[$key]).'</span>'; }
                echo '</div></div>';
            }
            echo '<p class="rgps-help">Select a Media Library attachment, not a pasted iframe. Videos use native controls and do not autoplay. Use a poster for video. Alt text and captions are editable above.</p>';
        }
        echo '</details>';
    }
    echo '<details class="rgps-editor-group"><summary>Variation buttons & colour styling</summary><p>All real variation attributes automatically use matching option buttons, including sizes, weights, packs and future attributes. No extra mapping is needed for text buttons. Choose an attribute below only when you want colour dots alongside its option names. Unmapped options remain usable as text buttons. This creates no new variations.</p><div class="rgps-field"><label for="rgps_swatch_attribute">Attribute to decorate with colour dots</label><select id="rgps_swatch_attribute" name="rgps[swatch_attribute]"><option value="">Text buttons for all attributes</option>';
    $options = array();
    if ($p->is_type('variable')) {
        foreach ($p->get_variation_attributes() as $attribute=>$values) {
            $attribute_key=sanitize_title($attribute);
            echo '<option value="'.esc_attr($attribute_key).'" '.selected($c['swatch_attribute'],$attribute_key,false).'>'.esc_html(wc_attribute_label($attribute,$p)).'</option>';
            $options[$attribute_key] = array_values($values);
        }
    }
    echo '</select></div><p class="rgps-help">Save Attributes / Variations first, then reload this product to see new options here. Use exact option values; global taxonomy attributes use the term slug.</p><div class="rgps-attribute-options" data-options="'.esc_attr(wp_json_encode($options)).'"></div>';
    rgps_admin_repeater('swatches',$c['swatches']);
    echo '</details>';
    if (wp_parse_url(home_url(),PHP_URL_HOST)==='roungroun.com' && in_array($p->get_id(),array(938,1197),true)) {
        $starter = wp_nonce_url(admin_url('admin-post.php?action=rgps_starter&product_id='.$p->get_id()),'rgps_starter_'.$p->get_id());
        // The button submits a dedicated POST; never nest another form inside the product editor.
        echo '<div class="rgps-starter"><h3>Reviewed staging starter</h3><p>Loads the approved product copy and Studio configuration for this pilot. It updates the WooCommerce name and short description, preserves the URL, prices, stock, gallery and full original description, and records the original name/summary/config for restoration.</p><button type="button" class="button rgps-load-starter" data-url="'.esc_url($starter).'">Load reviewed starter & enable Studio</button></div>';
    }
    if ($p->get_meta('_rgps_starter_backup',true)) {
        $url=wp_nonce_url(admin_url('admin-post.php?action=rgps_restore&product_id='.$p->get_id()),'rgps_restore_'.$p->get_id());
        echo '<p><button type="button" class="button rgps-load-starter" data-url="'.esc_url($url).'">Restore name, summary & Studio settings from pre-starter backup</button></p>';
    }
    echo '</div></div>';
}

function rgps_admin_field($key,$field,$value) {
    $id='rgps_'.$key; $name='rgps['.$key.']';
    echo '<div class="rgps-field"><label for="'.esc_attr($id).'">'.esc_html($field[0]).'</label>';
    if (in_array($field[1],array('textarea','html'),true)) {
        echo '<textarea id="'.esc_attr($id).'" name="'.esc_attr($name).'" rows="'.($field[1]==='html'?'5':'3').'" class="'.($field[1]==='html'?'rgps-rich-text':'').'">'.esc_textarea($value).'</textarea>';
    } else {
        echo '<input type="'.($field[1]==='url'?'url':'text').'" id="'.esc_attr($id).'" name="'.esc_attr($name).'" value="'.esc_attr($value).'">';
    }
    echo '</div>';
}

function rgps_admin_repeater($kind,$rows) {
    $spec=$kind==='specs'; $columns=$spec?array('label'=>'Specification','value'=>'Value'):array('value'=>'Exact variation option','color'=>'Colour');
    echo '<div class="rgps-repeater" data-kind="'.esc_attr($kind).'"><h3>'.($spec?'Additional specification rows':'Swatch mappings').'</h3><div class="rgps-repeater-rows">';
    foreach (array_values((array)$rows) as $i=>$row) { rgps_admin_row($kind,$i,$row,$columns); }
    echo '</div><button type="button" class="button rgps-add-row">Add '.($spec?'specification':'colour mapping').'</button><template>';
    rgps_admin_row($kind,'__INDEX__',array(),$columns);
    echo '</template></div>';
}

function rgps_admin_row($kind,$index,$row,$columns) {
    echo '<div class="rgps-repeat-row">';
    foreach ($columns as $key=>$label) {
        $value=$row[$key]??($key==='color'?'#72383d':'');
        echo '<label>'.esc_html($label).'<input type="'.($key==='color'?'color':'text').'" name="rgps['.esc_attr($kind).']['.esc_attr($index).']['.esc_attr($key).']" value="'.esc_attr($value).'" '.($key==='value'&&$kind==='swatches'?'list="rgps-colour-values"':'').'>';
        if ($key==='color') { echo '<input type="text" class="rgps-hex" aria-label="Hex colour" value="'.esc_attr($value).'" maxlength="7" pattern="#[0-9a-fA-F]{6}">'; }
        echo '</label>';
    }
    echo '<div class="rgps-row-actions"><button type="button" class="button rgps-up" aria-label="Move row up">Up</button><button type="button" class="button rgps-down" aria-label="Move row down">Down</button><button type="button" class="button rgps-remove-row">Remove</button></div></div>';
}

add_action('woocommerce_admin_process_product_object', function ($p) {
    if (!isset($_POST['rgps']) || !is_array($_POST['rgps']) || !current_user_can('edit_post',$p->get_id()) || !isset($_POST['rgps_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['rgps_nonce'])),'rgps_save_'.$p->get_id())) { return; }
    $old=$p->get_meta('_rgps',true);
    if (is_array($old)) { $p->update_meta_data('_rgps_previous_config',$old); }
    $p->update_meta_data('_rgps',rgps_sanitize_config(wp_unslash($_POST['rgps'])));
});

add_action('admin_enqueue_scripts', function () {
    $screen=get_current_screen();
    if (!$screen || $screen->id!=='product') { return; }
    wp_enqueue_media(); wp_enqueue_editor();
    wp_enqueue_style('rgps-admin',plugins_url('assets/admin.css',RGPS_FILE),array(),RGPS_VERSION);
    wp_enqueue_script('rgps-admin',plugins_url('assets/admin.js',RGPS_FILE),array('jquery','wp-color-picker','editor','quicktags'),RGPS_VERSION,true);
});

add_action('admin_menu', function () { add_submenu_page('woocommerce','Roun Groun Studio','Roun Groun Studio','manage_options','rgps-settings','rgps_settings_page'); });
add_action('admin_init', function () {
    register_setting('rgps_settings','rgps_settings',array('type'=>'array','sanitize_callback'=>function($v){
        $out=array(); foreach(array('wine','paper','cream')as$k){$color=sanitize_hex_color(is_scalar($v[$k]??'')?(string)$v[$k]:'');if($color)$out[$k]=$color;}
        foreach(array('shipping_url','returns_url','support_url')as$k){$out[$k]=esc_url_raw(is_scalar($v[$k]??'')?(string)$v[$k]:'',array('http','https'));}return $out;
    }));
});
function rgps_settings_page() {
    if(!current_user_can('manage_options'))return;
    $g=rgps_global();echo '<div class="wrap"><h1>Roun Groun Product Studio</h1><p>Shared product-page colours and policy destinations. Header/footer, store settings, prices and checkout are not modified. Each product has its own Page Studio tab.</p><form action="options.php" method="post">';settings_fields('rgps_settings');
    echo '<table class="form-table">';foreach(array('wine'=>'Action colour','paper'=>'Page colour','cream'=>'Gallery/panel colour','shipping_url'=>'Shipping policy URL','returns_url'=>'Returns policy URL','support_url'=>'Contact page URL')as$k=>$label){echo '<tr><th><label for="rgps-global-'.$k.'">'.esc_html($label).'</label></th><td><input id="rgps-global-'.$k.'" type="'.(strpos($k,'url')!==false?'url':'color').'" name="rgps_settings['.$k.']" value="'.esc_attr($g[$k]).'" class="regular-text"></td></tr>';}
    echo '</table>';submit_button();echo '</form><h2>Safe rollout</h2><p>Start with one simple and one variable product. Keep Studio off on other products until tested. Deactivation restores theme rendering; stored data and original content remain. No data is deleted on uninstall.</p></div>';
}

add_action('admin_post_rgps_starter','rgps_starter');
add_action('admin_post_rgps_restore','rgps_restore');
function rgps_action_product($action) {
    if (($_SERVER['REQUEST_METHOD']??'')!=='POST') { wp_die('Use the product Studio button.', '',array('response'=>405)); }
    $id=absint($_GET['product_id']??0);
    if(!current_user_can('edit_post',$id)){wp_die('Product editing permission is required.', '',array('response'=>403));}
    check_admin_referer('rgps_'.$action.'_'.$id);
    $p=wc_get_product($id);if(!$p||!$p->is_type(array('simple','variable'))){wp_die('Unsupported product.');}return $p;
}
function rgps_starter() {
    $p=rgps_action_product('starter');
    if(wp_parse_url(home_url(),PHP_URL_HOST)!=='roungroun.com'){wp_die('The reviewed starter is available only on Roun Groun staging.');}
    $seeds=json_decode(file_get_contents(RGPS_DIR.'includes/starter-data.json'),true);
    $seed=$seeds[(string)$p->get_id()]??null;
    if(!$seed||($p->get_id()===938&&$p->get_sku()!=='RG-LQC-801')||($p->get_id()===1197&&stripos($p->get_name(),'stove')===false)){wp_die('This product does not match the reviewed starter.');}
    if(!$p->get_meta('_rgps_starter_backup',true)){$p->update_meta_data('_rgps_starter_backup',array('name'=>$p->get_name(),'short_description'=>$p->get_short_description(),'config'=>$p->get_meta('_rgps',true)));}
    $p->set_name($seed['name']);$p->set_short_description($seed['short_description']);$p->update_meta_data('_rgps',rgps_sanitize_config($seed['config']));$p->save();
    wp_safe_redirect(admin_url('post.php?post='.$p->get_id().'&action=edit'));exit;
}
function rgps_restore() {
    $p=rgps_action_product('restore');$backup=$p->get_meta('_rgps_starter_backup',true);
    if(!is_array($backup)){wp_die('No pre-starter backup exists.');}
    $p->set_name($backup['name']);$p->set_short_description($backup['short_description']);
    if(is_array($backup['config'])){$p->update_meta_data('_rgps',$backup['config']);}else{$p->delete_meta_data('_rgps');}
    $p->save();wp_safe_redirect(admin_url('post.php?post='.$p->get_id().'&action=edit'));exit;
}

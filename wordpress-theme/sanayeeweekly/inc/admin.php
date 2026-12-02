<?php
if (!defined('ABSPATH')) { exit; }

function sanayeeweekly_admin_menu() {
    add_menu_page('خبر خپور کړئ','خبر خپور کړئ','edit_posts','sanayeeweekly-publish','sanayeeweekly_publish_page','dashicons-media-document',5);
}
add_action('admin_menu','sanayeeweekly_admin_menu');

function sanayeeweekly_publish_page() {
    if (!current_user_can('edit_posts')) wp_die('اجازه نشته.');
    $status = isset($_GET['sw_status']) ? sanitize_key(wp_unslash($_GET['sw_status'])) : '';
    echo '<div class="wrap" dir="rtl"><h1>Sanayeeweekly — نوی خبر خپور کړئ</h1>';
    if ($status === 'ok') echo '<div class="notice notice-success"><p>خبر په بریالیتوب خوندي شو.</p></div>';
    if ($status === 'pdfcat') echo '<div class="notice notice-warning"><p>PDF یوازې د «اوونیزه» کټګورۍ لپاره منل کېږي.</p></div>';
    if ($status === 'error') echo '<div class="notice notice-error"><p>خبر خوندي نه شو؛ معلومات او فایلونه وګورئ.</p></div>';
    echo '<form method="post" enctype="multipart/form-data" action="' . esc_url(admin_url('admin-post.php')) . '" style="max-width:850px;background:#fff;padding:20px;border:1px solid #ddd">';
    echo '<input type="hidden" name="action" value="sanayeeweekly_publish">';
    wp_nonce_field('sanayeeweekly_publish','sanayeeweekly_nonce');
    echo '<p><label>د خبر سرلیک</label><input required maxlength="250" name="sw_title" type="text" class="widefat"></p>';
    echo '<p><label>د خبر متن</label><textarea name="sw_body" rows="10" class="widefat"></textarea></p>';
    echo '<p><label>کټګوري</label>'; wp_dropdown_categories(array('name'=>'sw_cat','id'=>'sw_cat','hide_empty'=>0,'show_option_none'=>'کټګوري وټاکئ','option_none_value'=>0)); echo '</p>';
    echo '<p><label>اصلي انځور</label><input type="file" name="sw_image" accept="image/jpeg,image/png,image/webp"></p>';
    echo '<p><label>د اوونیزې PDF فایل (اختیاري؛ یوازې د اوونیزې کټګورۍ لپاره)</label><input type="file" name="sw_pdf" accept="application/pdf,.pdf"></p>';
    echo '<p><label>د ویډیو لینک</label><input type="url" class="widefat" name="sw_video" placeholder="https://..."></p>';
    echo '<p><label><input type="checkbox" name="sw_featured" value="1"> مهم خبر</label>　<label><input type="checkbox" name="sw_breaking" value="1"> بېړنی خبر</label></p>';
    echo '<p><button class="button button-primary button-hero" name="sw_submit" value="publish">خبر خپور کړئ</button>　<button class="button" name="sw_submit" value="draft">مسوده خوندي کړئ</button></p></form></div>';
}

function sanayeeweekly_upload_attachment($field, $post_id, $kind) {
    if (empty($_FILES[$field]['name'])) return 0;
    if (!isset($_FILES[$field]['error']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return new WP_Error('upload','Upload error');
    if ((int) $_FILES[$field]['size'] > 10 * 1024 * 1024) return new WP_Error('size','File exceeds 10 MB');
    $tmp = $_FILES[$field]['tmp_name'];
    if (!is_uploaded_file($tmp)) return new WP_Error('upload','Invalid upload');
    if ($kind === 'pdf') {
        $handle = fopen($tmp,'rb');
        $signature = $handle ? fread($handle,5) : '';
        if ($handle) fclose($handle);
        $type = wp_check_filetype_and_ext($tmp, $_FILES[$field]['name']);
        if ($signature !== '%PDF-' || $type['ext'] !== 'pdf' || $type['type'] !== 'application/pdf') return new WP_Error('pdf','Invalid PDF');
    } else {
        $image = getimagesize($tmp);
        if (!$image || !in_array($image['mime'], array('image/jpeg','image/png','image/webp'), true)) return new WP_Error('image','Invalid image');
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    $attachment_id = media_handle_upload($field, $post_id);
    if (is_wp_error($attachment_id)) return $attachment_id;
    return (int) $attachment_id;
}

function sanayeeweekly_handle_publish() {
    if (!current_user_can('edit_posts')) wp_die('اجازه نشته.', '', array('response'=>403));
    check_admin_referer('sanayeeweekly_publish','sanayeeweekly_nonce');
    $title = isset($_POST['sw_title']) ? sanitize_text_field(wp_unslash($_POST['sw_title'])) : '';
    $body = isset($_POST['sw_body']) ? wp_kses_post(wp_unslash($_POST['sw_body'])) : '';
    $cat = isset($_POST['sw_cat']) ? absint($_POST['sw_cat']) : 0;
    if ($title === '' || !$cat || !term_exists($cat,'category')) {
        wp_safe_redirect(add_query_arg(array('page'=>'sanayeeweekly-publish','sw_status'=>'error'),admin_url('admin.php'))); exit;
    }
    $action = isset($_POST['sw_submit']) ? sanitize_key(wp_unslash($_POST['sw_submit'])) : 'draft';
    $status = ($action === 'publish' && current_user_can('publish_posts')) ? 'publish' : (($action === 'publish') ? 'pending' : 'draft');
    $meta = array();
    if (!empty($_POST['sw_featured'])) $meta['_sanayeeweekly_featured'] = '1';
    if (!empty($_POST['sw_breaking'])) $meta['_sanayeeweekly_breaking'] = '1';
    if (!empty($_POST['sw_video'])) $meta['_sanayeeweekly_video'] = esc_url_raw(wp_unslash($_POST['sw_video']));
    $post_id = wp_insert_post(array('post_type'=>'post','post_status'=>$status,'post_title'=>$title,'post_content'=>$body,'post_author'=>get_current_user_id(),'post_category'=>array($cat),'meta_input'=>$meta), true);
    if (is_wp_error($post_id) || !$post_id) {
        wp_safe_redirect(add_query_arg(array('page'=>'sanayeeweekly-publish','sw_status'=>'error'),admin_url('admin.php'))); exit;
    }
    $image_id = sanayeeweekly_upload_attachment('sw_image',$post_id,'image');
    if (!is_wp_error($image_id) && $image_id) set_post_thumbnail($post_id,$image_id);
    $pdf_result = 0;
    if (!empty($_FILES['sw_pdf']['name'])) {
        if (has_category('weekly',$post_id)) {
            $pdf_result = sanayeeweekly_upload_attachment('sw_pdf',$post_id,'pdf');
            if (!is_wp_error($pdf_result) && $pdf_result) update_post_meta($post_id,'_sanayeeweekly_weekly_pdf_id',$pdf_result);
        } else {
            wp_safe_redirect(add_query_arg(array('page'=>'sanayeeweekly-publish','sw_status'=>'pdfcat'),admin_url('admin.php'))); exit;
        }
    }
    wp_safe_redirect(add_query_arg(array('page'=>'sanayeeweekly-publish','sw_status'=>'ok'),admin_url('admin.php'))); exit;
}
add_action('admin_post_sanayeeweekly_publish','sanayeeweekly_handle_publish');

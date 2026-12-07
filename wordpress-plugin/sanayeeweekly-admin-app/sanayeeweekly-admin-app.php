<?php
/**
 * Plugin Name: سنایي اونیز
 * Description: د سنایي اونیز د WordPress لپاره ځانګړی مدیریتي مرکز؛ خبرونه، انځورونه، ویډیو، غږ، PDF او نور فایلونه اداره کوي.
 * Version: 2.2.0
 * Author: سنایي اونیز
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */
if (!defined('ABSPATH')) { exit; }

require_once __DIR__ . '/admin-v2.php';
require_once __DIR__ . '/native-api.php';

function swadminapp_menu() {
    add_menu_page('سنایي اونیز', 'سنایي اونیز', 'edit_posts', 'sanayeeweekly-admin-app', 'swadminapp_page', 'dashicons-smartphone', 3);
}
// The v2 app page is registered by admin-v2.php. Do not register the legacy dashboard again.
add_action('admin_post_swadminapp_publish', 'swadminapp_handle_publish');
add_action('admin_post_swadminapp_upload', 'swadminapp_handle_media_upload');

function swadminapp_url($tab = 'dashboard', $args = array()) {
    return add_query_arg(array_merge(array('page'=>'sanayeeweekly-admin-app','tab'=>$tab), $args), admin_url('admin.php'));
}
function swadminapp_can($tab) {
    $caps = array('dashboard'=>'edit_posts','publish'=>'edit_posts','posts'=>'edit_posts','media'=>'upload_files','pages'=>'edit_pages','categories'=>'manage_categories','menus'=>'edit_theme_options','users'=>'list_users');
    return current_user_can(isset($caps[$tab]) ? $caps[$tab] : 'edit_posts');
}
function swadminapp_page() {
    if (!current_user_can('edit_posts')) wp_die('دې برخې ته د ننوتلو اجازه نه لرئ.', 'اجازه نشته', array('response'=>403));
    $tab = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'dashboard';
    if (!swadminapp_can($tab)) $tab = 'dashboard';
    $user = wp_get_current_user();
    $notice = isset($_GET['sw_notice']) ? sanitize_key(wp_unslash($_GET['sw_notice'])) : '';
    $tabs = array(
        'dashboard'=>array('کورپاڼه','dashicons-dashboard'),
        'publish'=>array('نوی خبر / اپلوډ','dashicons-edit'),
        'posts'=>array('ټول خبرونه','dashicons-media-document'),
        'media'=>array('رسنۍ او فایلونه','dashicons-format-gallery'),
        'pages'=>array('پاڼې','dashicons-admin-page'),
        'categories'=>array('کټګورۍ','dashicons-category'),
        'menus'=>array('مېنو','dashicons-menu'),
        'users'=>array('کارنان','dashicons-admin-users')
    );
    $titles = array('dashboard'=>'د مدیر کورپاڼه','publish'=>'نوی خبر او فایلونه پورته کول','posts'=>'د خبرونو مدیریت','media'=>'د رسنیو او فایلونو کتابتون','pages'=>'د پاڼو مدیریت','categories'=>'د کټګوریو مدیریت','menus'=>'د وېب‌پاڼې مېنو','users'=>'د کارنانو مدیریت');
    echo '<div class="wrap swadminapp" dir="rtl"><style>' . swadminapp_css() . '</style>';
    echo '<header class="swadminapp-head"><div><span>SANAYEEWEEKLY · ADMIN</span><h1>د سنایي اونیز مدیریتي مرکز</h1><p>خبرونه، رسنۍ، اوونیز PDF او د وېب‌پاڼې نورې برخې له یوه ځایه اداره کړئ.</p></div><div class="swadminapp-profile"><b>' . esc_html($user->display_name ?: $user->user_login) . '</b><small>' . esc_html(implode('، ', $user->roles)) . '</small><a href="' . esc_url(wp_logout_url(wp_login_url())) . '">وتل</a></div></header>';
    if ($notice) {
        $messages = array('published'=>'خبر په بریالیتوب خپور شو.','draft'=>'مسوده خوندي شوه.','pending'=>'خبر د مدیر تایید ته ولېږل شو.','uploaded'=>'فایلونه رسنیو ته پورته شول.','failed'=>'عملیات بشپړ نه شول؛ معلومات او د فایل اندازه وګورئ.','upload_warning'=>'خبر خوندي شو، خو ځینې فایلونه پورته نه شول.');
        $class = in_array($notice,array('published','draft','pending','uploaded'),true) ? 'ok' : 'warn';
        echo '<div class="swadminapp-notice ' . esc_attr($class) . '">' . esc_html(isset($messages[$notice]) ? $messages[$notice] : 'عملیات بشپړ شول.') . '</div>';
        if ($notice === 'upload_warning') {
            $errors = get_transient('swadminapp_upload_errors_' . get_current_user_id());
            if (is_array($errors) && $errors) {
                echo '<div class="swadminapp-notice warn"><b>د فایلونو د ستونزو تفصیل:</b><ul>';
                foreach ($errors as $error) echo '<li>' . esc_html($error) . '</li>';
                echo '</ul></div>';
                delete_transient('swadminapp_upload_errors_' . get_current_user_id());
            }
        }
    }
    echo '<nav class="swadminapp-tabs">';
    foreach ($tabs as $key=>$item) {
        if (!swadminapp_can($key)) continue;
        echo '<a class="' . ($tab===$key?'active':'') . '" href="' . esc_url(swadminapp_url($key)) . '"><span class="dashicons ' . esc_attr($item[1]) . '"></span>' . esc_html($item[0]) . '</a>';
    }
    echo '</nav><main><div class="swadminapp-title"><h2>' . esc_html($titles[$tab]) . '</h2><span>' . esc_html(wp_date('j F Y')) . '</span></div>';
    switch ($tab) {
        case 'publish': swadminapp_publish_form(); break;
        case 'posts': swadminapp_posts(); break;
        case 'media': swadminapp_media(); break;
        case 'pages': swadminapp_pages(); break;
        case 'categories': swadminapp_categories(); break;
        case 'menus': swadminapp_menus(); break;
        case 'users': swadminapp_users(); break;
        default: swadminapp_dashboard();
    }
    echo '</main><footer>د ننوتلو او ټولو صلاحیتونو کنټرول د WordPress له خوا کېږي؛ اپ پټنوم نه ساتي.</footer></div>';
}
function swadminapp_dashboard() {
    $published = wp_count_posts('post'); $attachments = wp_count_posts('attachment');
    $draft = isset($published->draft) ? (int)$published->draft : 0;
    $live = isset($published->publish) ? (int)$published->publish : 0;
    $media = isset($attachments->inherit) ? (int)$attachments->inherit : 0;
    echo '<section class="swadminapp-stats"><div><b>' . esc_html(number_format_i18n($live)) . '</b><small>خپرې شوې مقالې</small></div><div><b>' . esc_html(number_format_i18n($draft)) . '</b><small>مسودې</small></div><div><b>' . esc_html(number_format_i18n($media)) . '</b><small>رسنۍ او فایلونه</small></div></section>';
    echo '<section class="swadminapp-card"><h3>چټک لاسرسی</h3><div class="swadminapp-quick"><a href="' . esc_url(swadminapp_url('publish')) . '">＋ نوی خبر خپور کړئ</a><a href="' . esc_url(swadminapp_url('media')) . '">⬆ څو فایلونه پورته کړئ</a><a href="' . esc_url(admin_url('upload.php')) . '">رسنیز کتابتون</a><a href="' . esc_url(admin_url('edit.php')) . '">د خبرونو لېست</a><a href="' . esc_url(admin_url('edit.php?post_type=page')) . '">پاڼې</a><a href="' . esc_url(admin_url('edit-tags.php?taxonomy=category')) . '">کټګورۍ</a></div></section>';
    echo '<section class="swadminapp-card"><h3>وروستي خبرونه</h3>'; swadminapp_posts_table(8); echo '</section>';
}
function swadminapp_publish_form() {
    echo '<form class="swadminapp-card swadminapp-form" method="post" enctype="multipart/form-data" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="swadminapp_publish">';
    wp_nonce_field('swadminapp_publish','swadminapp_nonce');
    echo '<div class="swadminapp-grid"><label class="full">د خبر سرلیک<input name="sw_title" type="text" maxlength="250" required placeholder="د خبر سرلیک ولیکئ"></label><label>کټګوري<select name="sw_category" required><option value="">کټګوري وټاکئ</option>';
    foreach (get_categories(array('hide_empty'=>false)) as $cat) echo '<option value="' . esc_attr($cat->term_id) . '">' . esc_html($cat->name) . '</option>';
    echo '</select></label><label>د خپرولو حالت<select name="sw_status"><option value="publish">همدا اوس خپور کړه</option><option value="draft">مسوده وساته</option><option value="pending">د مدیر تایید ته ولېږه</option></select></label><label class="full">د خبر متن<textarea name="sw_content" rows="9" placeholder="د خبر بشپړ متن ولیکئ..."></textarea></label><label class="full">د ویډیو لینک (اختیاري)<input type="url" name="sw_video_url" placeholder="https://..."></label>';
    echo '<div class="swadminapp-upload full"><b>د خبر اصلي انځور</b><input type="file" name="sw_cover" accept="image/*"><small>دا انځور به د خبر اصلي انځور وي.</small></div>';
    echo '<div class="swadminapp-upload full"><b>نور فایلونه (څو فایلونه یوځای ټاکلای شئ)</b><input type="file" name="sw_media[]" multiple accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip"><small>انځور، ویډیو، غږ، PDF، Word، Excel، PowerPoint، TXT، CSV او ZIP. د هر فایل د سرور حد: ' . esc_html(size_format(wp_max_upload_size())) . '.</small></div><div class="full"><label><input type="checkbox" name="sw_featured" value="1"> مهم خبر</label>　<label><input type="checkbox" name="sw_breaking" value="1"> بېړنی خبر</label></div></div><p><button class="button button-primary button-hero" type="submit">خبر او فایلونه ثبت کړه</button></p></form>';
}
function swadminapp_posts() {
    echo '<section class="swadminapp-card"><div class="swadminapp-cardhead"><h3>وروستي خبرونه او مسودې</h3><a class="button button-primary" href="' . esc_url(swadminapp_url('publish')) . '">＋ نوی خبر</a></div>'; swadminapp_posts_table(40); echo '</section>';
}
function swadminapp_posts_table($limit) {
    $args = array('post_type'=>'post','post_status'=>array('publish','draft','pending','future','private'),'posts_per_page'=>absint($limit),'orderby'=>'date','order'=>'DESC');
    if (!current_user_can('edit_others_posts')) $args['author'] = get_current_user_id();
    $posts = get_posts($args);
    if (!$posts) { echo '<div class="swadminapp-empty">تر اوسه خبر نشته.</div>'; return; }
    echo '<div class="swadminapp-table"><table class="widefat striped"><thead><tr><th>سرلیک</th><th>کټګوري</th><th>حالت</th><th>نېټه</th><th>کړنه</th></tr></thead><tbody>';
    foreach ($posts as $post) {
        $cats = get_the_category($post->ID); $names = $cats ? implode('، ',wp_list_pluck($cats,'name')) : '—';
        $state = get_post_status_object($post->post_status); $edit = current_user_can('edit_post',$post->ID) ? get_edit_post_link($post->ID,'') : '';
        echo '<tr><td><b>' . esc_html(get_the_title($post)) . '</b></td><td>' . esc_html($names) . '</td><td>' . esc_html($state ? $state->label : $post->post_status) . '</td><td>' . esc_html(get_the_date('', $post)) . '</td><td>';
        if ($edit) echo '<a class="button button-small" href="' . esc_url($edit) . '">سمون</a> ';
        if ($post->post_status==='publish') echo '<a class="button button-small" href="' . esc_url(get_permalink($post)) . '" target="_blank" rel="noopener">کتل</a>';
        echo '</td></tr>';
    }
    echo '</tbody></table></div>';
}
function swadminapp_media() {
    if (current_user_can('upload_files')) {
        echo '<form class="swadminapp-card swadminapp-form" method="post" enctype="multipart/form-data" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="swadminapp_upload">';
        wp_nonce_field('swadminapp_upload','swadminapp_nonce');
        echo '<h3>یو یا څو فایلونه رسنیو ته پورته کړئ</h3><div class="swadminapp-upload"><input required type="file" name="sw_media[]" multiple accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip"><small>څو فایلونه په یوه وار ټاکلای شئ. د هر فایل د سرور حد: ' . esc_html(size_format(wp_max_upload_size())) . '.</small></div><p><button class="button button-primary button-hero">فایلونه پورته کړه</button> <a class="button" href="' . esc_url(admin_url('upload.php')) . '">بشپړ رسنیز کتابتون</a></p></form>';
    }
    echo '<section class="swadminapp-card"><h3>وروستي پورته شوي فایلونه</h3>';
    $items = get_posts(array('post_type'=>'attachment','post_status'=>'inherit','posts_per_page'=>20,'orderby'=>'date','order'=>'DESC'));
    if (!$items) echo '<div class="swadminapp-empty">تر اوسه فایل نشته.</div>';
    else { echo '<div class="swadminapp-files">'; foreach ($items as $item) { $url=wp_get_attachment_url($item->ID); echo '<article><b>' . esc_html(get_the_title($item)) . '</b><small>' . esc_html(get_post_mime_type($item->ID)) . '</small><a href="' . esc_url($url) . '" target="_blank" rel="noopener">پرانیستل / ښکته کول</a></article>'; } echo '</div>'; }
    echo '</section>';
}
function swadminapp_pages() {
    echo '<section class="swadminapp-card"><div class="swadminapp-cardhead"><h3>د وېب‌پاڼې مخونه</h3><a class="button button-primary" href="' . esc_url(admin_url('post-new.php?post_type=page')) . '">＋ نوې پاڼه</a></div>';
    $pages=get_pages(array('number'=>40,'sort_column'=>'post_date','sort_order'=>'DESC'));
    if (!$pages) echo '<div class="swadminapp-empty">پاڼه نشته.</div>';
    else { echo '<div class="swadminapp-table"><table class="widefat striped"><thead><tr><th>نوم</th><th>حالت</th><th>کړنه</th></tr></thead><tbody>'; foreach($pages as $page){$state=get_post_status_object($page->post_status);$edit=current_user_can('edit_post',$page->ID)?get_edit_post_link($page->ID,''):'';echo '<tr><td>' . esc_html($page->post_title) . '</td><td>' . esc_html($state?$state->label:$page->post_status) . '</td><td>' . ($edit?'<a class="button button-small" href="'.esc_url($edit).'">سمون</a>':'—') . '</td></tr>';} echo '</tbody></table></div>'; }
    echo '</section>';
}
function swadminapp_categories() {
    echo '<section class="swadminapp-card"><div class="swadminapp-cardhead"><h3>کټګورۍ</h3><a class="button button-primary" href="' . esc_url(admin_url('edit-tags.php?taxonomy=category')) . '">کټګوري اضافه / سمون</a></div><div class="swadminapp-chips">';
    foreach(get_categories(array('hide_empty'=>false)) as $cat) echo '<span>' . esc_html($cat->name) . ' <small>' . esc_html(number_format_i18n($cat->count)) . '</small></span>';
    echo '</div></section>';
}
function swadminapp_menus() {
    echo '<section class="swadminapp-card"><h3>د وېب‌پاڼې مېنو</h3><p>د خبرونو، افغانستان، سیمې، نړۍ او نورو برخو ترتیب بدل کړئ.</p><a class="button button-primary" href="' . esc_url(admin_url('nav-menus.php')) . '">د مېنو تنظیمات پرانیزئ</a></section>';
}
function swadminapp_users() {
    echo '<section class="swadminapp-card"><div class="swadminapp-cardhead"><h3>کارنان</h3><a class="button button-primary" href="' . esc_url(admin_url('user-new.php')) . '">نوی کارن</a></div>';
    foreach(get_users(array('number'=>40,'orderby'=>'registered','order'=>'DESC')) as $user) { if (!current_user_can('edit_user',$user->ID)) continue; echo '<p>' . esc_html($user->display_name) . ' — ' . esc_html($user->user_login) . ' — ' . esc_html(implode('، ',$user->roles)) . '</p>'; }
    echo '</section>';
}
function swadminapp_upload_one($file, $post_id) {
    if (empty($file['name']) || !isset($file['error']) || $file['error']===UPLOAD_ERR_NO_FILE) return 0;
    if ($file['error']!==UPLOAD_ERR_OK) return new WP_Error('upload_error','د فایل د پورته کولو تېروتنه.');
    if ((int)$file['size'] > wp_max_upload_size()) return new WP_Error('upload_size','فایل د سرور له ټاکلې اندازې لوی دی.');
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    $_FILES['swadminapp_one_file'] = $file;
    $id = media_handle_upload('swadminapp_one_file', $post_id);
    unset($_FILES['swadminapp_one_file']);
    return $id;
}
function swadminapp_upload_many($field, $post_id) {
    $ids=array(); $errors=array();
    if (empty($_FILES[$field]) || !is_array($_FILES[$field]['name'])) return array('ids'=>$ids,'errors'=>$errors);
    $group=$_FILES[$field];
    foreach($group['name'] as $i=>$name) {
        if ($name==='') continue;
        $file=array('name'=>$group['name'][$i],'type'=>$group['type'][$i],'tmp_name'=>$group['tmp_name'][$i],'error'=>$group['error'][$i],'size'=>$group['size'][$i]);
        $id=swadminapp_upload_one($file,$post_id);
        if (is_wp_error($id)) $errors[]=sanitize_text_field($name) . ': ' . $id->get_error_message();
        elseif ($id) $ids[]=(int)$id;
    }
    return array('ids'=>$ids,'errors'=>$errors);
}
function swadminapp_handle_publish() {
    if (!current_user_can('edit_posts')) wp_die('اجازه نشته.','',array('response'=>403));
    check_admin_referer('swadminapp_publish','swadminapp_nonce');
    $title=isset($_POST['sw_title'])?sanitize_text_field(wp_unslash($_POST['sw_title'])):'';
    $content=isset($_POST['sw_content'])?wp_kses_post(wp_unslash($_POST['sw_content'])):'';
    $category=isset($_POST['sw_category'])?absint($_POST['sw_category']):0;
    if ($title==='' || !$category || !term_exists($category,'category')) { wp_safe_redirect(swadminapp_url('publish',array('sw_notice'=>'failed'))); exit; }
    $status=isset($_POST['sw_status'])?sanitize_key(wp_unslash($_POST['sw_status'])):'draft';
    if (!in_array($status,array('publish','draft','pending'),true)) $status='draft';
    if ($status==='publish' && !current_user_can('publish_posts')) $status='pending';
    $meta=array();
    if (!empty($_POST['sw_featured'])) $meta['_sanayeeweekly_featured']='1';
    if (!empty($_POST['sw_breaking'])) $meta['_sanayeeweekly_breaking']='1';
    if (!empty($_POST['sw_video_url'])) $meta['_sanayeeweekly_video']=esc_url_raw(wp_unslash($_POST['sw_video_url']));
    $post_id=wp_insert_post(array('post_type'=>'post','post_status'=>$status,'post_title'=>$title,'post_content'=>$content,'post_author'=>get_current_user_id(),'post_category'=>array($category),'meta_input'=>$meta),true);
    if (is_wp_error($post_id) || !$post_id) { wp_safe_redirect(swadminapp_url('publish',array('sw_notice'=>'failed'))); exit; }
    $errors=array(); $cover=0;
    if (current_user_can('upload_files')) {
        if (!empty($_FILES['sw_cover']['name'])) { $cover=swadminapp_upload_one($_FILES['sw_cover'],$post_id); if (is_wp_error($cover)) { $errors[]=$cover->get_error_message(); $cover=0; } }
        $result=swadminapp_upload_many('sw_media',$post_id); $ids=$result['ids']; $errors=array_merge($errors,$result['errors']);
        if (!$cover) foreach($ids as $id) if (strpos((string)get_post_mime_type($id),'image/')===0) { $cover=$id; break; }
        if ($cover) set_post_thumbnail($post_id,$cover);
        if ($ids) update_post_meta($post_id,'_sanayeeweekly_app_media_ids',$ids);
        $append=''; $weekly_pdf=0;
        foreach($ids as $id) {
            $url=wp_get_attachment_url($id); $mime=(string)get_post_mime_type($id); if (!$url) continue;
            if ($mime==='application/pdf' && !$weekly_pdf && has_category('weekly',$post_id)) $weekly_pdf=$id;
            if (strpos($mime,'image/')===0) { if ($id!==$cover) $append.=wp_get_attachment_image($id,'large',false,array('class'=>'swadminapp-post-image')); }
            elseif (strpos($mime,'video/')===0) { $append.=wp_video_shortcode(array('src'=>$url,'width'=>960)); if (get_post_meta($post_id,'_sanayeeweekly_video',true)==='') update_post_meta($post_id,'_sanayeeweekly_video',esc_url_raw($url)); }
            elseif (strpos($mime,'audio/')===0) $append.=wp_audio_shortcode(array('src'=>$url));
            else $append.='<p><a href="'.esc_url($url).'" target="_blank" rel="noopener">'.esc_html(get_the_title($id)).' — فایل پرانیزئ / ښکته کړئ</a></p>';
        }
        if ($weekly_pdf) update_post_meta($post_id,'_sanayeeweekly_weekly_pdf_id',$weekly_pdf);
        if ($append!=='') wp_update_post(array('ID'=>$post_id,'post_content'=>$content."\n\n".$append));
    } else $errors[]='دا حساب د فایلونو د پورته کولو اجازه نه لري.';
    if ($errors) { set_transient('swadminapp_upload_errors_'.get_current_user_id(),$errors,120); $notice='upload_warning'; }
    else $notice=$status==='publish'?'published':($status==='draft'?'draft':'pending');
    wp_safe_redirect(swadminapp_url('posts',array('sw_notice'=>$notice,'post_id'=>$post_id))); exit;
}
function swadminapp_handle_media_upload() {
    if (!current_user_can('upload_files')) wp_die('د فایلونو د پورته کولو اجازه نه لرئ.','',array('response'=>403));
    check_admin_referer('swadminapp_upload','swadminapp_nonce');
    $result=swadminapp_upload_many('sw_media',0);
    if ($result['errors']) set_transient('swadminapp_upload_errors_'.get_current_user_id(),$result['errors'],120);
    $notice=$result['ids']?($result['errors']?'upload_warning':'uploaded'):'failed';
    wp_safe_redirect(swadminapp_url('media',array('sw_notice'=>$notice))); exit;
}
function swadminapp_css() {
    return '#adminmenumain,#adminmenuwrap,#adminmenuback,#wpadminbar{display:none!important}#wpcontent,#wpfooter{margin:0!important;padding:0!important}#wpbody-content{padding-bottom:24px!important}.swadminapp{max-width:1400px;margin:18px 16px 0 0;color:#17394b;font-family:Tahoma,"Noto Sans Arabic",sans-serif}.swadminapp-head{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:22px 24px;border-radius:16px;background:linear-gradient(110deg,#083a59,#087fa7);color:#fff}.swadminapp-head h1{color:#fff;font-size:23px;margin:5px 0}.swadminapp-head p{color:#d9eef3;margin:0;font-size:12px}.swadminapp-head span{font:800 10px Arial;letter-spacing:2px;color:#a7e0e9}.swadminapp-profile{display:flex;align-items:center;gap:10px}.swadminapp-profile small{display:block;color:#cde6ed}.swadminapp-profile a{color:#fff;border:1px solid #ffffff70;border-radius:8px;padding:6px 10px;text-decoration:none}.swadminapp-tabs{display:flex;gap:7px;flex-wrap:wrap;margin:13px 0;padding:8px;background:#fff;border:1px solid #dce8ed;border-radius:13px}.swadminapp-tabs a{display:flex;align-items:center;gap:6px;padding:10px 13px;border-radius:9px;color:#36576a;text-decoration:none;font-weight:600}.swadminapp-tabs a.active{background:#087fa7;color:#fff}.swadminapp-title{display:flex;align-items:center;justify-content:space-between;margin:15px 3px}.swadminapp-title h2{font-size:19px}.swadminapp-card{background:#fff;border:1px solid #dce8ed;border-radius:14px;padding:18px;margin:14px 0}.swadminapp-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}.swadminapp-stats>div{background:#fff;border:1px solid #dce8ed;border-radius:13px;padding:16px}.swadminapp-stats b{display:block;font-size:25px;color:#087fa7}.swadminapp-stats small{color:#657b88}.swadminapp-quick{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}.swadminapp-quick a{display:block;padding:16px;border:1px solid #dce8ed;border-radius:11px;text-decoration:none;color:#125b79;font-weight:700}.swadminapp-grid{display:grid;grid-template-columns:1fr 1fr;gap:13px}.swadminapp-grid label{display:block;font-weight:600}.swadminapp-grid .full{grid-column:1/-1}.swadminapp-grid input:not([type=checkbox]),.swadminapp-grid textarea,.swadminapp-grid select{display:block;width:100%;margin-top:6px;min-height:40px;border:1px solid #cbdbe2;border-radius:8px;padding:9px}.swadminapp-grid textarea{min-height:180px}.swadminapp-upload{padding:14px;border:1px dashed #9ab9c7;border-radius:10px;background:#f7fbfc}.swadminapp-upload input{display:block;width:100%;margin-top:8px}.swadminapp-upload small{display:block;color:#718897;margin-top:7px}.swadminapp-table{overflow:auto}.swadminapp-table table{min-width:680px}.swadminapp-files{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}.swadminapp-files article{padding:12px;border:1px solid #dce8ed;border-radius:10px}.swadminapp-files small,.swadminapp-files a{display:block;margin-top:7px}.swadminapp-chips{display:flex;flex-wrap:wrap;gap:8px}.swadminapp-chips span{padding:8px 12px;border-radius:9px;background:#eef6f8}.swadminapp-notice{padding:12px 15px;border-radius:9px;margin:12px 0}.swadminapp-notice.ok{background:#e7f6ed;color:#17643a}.swadminapp-notice.warn{background:#fff4dc;color:#7a5412}.swadminapp-empty{text-align:center;padding:25px;color:#718897}.swadminapp footer{margin:16px 2px;color:#718897;font-size:11px}@media(max-width:760px){.swadminapp{margin:10px 5px 0}.swadminapp-head{padding:16px;align-items:flex-start;flex-direction:column}.swadminapp-tabs{flex-wrap:nowrap;overflow-x:auto}.swadminapp-tabs a{white-space:nowrap}.swadminapp-stats{grid-template-columns:1fr 1fr}.swadminapp-quick{grid-template-columns:1fr 1fr}.swadminapp-grid{grid-template-columns:1fr}.swadminapp-grid .full{grid-column:auto}.swadminapp-files{grid-template-columns:1fr}}';
}

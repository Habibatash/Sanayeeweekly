<?php
if (!defined('ABSPATH')) { exit; }

/* Native app REST API. Uses WordPress Application Passwords over HTTPS. */

/**
 * Some shared hosts remove the Authorization header before PHP sees it.
 * The app therefore sends the same Basic credentials in a dedicated HTTPS header.
 * Authentication still runs through WordPress' Application Password verifier;
 * this does not store or log credentials.
 */
function sw_native_auth_from_app_header($user_id) {
    if ($user_id) return $user_id;
    if (!function_exists('is_ssl') || !is_ssl()) return $user_id;
    $request_uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
    if (strpos($request_uri, '/wp-json/sanayeeweekly-native/v1/') === false) return $user_id;
    if (empty($_SERVER['HTTP_X_SANAYEEWEEKLY_AUTHORIZATION'])) return $user_id;

    $header = trim((string) $_SERVER['HTTP_X_SANAYEEWEEKLY_AUTHORIZATION']);
    if (!preg_match('/^Basic\\s+(.+)$/i', $header, $matches)) return $user_id;

    $decoded = base64_decode($matches[1], true);
    if ($decoded === false || strpos($decoded, ':') === false) return $user_id;

    list($username, $password) = explode(':', $decoded, 2);
    if ($username === '' || $password === '' || !function_exists('wp_authenticate_application_password')) return $user_id;

    // The custom header is accepted only for this HTTPS REST API authentication flow.
    $force_api = '__return_true';
    add_filter('application_password_is_api_request', $force_api, PHP_INT_MAX);
    $authenticated = wp_authenticate_application_password(null, $username, $password);
    remove_filter('application_password_is_api_request', $force_api, PHP_INT_MAX);

    if ($authenticated instanceof WP_User) return (int) $authenticated->ID;
    return $user_id;
}
add_filter('determine_current_user', 'sw_native_auth_from_app_header', 99);

/** Admins can manage the native app even if a role editor removed edit_posts accidentally. */
function sw_native_permission() {
    if (current_user_can('edit_posts') || current_user_can('manage_options')) return true;
    if (!is_user_logged_in()) {
        return new WP_Error('sw_native_not_authenticated', 'WordPress کارن ونه پېژندل شو. د Application Password او د کوربه‌ځای د API اړیکه وڅېړئ.', array('status'=>401));
    }
    $user = wp_get_current_user();
    return new WP_Error('sw_native_no_capability', 'حساب پېژندل شوی، خو د خبرونو د مدیریت صلاحیت نه لري. د WordPress د کارن رول باید Administrator یا د خبرونو د سمون اجازه ولري.', array('status'=>403));
}

function sw_native_post($p) {
    $p = get_post($p);
    if (!$p) return null;
    $cats = array();
    foreach (wp_get_post_categories($p->ID) as $term_id) {
        $term = get_term($term_id, 'category');
        if ($term && !is_wp_error($term)) $cats[] = array('id'=>(int)$term->term_id,'name'=>$term->name);
    }
    $image_id = get_post_thumbnail_id($p->ID);
    return array(
        'id'=>(int)$p->ID, 'title'=>get_the_title($p->ID), 'content'=>(string)$p->post_content,
        'excerpt'=>get_the_excerpt($p->ID), 'status'=>$p->post_status,
        'date'=>get_the_date('j F Y',$p), 'link'=>get_permalink($p->ID),
        'featured_media'=>(int)$image_id,
        'featured_image'=>$image_id ? wp_get_attachment_image_url($image_id,'large') : '',
        'categories'=>$cats,
        'author_name'=>(string)get_post_meta($p->ID,'_sanayeeweekly_author_name',true),
        'important'=>(bool)get_post_meta($p->ID,'_sanayeeweekly_featured',true),
        'breaking'=>(bool)get_post_meta($p->ID,'_sanayeeweekly_breaking',true),
        'video_url'=>(string)get_post_meta($p->ID,'_sanayeeweekly_video',true)
    );
}
function sw_native_media($attachment) {
    $id = is_object($attachment) ? (int)$attachment->ID : (int)$attachment;
    $mime = (string)get_post_mime_type($id);
    $type = strpos($mime,'image/')===0 ? 'image' : (strpos($mime,'video/')===0 ? 'video' : (strpos($mime,'audio/')===0 ? 'audio' : ($mime==='application/pdf' ? 'pdf' : 'file')));
    $file = get_attached_file($id);
    return array(
        'id'=>$id, 'title'=>get_the_title($id), 'mime'=>$mime, 'type'=>$type,
        'url'=>wp_get_attachment_url($id), 'thumbnail'=>wp_get_attachment_image_url($id,'medium'),
        'date'=>get_the_date('j F Y',$id), 'size'=>($file && file_exists($file)) ? (int)filesize($file) : 0
    );
}
function sw_native_save_post(WP_REST_Request $r) {
    $id = absint($r['id'] ?? 0);
    $existing = $id ? get_post($id) : null;
    if ($id && (!$existing || !current_user_can('edit_post',$id))) return new WP_Error('forbidden','د خبر د سمون اجازه نشته.',array('status'=>403));
    $title = sanitize_text_field((string)$r->get_param('title'));
    if ($title === '') return new WP_Error('missing_title','د خبر سرلیک اړین دی.',array('status'=>400));
    $status = sanitize_key((string)($r->get_param('status') ?: 'draft'));
    if (!in_array($status,array('publish','draft','pending'),true)) $status = 'draft';
    if ($status==='publish' && !current_user_can('publish_posts')) $status='pending';
    $data = array('post_type'=>'post','post_title'=>$title,'post_content'=>wp_kses_post((string)$r->get_param('content')),'post_status'=>$status,'post_author'=>$existing?$existing->post_author:get_current_user_id());
    if ($id) $data['ID']=$id;
    $cat=absint($r->get_param('category'));
    if ($cat && term_exists($cat,'category')) $data['post_category']=array($cat);
    $saved = $id ? wp_update_post($data,true) : wp_insert_post($data,true);
    if (is_wp_error($saved)) return $saved;
    if (!$saved) return new WP_Error('save_failed','خبر خوندي نه شو.',array('status'=>500));
    $author_name = sanitize_text_field((string)$r->get_param('author_name'));
    if ($author_name !== '') update_post_meta($saved,'_sanayeeweekly_author_name',$author_name);
    else delete_post_meta($saved,'_sanayeeweekly_author_name');
    if (current_user_can('upload_files')) {
        $featured=absint($r->get_param('featured_media'));
        if ($featured && get_post_type($featured)==='attachment') set_post_thumbnail($saved,$featured);
        if ($r->get_param('important')) update_post_meta($saved,'_sanayeeweekly_featured','1'); else delete_post_meta($saved,'_sanayeeweekly_featured');
        if ($r->get_param('breaking')) update_post_meta($saved,'_sanayeeweekly_breaking','1'); else delete_post_meta($saved,'_sanayeeweekly_breaking');
        $video=esc_url_raw((string)$r->get_param('video_url'));
        if ($video) update_post_meta($saved,'_sanayeeweekly_video',$video);
    }
    return rest_ensure_response(sw_native_post($saved));
}
function sw_native_upload_media(WP_REST_Request $r) {
    if (empty($_FILES['file']['name'])) return new WP_Error('missing_file','فایل وټاکئ.',array('status'=>400));
    if ((int)$_FILES['file']['size'] > wp_max_upload_size()) return new WP_Error('file_too_large','فایل د کوربه‌ځای له ټاکلي حد لوی دی.',array('status'=>413));
    require_once ABSPATH.'wp-admin/includes/file.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    require_once ABSPATH.'wp-admin/includes/media.php';
    $id=media_handle_upload('file',0);
    if (is_wp_error($id)) return $id;
    return rest_ensure_response(sw_native_media($id));
}
function sw_native_register_routes() {
    // Safe diagnostic endpoint: exposes only the current authenticated user's
    // ID, role and required capability booleans; never accepts or returns passwords.
    register_rest_route('sanayeeweekly-native/v1','/diagnostics',array(
        'methods'=>WP_REST_Server::READABLE,
        'permission_callback'=>'__return_true',
        'callback'=>function() {
            if (!is_user_logged_in()) {
                return new WP_Error('sw_native_not_authenticated', 'WordPress غوښتنه کې ستا کارن ونه پېژاند. د Application Password یا د سرور د Authorization سرلیک ستونزه ده.', array('status'=>401));
            }
            $u=wp_get_current_user();
            $caps=array(
                'edit_posts'=>current_user_can('edit_posts'),
                'manage_options'=>current_user_can('manage_options'),
                'publish_posts'=>current_user_can('publish_posts'),
                'upload_files'=>current_user_can('upload_files'),
                'edit_pages'=>current_user_can('edit_pages'),
                'manage_categories'=>current_user_can('manage_categories')
            );
            return rest_ensure_response(array(
                'authenticated'=>true,'id'=>(int)$u->ID,'username'=>$u->user_login,
                'roles'=>array_values((array)$u->roles),'capabilities'=>$caps,
                'can_manage'=>($caps['edit_posts']||$caps['manage_options'])
            ));
        }
    ));

    register_rest_route('sanayeeweekly-native/v1','/me',array(
        'methods'=>WP_REST_Server::READABLE,'permission_callback'=>'sw_native_permission',
        'callback'=>function() {
            $u=wp_get_current_user();
            return rest_ensure_response(array('id'=>(int)$u->ID,'name'=>$u->display_name,'username'=>$u->user_login,'roles'=>array_values((array)$u->roles)));
        }
    ));
    register_rest_route('sanayeeweekly-native/v1','/dashboard',array(
        'methods'=>WP_REST_Server::READABLE,'permission_callback'=>'sw_native_permission',
        'callback'=>function() {
            $p=wp_count_posts('post'); $m=wp_count_posts('attachment');
            $recent=get_posts(array('post_type'=>'post','post_status'=>array('publish','draft','pending','future','private'),'posts_per_page'=>8,'orderby'=>'date','order'=>'DESC'));
            return rest_ensure_response(array('published'=>(int)($p->publish??0),'draft'=>(int)($p->draft??0),'pending'=>(int)($p->pending??0),'media'=>(int)($m->inherit??0),'recent'=>array_map('sw_native_post',$recent)));
        }
    ));
    register_rest_route('sanayeeweekly-native/v1','/posts',array(
        array('methods'=>WP_REST_Server::READABLE,'permission_callback'=>'sw_native_permission',
            'callback'=>function($r) {
                $status=sanitize_key($r->get_param('status') ?: 'any');
                $allowed=array('publish','draft','pending','future','private');
                $statuses=($status==='any'||!in_array($status,$allowed,true))?$allowed:array($status);
                $args=array('post_type'=>'post','post_status'=>$statuses,'posts_per_page'=>min(100,max(1,absint($r->get_param('per_page')?:30))),'paged'=>max(1,absint($r->get_param('page')?:1)),'orderby'=>'date','order'=>'DESC');
                if (!current_user_can('edit_others_posts')) $args['author']=get_current_user_id();
                $q=new WP_Query($args);
                return rest_ensure_response(array('items'=>array_map('sw_native_post',$q->posts),'total'=>(int)$q->found_posts,'pages'=>(int)$q->max_num_pages));
            }),
        array('methods'=>WP_REST_Server::CREATABLE,'permission_callback'=>'sw_native_permission','callback'=>'sw_native_save_post')
    ));
    register_rest_route('sanayeeweekly-native/v1','/posts/(?P<id>\d+)',array(
        array('methods'=>WP_REST_Server::READABLE,'permission_callback'=>'sw_native_permission',
            'callback'=>function($r){$id=absint($r['id']);if(!current_user_can('edit_post',$id))return new WP_Error('forbidden','دې خبر ته د لاسرسي اجازه نشته.',array('status'=>403));return rest_ensure_response(sw_native_post($id));}),
        array('methods'=>array('POST','PUT','PATCH'),'permission_callback'=>'sw_native_permission','callback'=>'sw_native_save_post'),
        array('methods'=>WP_REST_Server::DELETABLE,'permission_callback'=>'sw_native_permission',
            'callback'=>function($r){$id=absint($r['id']);if(!current_user_can('delete_post',$id))return new WP_Error('forbidden','د حذف اجازه نشته.',array('status'=>403));if(!wp_trash_post($id))return new WP_Error('delete_failed','خبر حذف نه شو.',array('status'=>500));return rest_ensure_response(array('deleted'=>true,'id'=>$id));})
    ));
    register_rest_route('sanayeeweekly-native/v1','/categories',array(
        'methods'=>WP_REST_Server::READABLE,'permission_callback'=>'sw_native_permission',
        'callback'=>function(){return rest_ensure_response(array_map(function($c){return array('id'=>(int)$c->term_id,'name'=>$c->name,'slug'=>$c->slug,'count'=>(int)$c->count);},get_categories(array('hide_empty'=>false))));}
    ));
    register_rest_route('sanayeeweekly-native/v1','/media',array(
        array('methods'=>WP_REST_Server::READABLE,'permission_callback'=>function(){return current_user_can('upload_files');},
            'callback'=>function($r){$items=get_posts(array('post_type'=>'attachment','post_status'=>'inherit','posts_per_page'=>min(100,max(1,absint($r->get_param('per_page')?:40))),'orderby'=>'date','order'=>'DESC'));return rest_ensure_response(array_map('sw_native_media',$items));}),
        array('methods'=>WP_REST_Server::CREATABLE,'permission_callback'=>function(){return current_user_can('upload_files');},'callback'=>'sw_native_upload_media')
    ));
    register_rest_route('sanayeeweekly-native/v1','/media/(?P<id>\d+)',array(
        'methods'=>WP_REST_Server::DELETABLE,'permission_callback'=>function(){return current_user_can('upload_files');},
        'callback'=>function($r){$id=absint($r['id']);if(get_post_type($id)!=='attachment'||!current_user_can('delete_post',$id))return new WP_Error('forbidden','د فایل د حذف اجازه نشته.',array('status'=>403));wp_delete_attachment($id,true);return rest_ensure_response(array('deleted'=>true,'id'=>$id));}
    ));
    register_rest_route('sanayeeweekly-native/v1','/pages',array(
        'methods'=>WP_REST_Server::READABLE,'permission_callback'=>function(){return current_user_can('edit_pages');},
        'callback'=>function(){$items=get_posts(array('post_type'=>'page','post_status'=>array('publish','draft','private'),'posts_per_page'=>80,'orderby'=>'date','order'=>'DESC'));return rest_ensure_response(array_map('sw_native_post',$items));}
    ));
}
add_action('rest_api_init','sw_native_register_routes');

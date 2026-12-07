<?php
/**
 * Sanayeeweekly — خپلواک څوژبی خبري قالب
 * @package Sanayeeweekly
 */
if (!defined('ABSPATH')) { exit; }
define('SANAYEEWEEKLY_VERSION', '3.2.0');
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/admin.php';
require_once get_template_directory() . '/inc/pwa.php';

function sanayeeweekly_setup() {
    load_theme_textdomain('sanayeeweekly', get_template_directory() . '/languages');
    add_theme_support('title-tag'); add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links'); add_theme_support('responsive-embeds');
    add_theme_support('custom-logo', array('height'=>110,'width'=>260,'flex-height'=>true,'flex-width'=>true));
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('align-wide'); add_theme_support('polylang');
    add_image_size('sanayeeweekly-hero',1200,675,true);
    add_image_size('sanayeeweekly-card',640,400,true);
    add_image_size('sanayeeweekly-thumb',220,150,true);
    register_nav_menus(array('primary'=>'اصلي مینو','footer'=>'د لاندې برخې مینو'));
}
add_action('after_setup_theme','sanayeeweekly_setup');

function sanayeeweekly_assets() {
    $css=get_stylesheet_directory().'/style.css'; $js=get_template_directory().'/assets/js/theme.js';
    $css_ver=file_exists($css)?(string)filemtime($css):SANAYEEWEEKLY_VERSION;
    $js_ver=file_exists($js)?(string)filemtime($js):SANAYEEWEEKLY_VERSION;
    wp_enqueue_style('sanayeeweekly-font','https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Naskh+Arabic:wght@400;500;600;700&family=Noto+Sans+Arabic:wght@400;500;600;700;800&display=swap',array(),null);
    wp_enqueue_style('sanayeeweekly-style',get_stylesheet_uri(),array('sanayeeweekly-font'),$css_ver);
    wp_enqueue_script('sanayeeweekly-theme',get_template_directory_uri().'/assets/js/theme.js',array(),$js_ver,true);
    $data=array('menuOpen'=>sanayeeweekly_t('مینو پرانیستل'),'menuClose'=>sanayeeweekly_t('مینو بندول'),'copied'=>sanayeeweekly_t('کاپي شو'));
    wp_add_inline_script('sanayeeweekly-theme','window.sanayeeweeklyData = '.wp_json_encode($data).';','before');
}
add_action('wp_enqueue_scripts','sanayeeweekly_assets');

function sanayeeweekly_language_direction($output) {
    $direction=sanayeeweekly_current_language()==='en'?'ltr':'rtl';
    $output=preg_replace('/\sdir=(["\']).*?\1/i','',(string)$output);
    return trim($output).' dir="'.esc_attr($direction).'"';
}
add_filter('language_attributes','sanayeeweekly_language_direction',20);
function sanayeeweekly_resource_hints($urls,$relation_type) {
    if($relation_type==='preconnect'){$urls[]='https://fonts.googleapis.com';$urls[]=array('href'=>'https://fonts.gstatic.com','crossorigin'=>'anonymous');}
    return $urls;
}
add_filter('wp_resource_hints','sanayeeweekly_resource_hints',10,2);
function sanayeeweekly_theme_init_script() {
    echo "<script>(function(){try{var t=localStorage.getItem('sanayeeweekly-theme');if(t==='dark'||t==='light'){document.documentElement.setAttribute('data-theme',t);}}catch(e){}})();</script>\n";
}
add_action('wp_head','sanayeeweekly_theme_init_script',1);

/**
 * Maintain a lightweight popularity count for the homepage trending section.
 * A browser counts once per story within a six-hour window.
 */
function sanayeeweekly_count_single_story_view() {
    if (!is_singular('post') || is_admin() || is_preview()) return;
    $post_id = get_queried_object_id();
    if (!$post_id) return;
    $cookie = 'sw_story_seen_' . $post_id;
    if (isset($_COOKIE[$cookie])) return;
    $views = (int) get_post_meta($post_id, '_sanayeeweekly_views', true);
    update_post_meta($post_id, '_sanayeeweekly_views', $views + 1);
    if (!headers_sent()) {
        setcookie($cookie, '1', time() + 6 * HOUR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true);
    }
}
add_action('template_redirect', 'sanayeeweekly_count_single_story_view', 20);


function sanayeeweekly_ensure_category($slug,$name,$parent_id=0) {
    $term=get_term_by('slug',$slug,'category');
    if(!$term){$created=wp_insert_term($name,'category',array('slug'=>$slug,'parent'=>absint($parent_id)));if(is_wp_error($created))return 0;return (int)$created['term_id'];}
    if((int)$term->parent!==(int)$parent_id)wp_update_term($term->term_id,'category',array('parent'=>absint($parent_id)));
    return (int)$term->term_id;
}
function sanayeeweekly_seed_categories() {
    $groups=array(
        'news'=>array('name'=>'خبرونه','children'=>array('afghanistan'=>'افغانستان','region'=>'سیمه','world'=>'نړۍ')),
        'sections'=>array('name'=>'نورې برخې','children'=>array('politics'=>'سیاست','economy'=>'سوداګرۍ او اقتصاد','security'=>'امنیت','society'=>'ټولنه','health'=>'روغتیا','education'=>'ښوونه او روزنه','reconstruction'=>'بیارغونه او پراختیا','culture'=>'اسلام او کلتور','sports'=>'لوبې','technology'=>'ټکنالوژي','occupation-two-decades'=>'د اشغال دوه لسیزې')),
        'analysis-hub'=>array('name'=>'تحلیل او راپورونه','children'=>array('analysis'=>'تبصرې او تحلیلونه','reports'=>'راپورونه','articles'=>'مقالات','editorials'=>'سرمقاله')),
        'publications'=>array('name'=>'خپرونې','children'=>array('radio'=>'راډیويي خپرونې','video'=>'ویډیوګانې','documentaries'=>'مستند فلمونه','photos'=>'عکسونه','weekly'=>'سنایي اونیز'))
    );
    foreach($groups as $parent_slug=>$group){$parent_id=sanayeeweekly_ensure_category($parent_slug,$group['name'],0);foreach($group['children'] as $slug=>$name)sanayeeweekly_ensure_category($slug,$name,$parent_id);}
}
function sanayeeweekly_activate_theme() {
    sanayeeweekly_seed_categories();
    $title=(string)get_option('blogname','');
    if($title===''||$title==='My WordPress')update_option('blogname','Sanayeeweekly');
    flush_rewrite_rules(false);
}
add_action('after_switch_theme','sanayeeweekly_activate_theme');
function sanayeeweekly_maybe_seed_categories() {
    if(get_option('sanayeeweekly_cats_seeded')!=='4'&&current_user_can('manage_categories')){sanayeeweekly_seed_categories();update_option('sanayeeweekly_cats_seeded','4',false);}
    $site_name = (string) get_option('blogname','');
    if (in_array(trim($site_name),array('My Blog','My WordPress','WordPress'),true)) update_option('blogname','سنایي اونیز');
}
add_action('admin_init','sanayeeweekly_maybe_seed_categories');
add_action('init',function(){ $name=(string)get_option('blogname',''); if(in_array(trim($name),array('My Blog','My WordPress','WordPress'),true)) update_option('blogname','سنایي اونیز'); },1);

/** Optional byline override: editors can type the reporter's name without changing the WordPress account. */
function sanayeeweekly_add_author_name_meta_box() {
    add_meta_box('sanayeeweekly-author-name','د خبر لیکوال','sanayeeweekly_author_name_meta_box','post','side','default');
}
add_action('add_meta_boxes','sanayeeweekly_add_author_name_meta_box');
function sanayeeweekly_author_name_meta_box($post) {
    wp_nonce_field('sanayeeweekly_save_author_name','sanayeeweekly_author_nonce');
    $value = (string) get_post_meta($post->ID,'_sanayeeweekly_author_name',true);
    echo '<label for="sanayeeweekly-author-name-input">د لیکوال نوم</label>';
    echo '<input id="sanayeeweekly-author-name-input" type="text" name="sanayeeweekly_author_name" value="'.esc_attr($value).'" maxlength="120" style="width:100%;margin-top:7px" placeholder="د لیکوال بشپړ نوم">';
    echo '<p class="description">که تش پرېښودل شي، د WordPress د حساب نوم به وښودل شي.</p>';
}
function sanayeeweekly_save_author_name_meta($post_id,$post) {
    if (!$post || $post->post_type !== 'post') return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    if (!isset($_POST['sanayeeweekly_author_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sanayeeweekly_author_nonce'])),'sanayeeweekly_save_author_name')) return;
    if (!current_user_can('edit_post',$post_id)) return;
    $name = sanitize_text_field(wp_unslash($_POST['sanayeeweekly_author_name'] ?? ''));
    if ($name === '') delete_post_meta($post_id,'_sanayeeweekly_author_name');
    else update_post_meta($post_id,'_sanayeeweekly_author_name',$name);
}
add_action('save_post_post','sanayeeweekly_save_author_name_meta',10,2);


/**
 * Give the weekly category its final Sanayee Weekly label in every Polylang language.
 * The slug remains "weekly" so existing posts, PDF uploads and links are preserved.
 */
function sanayeeweekly_rename_weekly_category() {
    if (get_option('sanayeeweekly_weekly_label_version') === '1') return;
    $term = get_term_by('slug', 'weekly', 'category');
    if ($term && !is_wp_error($term)) {
        $names = array('ps'=>'سنایي اونیز','fa'=>'هفته‌نامه سنایی','en'=>'Sanayee Weekly','ar'=>'الأسبوعية السنائية');
        if (function_exists('pll_get_term')) {
            foreach ($names as $language=>$name) {
                $translated_id = pll_get_term($term->term_id, $language);
                if ($translated_id) wp_update_term((int)$translated_id, 'category', array('name'=>$name));
            }
        } else {
            wp_update_term($term->term_id, 'category', array('name'=>'سنایي اونیز'));
        }
    }
    update_option('sanayeeweekly_weekly_label_version', '1', false);
}
add_action('init', 'sanayeeweekly_rename_weekly_category', 30);


/** Keep the WordPress toolbar off the public front-end, without changing wp-admin. */
function sanayeeweekly_hide_frontend_admin_bar($show) {
    return is_admin() ? $show : false;
}
add_filter('show_admin_bar', 'sanayeeweekly_hide_frontend_admin_bar', 99);


/**
 * GTranslate paid subdirectory URLs are unavailable when the subscription expires.
 * Explain the free widget setting to administrators; do not redirect visitors to the paid proxy.
 */
function sanayeeweekly_gtranslate_admin_notice() {
    if (!current_user_can('manage_options')) return;
    if (!function_exists('is_plugin_active')) require_once ABSPATH . 'wp-admin/includes/plugin.php';
    if (!function_exists('is_plugin_active')) return;
    if (!is_plugin_active('gtranslate/gtranslate.php')) return;
    echo '<div class="notice notice-warning"><p><strong>د ژبو د ژباړې یادونه:</strong> د GTranslate په Settings → GTranslate کې د <em>Sub-directory URL structure</em> او <em>URL Translation</em> انتخابونه بند کړئ او د شرایطو د پوره کېدو په صورت کې د Free widget حالت وکاروئ. د ختم شوي ګډون پیسې‌ورکوونکي ژبې لینکونه 402 تېروتنه ښيي.</p></div>';
}
add_action('admin_notices', 'sanayeeweekly_gtranslate_admin_notice');

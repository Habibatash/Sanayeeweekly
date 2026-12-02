<?php
/**
 * Sanayeeweekly - د WordPress خبري قالب
 *
 * @package Sanayeeweekly
 */
if (!defined('ABSPATH')) { exit; }

define('SANAYEEWEEKLY_VERSION', '2.3.0');

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/admin.php';
require_once get_template_directory() . '/inc/pwa.php';

function sanayeeweekly_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    add_theme_support('custom-logo', array('height' => 70, 'width' => 260, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_image_size('sanayeeweekly-hero', 1000, 560, true);
    add_image_size('sanayeeweekly-card', 640, 400, true);
    add_image_size('sanayeeweekly-thumb', 220, 150, true);
    register_nav_menus(array('primary' => 'اصلي مینو', 'footer' => 'د لاندې برخې مینو'));
}
add_action('after_setup_theme', 'sanayeeweekly_setup');

function sanayeeweekly_assets() {
    $css = get_stylesheet_directory() . '/style.css';
    $js  = get_template_directory() . '/assets/js/theme.js';
    $css_ver = file_exists($css) ? (string) filemtime($css) : SANAYEEWEEKLY_VERSION;
    $js_ver  = file_exists($js) ? (string) filemtime($js) : SANAYEEWEEKLY_VERSION;
    wp_enqueue_style('sanayeeweekly-font', 'https://fonts.googleapis.com/css2?family=Noto+Naskh+Arabic:wght@400;600;700&family=Vazirmatn:wght@400;600;700&display=swap', array(), null);
    wp_enqueue_style('sanayeeweekly-style', get_stylesheet_uri(), array('sanayeeweekly-font'), $css_ver);
    wp_enqueue_script('sanayeeweekly-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), $js_ver, true);
    $lat = sanayeeweekly_option('weather_lat', '34.5553');
    $lon = sanayeeweekly_option('weather_lon', '69.2075');
    $data = array(
        'weatherEnabled' => sanayeeweekly_option('weather_enabled', '1') === '0' ? '0' : '1',
        'weatherLat' => is_numeric($lat) ? (string) $lat : '34.5553',
        'weatherLon' => is_numeric($lon) ? (string) $lon : '69.2075',
        'weatherCity' => (string) sanayeeweekly_option('weather_city', 'کابل'),
        'menuOpen' => 'مینو پرانیستل',
        'menuClose' => 'مینو بندول',
        'weatherFail' => 'د هوا معلومات اوس نه ترلاسه کېږي.',
        'copied' => 'لینک کاپي شو',
    );
    wp_add_inline_script('sanayeeweekly-theme', 'window.sanayeeweeklyData = ' . wp_json_encode($data) . ';', 'before');
}
add_action('wp_enqueue_scripts', 'sanayeeweekly_assets');

function sanayeeweekly_resource_hints($urls, $relation_type) {
    if ($relation_type === 'preconnect') {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = array('href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous');
    }
    return $urls;
}
add_filter('wp_resource_hints', 'sanayeeweekly_resource_hints', 10, 2);

function sanayeeweekly_theme_init_script() {
    echo "<script>(function(){try{var t=localStorage.getItem('sanayeeweekly-theme');if(t==='dark'||t==='light'){document.documentElement.setAttribute('data-theme',t);}}catch(e){}})();</script>\n";
}
add_action('wp_head', 'sanayeeweekly_theme_init_script', 1);

function sanayeeweekly_seed_categories() {
    $categories = array(
        'afghanistan' => 'افغانستان', 'region' => 'سیمه', 'world' => 'نړۍ',
        'politics' => 'سیاست', 'economy' => 'سوداګرۍ او اقتصاد', 'health' => 'روغتیا',
        'analysis' => 'تبصرې او تحلیلونه', 'reports' => 'راپورونه', 'articles' => 'مقالات',
        'radio' => 'راډیويي خپرونې', 'video' => 'ویډیوګانې', 'reconstruction' => 'بیارغونه او پراختیا',
        'occupation-two-decades' => 'د اشغال دوه لسیزې', 'photos' => 'عکسونه', 'culture' => 'اسلام او کلتور',
        'sports' => 'لوبې', 'technology' => 'ټکنالوژي', 'documentaries' => 'مستند فلمونه',
        'weekly' => 'اوونیزه', 'editorials' => 'سرمقاله',
    );
    foreach ($categories as $slug => $name) {
        if (!term_exists($slug, 'category')) {
            wp_insert_term($name, 'category', array('slug' => $slug));
        }
    }
}
function sanayeeweekly_activate_theme() {
    sanayeeweekly_seed_categories();
    $current_title = (string) get_option('blogname', '');
    if ($current_title === '' || $current_title === 'My WordPress') {
        update_option('blogname', 'Sanayeeweekly');
    }
    flush_rewrite_rules(false);
}
add_action('after_switch_theme', 'sanayeeweekly_activate_theme');

function sanayeeweekly_maybe_seed_categories() {
    if (get_option('sanayeeweekly_cats_seeded') !== '2' && current_user_can('manage_categories')) {
        sanayeeweekly_seed_categories();
        update_option('sanayeeweekly_cats_seeded', '2', false);
    }
}
add_action('admin_init', 'sanayeeweekly_maybe_seed_categories');

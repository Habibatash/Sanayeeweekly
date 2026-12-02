<?php
if (!defined('ABSPATH')) { exit; }

function sanayeeweekly_option($key, $default = '') {
    $options = get_option('sanayeeweekly_settings', array());
    return (is_array($options) && isset($options[$key]) && $options[$key] !== '') ? $options[$key] : $default;
}
function sanayeeweekly_t($text) { return (string) $text; }
function sanayeeweekly_category_term_id($slug) {
    $term = get_term_by('slug', sanitize_title($slug), 'category');
    return ($term && !is_wp_error($term)) ? (int) $term->term_id : 0;
}
function sanayeeweekly_category_url($slug) {
    $id = sanayeeweekly_category_term_id($slug);
    return $id ? get_category_link($id) : home_url('/');
}
function sanayeeweekly_category_name($slug) {
    $id = sanayeeweekly_category_term_id($slug);
    if (!$id) return '';
    $term = get_term($id, 'category');
    return ($term && !is_wp_error($term)) ? $term->name : '';
}
function sanayeeweekly_post_category($post_id = null) {
    $cats = get_the_category($post_id);
    if (!$cats) return '';
    return '<a href="' . esc_url(get_category_link($cats[0]->term_id)) . '">' . esc_html($cats[0]->name) . '</a>';
}
function sanayeeweekly_fallback_menu() {
    $slugs = array('afghanistan','region','world','politics','economy','analysis','reports','weekly','video');
    echo '<ul class="menu"><li><a href="' . esc_url(home_url('/')) . '">کورپاڼه</a></li>';
    foreach ($slugs as $slug) {
        $name = sanayeeweekly_category_name($slug);
        if ($name) echo '<li><a href="' . esc_url(sanayeeweekly_category_url($slug)) . '">' . esc_html($name) . '</a></li>';
    }
    echo '</ul>';
}
function sanayeeweekly_youtube_id($url) {
    return preg_match('~(?:youtube\.com/(?:watch\?.*?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', (string) $url, $m) ? $m[1] : '';
}
function sanayeeweekly_thumb_html($post_id, $size = 'large', $eager = false) {
    if (has_post_thumbnail($post_id)) return get_the_post_thumbnail($post_id, $size, array('loading' => $eager ? 'eager' : 'lazy'));
    return '';
}
function sanayeeweekly_video_html($url) {
    $id = sanayeeweekly_youtube_id($url);
    if ($id) return '<div class="video-frame"><iframe loading="lazy" src="https://www.youtube-nocookie.com/embed/' . esc_attr($id) . '" allowfullscreen title="ویډیو"></iframe></div>';
    $safe = esc_url($url);
    if ($safe && preg_match('~\.(mp4|webm)(\?.*)?$~i', $safe)) return '<video class="video-file" controls preload="metadata" src="' . $safe . '"></video>';
    return $safe ? '<p><a href="' . $safe . '" target="_blank" rel="noopener">ویډیو وګورئ</a></p>' : '';
}
function sanayeeweekly_author_name($post_id) {
    $name = get_the_author_meta('display_name', (int) get_post_field('post_author', $post_id));
    return $name ? $name : '';
}
function sanayeeweekly_time_ago($post_id = null) {
    $stamp = get_post_time('U', true, $post_id);
    $diff = max(0, time() - (int) $stamp);
    if ($diff < 3600) return max(1, (int) floor($diff / 60)) . ' دقیقې مخکې';
    if ($diff < 86400) return (int) floor($diff / 3600) . ' ساعته مخکې';
    if ($diff < 604800) return (int) floor($diff / 86400) . ' ورځې مخکې';
    return get_the_date('j F Y', $post_id);
}
function sanayeeweekly_render_card($post_id, $class = '', $show_cat = true) {
    $pdf_id = absint(get_post_meta($post_id, '_sanayeeweekly_weekly_pdf_id', true));
    $pdf = $pdf_id ? wp_get_attachment_url($pdf_id) : '';
    echo '<article class="card ' . esc_attr($class) . '">';
    echo '<a class="thumb" href="' . esc_url(get_permalink($post_id)) . '">' . sanayeeweekly_thumb_html($post_id) . '</a>';
    if ($show_cat) echo '<div class="cat">' . sanayeeweekly_post_category($post_id) . '</div>';
    echo '<h3><a href="' . esc_url(get_permalink($post_id)) . '">' . esc_html(get_the_title($post_id)) . '</a></h3>';
    echo '<small>' . esc_html(sanayeeweekly_author_name($post_id)) . ' · ' . esc_html(sanayeeweekly_time_ago($post_id)) . '</small>';
    if ($pdf) echo '<p><a class="pdf-link" target="_blank" rel="noopener" href="' . esc_url($pdf) . '">📄 د اوونیزې PDF ولولئ / ښکته کړئ</a></p>';
    echo '</article>';
}
function sanayeeweekly_render_row($post_id) { sanayeeweekly_render_card($post_id, 'row-card', true); }
function sanayeeweekly_home_section($title, $slug, $count = 4, $layout = 'g3') {
    $id = sanayeeweekly_category_term_id($slug);
    if (!$id) return;
    $q = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>absint($count),'cat'=>$id,'ignore_sticky_posts'=>true));
    if (!$q->have_posts()) { wp_reset_postdata(); return; }
    echo '<section class="section"><div class="section-title"><h2>' . esc_html($title) . '</h2><a href="' . esc_url(sanayeeweekly_category_url($slug)) . '">نور وګورئ ←</a></div><div class="grid">';
    while ($q->have_posts()) { $q->the_post(); sanayeeweekly_render_card(get_the_ID()); }
    echo '</div></section>';
    wp_reset_postdata();
}
function sanayeeweekly_render_ticker() {
    $q = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>8,'meta_key'=>'_sanayeeweekly_breaking','meta_value'=>'1'));
    $label = 'بېړني خبرونه';
    if (!$q->have_posts()) { wp_reset_postdata(); $q = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>8)); $label = 'وروستي خبرونه'; }
    if (!$q->have_posts()) { wp_reset_postdata(); return; }
    echo '<div class="ticker"><strong>' . esc_html($label) . '</strong><div class="ticker-track">';
    while ($q->have_posts()) { $q->the_post(); echo '<a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>'; }
    echo '</div></div>'; wp_reset_postdata();
}
function sanayeeweekly_social_links() {
    $keys = array('facebook_url'=>'Facebook','x_url'=>'X','youtube_url'=>'YouTube','telegram_url'=>'Telegram','instagram_url'=>'Instagram');
    $out = array();
    foreach ($keys as $key=>$label) { $url = sanayeeweekly_option($key, ''); if ($url) $out[$label] = $url; }
    return $out;
}
function sanayeeweekly_hijri_date() { return wp_date('j F Y'); }
function sanayeeweekly_language_switcher() {
    if (shortcode_exists('gtranslate') && sanayeeweekly_option('auto_translate','1') !== '0') echo do_shortcode('[gtranslate]');
}
function sanayeeweekly_news_tabs() { sanayeeweekly_home_section('ډېر لوستل شوي خبرونه', 'weekly', 4); }

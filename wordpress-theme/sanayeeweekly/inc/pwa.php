<?php
if (!defined('ABSPATH')) { exit; }
function sanayeeweekly_pwa_head() {
    $uri = get_template_directory_uri();
    echo '<link rel="manifest" href="' . esc_url($uri . '/assets/manifest.webmanifest') . '">' . "\n";
    echo '<meta name="theme-color" content="#075985">' . "\n";
    echo '<meta name="apple-mobile-web-app-capable" content="yes">' . "\n";
    echo '<meta name="apple-mobile-web-app-title" content="Sanayeeweekly">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url($uri . '/assets/icons/sanayeeweekly.jpg') . '">' . "\n";
}
add_action('wp_head','sanayeeweekly_pwa_head',2);
function sanayeeweekly_pwa_scripts() {
    wp_enqueue_script('sanayeeweekly-pwa',get_template_directory_uri().'/assets/js/pwa.js',array(),SANAYEEWEEKLY_VERSION,true);
}
add_action('wp_enqueue_scripts','sanayeeweekly_pwa_scripts');

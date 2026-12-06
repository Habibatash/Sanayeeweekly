<?php
/**
 * Plugin Name: Sanayeeweekly Menu Repair
 * Description: د Sanayeeweekly د موبایل او ډیسټاپ مینو، فرعي کټګوریو او سکرول خوندي سمون.
 * Version: 1.0.0
 * Author: Sanayeeweekly
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */
if (!defined('ABSPATH')) { exit; }

function sanayeeweekly_menu_repair_assets() {
    if (is_admin()) { return; }
    $base = plugin_dir_path(__FILE__);
    $url = plugin_dir_url(__FILE__);
    $css = $base . 'assets/menu-repair.css';
    $js  = $base . 'assets/menu-repair.js';
    wp_enqueue_style('sanayeeweekly-menu-repair', $url . 'assets/menu-repair.css', array(), file_exists($css) ? (string) filemtime($css) : '1.0.0');
    wp_enqueue_script('sanayeeweekly-menu-repair', $url . 'assets/menu-repair.js', array(), file_exists($js) ? (string) filemtime($js) : '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'sanayeeweekly_menu_repair_assets', 99);

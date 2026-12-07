<?php
/**
 * Plugin Name: Sanayeeweekly Language Bar Fix
 * Description: Keeps the GTranslate language selector visible above the logo and shows setup guidance when Polylang is filtering untranslated content.
 * Version: 1.0.0
 * Author: Sanayeeweekly
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */
if (!defined('ABSPATH')) { exit; }

function sanayeeweekly_language_bar_fix_assets() {
    if (is_admin()) { return; }
    $file = plugin_dir_path(__FILE__) . 'assets/language-bar-fix.css';
    wp_enqueue_style(
        'sanayeeweekly-language-bar-fix',
        plugin_dir_url(__FILE__) . 'assets/language-bar-fix.css',
        array(),
        file_exists($file) ? (string) filemtime($file) : '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'sanayeeweekly_language_bar_fix_assets', 100);

function sanayeeweekly_language_bar_fix_admin_notice() {
    if (!current_user_can('manage_options')) { return; }
    if (function_exists('pll_the_languages')) {
        echo '<div class="notice notice-warning"><p><strong>Sanayeeweekly:</strong> Polylang اوس فعال دی. Polylang د هرې ژبې جلا ژباړل شوي پوسټونه غواړي؛ له همدې امله په هغو ژبو کې چې پوسټونه نه لري، خبرونه او کټګورۍ تش ښکاري. د موجودو پښتو خبرونو د اتومات ژباړې لپاره لومړی GTranslate نصب/فعال کړئ، بیا Polylang یوازې <strong>Deactivate</strong> کړئ (Delete مه کوئ). موجود خبرونه او ژباړنیزې نښې نه حذف کېږي.</p></div>';
    } elseif (!shortcode_exists('gtranslate')) {
        echo '<div class="notice notice-warning"><p><strong>Sanayeeweekly:</strong> د اتومات ژباړې لپاره د WordPress رسمي “Translate WordPress with GTranslate” پلګین نصب او فعال کړئ؛ بیا Settings → GTranslate کې پښتو، دري/فارسي، English او عربي فعال کړئ.</p></div>';
    }
}
add_action('admin_notices', 'sanayeeweekly_language_bar_fix_admin_notice');

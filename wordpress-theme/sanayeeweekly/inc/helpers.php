<?php
if (!defined('ABSPATH')) { exit; }

function sanayeeweekly_option($key, $default = '') {
    $options = get_option('sanayeeweekly_settings', array());
    return (is_array($options) && isset($options[$key]) && $options[$key] !== '') ? $options[$key] : $default;
}
function sanayeeweekly_current_language() {
    $slug = '';
    if (function_exists('pll_current_language')) {
        $slug = sanitize_key((string) pll_current_language('slug'));
    }
    if ($slug === '' && isset($_COOKIE['sanayeeweekly_lang'])) {
        $candidate = sanitize_key(wp_unslash($_COOKIE['sanayeeweekly_lang']));
        if (in_array($candidate, array('ps','fa','en','ar'), true)) $slug = $candidate;
    }
    if ($slug === '') {
        $locale = strtolower((string) get_locale());
        if (strpos($locale, 'fa') === 0 || strpos($locale, 'prs') === 0) $slug = 'fa';
        elseif (strpos($locale, 'ar') === 0) $slug = 'ar';
        elseif (strpos($locale, 'en') === 0) $slug = 'en';
        else $slug = 'ps';
    }
    if (in_array($slug, array('fa','prs','dr','dar'), true)) return 'fa';
    if (in_array($slug, array('ps','pus','pbu'), true)) return 'ps';
    if ($slug === 'ar') return 'ar';
    if ($slug === 'en') return 'en';
    return $slug;
}
function sanayeeweekly_t($text) {
    $language = sanayeeweekly_current_language();
    $dictionary = array(
        'en' => array(
            'کورپاڼه'=>'Home','خبرونه'=>'News','نورې برخې'=>'Sections','تحلیل او راپورونه'=>'Analysis & Reports','خپرونې'=>'Media',
            'افغانستان'=>'Afghanistan','سیمه'=>'Region','نړۍ'=>'World','امنیت'=>'Security','ټولنه'=>'Society','ښوونه'=>'Education','سیاست'=>'Politics','سوداګرۍ او اقتصاد'=>'Business & Economy','روغتیا'=>'Health','تبصرې او تحلیلونه'=>'Opinion & Analysis','راپورونه'=>'Reports','مقالات'=>'Articles','راډیويي خپرونې'=>'Radio','ویډیوګانې'=>'Videos','بیارغونه او پراختیا'=>'Reconstruction & Development','د اشغال دوه لسیزې'=>'Two Decades of Occupation','عکسونه'=>'Photos','اسلام او کلتور'=>'Islam & Culture','لوبې'=>'Sports','ټکنالوژي'=>'Technology','مستند فلمونه'=>'Documentaries','سنایي اونیز'=>'Sanayee Weekly','سرمقاله'=>'Editorial','وروستي خبرونه'=>'Latest News','بېړني خبرونه'=>'Breaking News','نور وګورئ'=>'View all','تر اوسه خبر نه دی خپور شوی.'=>'No news has been published yet.','د اوونیزې PDF ولولئ / ښکته کړئ'=>'Read / Download Weekly PDF','د اوونیزې PDF نسخه'=>'Weekly PDF edition','PDF ولولئ'=>'Read PDF','PDF ډاونلوډ کړئ'=>'Download PDF','لیکوال: '=>'By: ','کتنې: '=>'Views: ','اړوند خبرونه'=>'Related News','Facebook کې شریکول'=>'Share on Facebook','په X کې شریکول'=>'Share on X','لینک کاپي کړئ'=>'Copy link','کاپي شو'=>'Copied','مخکینی'=>'Previous','راتلونکی'=>'Next','د ورځې او شپې بڼه'=>'Light / Dark mode','میلادي:'=>'Gregorian:','لمریز:'=>'Solar Hijri:','هجري قمري:'=>'Lunar Hijri:','مینو پرانیستل'=>'Open menu','مینو بندول'=>'Close menu','لټون'=>'Search','ټول حقوق خوندي دي.'=>'All rights reserved.','د خبرونو او باوري معلوماتو خپلواکه سرچینه'=>'An independent source of news and reliable information','مهم خبر'=>'Featured story','فرعي مینو پرانیستل'=>'Open submenu','اصلي مینو'=>'Main menu','ژبه وټاکئ'=>'Choose language','د نېټې بڼه'=>'Date format','میلادي'=>'Gregorian','هجري لمریز'=>'Solar Hijri','هجري قمري'=>'Lunar Hijri','د ژبو د فعالولو لپاره Polylang نصب کړئ.'=>'Install Polylang to enable languages.'
        ),
        'fa' => array(
            'کورپاڼه'=>'صفحهٔ اصلی','خبرونه'=>'خبرها','نورې برخې'=>'بخش‌ها','تحلیل او راپورونه'=>'تحلیل و گزارش‌ها','خپرونې'=>'رسانه',
            'افغانستان'=>'افغانستان','سیمه'=>'منطقه','نړۍ'=>'جهان','امنیت'=>'امنیت','ټولنه'=>'جامعه','ښوونه'=>'آموزش','سیاست'=>'سیاست','سوداګرۍ او اقتصاد'=>'تجارت و اقتصاد','روغتیا'=>'سلامت','تبصرې او تحلیلونه'=>'دیدگاه و تحلیل','راپورونه'=>'گزارش‌ها','مقالات'=>'مقاله‌ها','راډیويي خپرونې'=>'برنامه‌های رادیویی','ویډیوګانې'=>'ویدیوها','بیارغونه او پراختیا'=>'بازسازی و توسعه','د اشغال دوه لسیزې'=>'دو دهه اشغال','عکسونه'=>'عکس‌ها','اسلام او کلتور'=>'اسلام و فرهنگ','لوبې'=>'ورزش','ټکنالوژي'=>'فناوری','مستند فلمونه'=>'مستندها','سنایي اونیز'=>'هفته‌نامه سنایی','سرمقاله'=>'سرمقاله','وروستي خبرونه'=>'آخرین خبرها','بېړني خبرونه'=>'خبرهای فوری','نور وګورئ'=>'مشاهده همه','تر اوسه خبر نه دی خپور شوی.'=>'هنوز خبری منتشر نشده است.','د اوونیزې PDF ولولئ / ښکته کړئ'=>'مطالعه / دریافت PDF هفته‌نامه','د اوونیزې PDF نسخه'=>'نسخه PDF هفته‌نامه','PDF ولولئ'=>'مطالعه PDF','PDF ډاونلوډ کړئ'=>'دانلود PDF','لیکوال: '=>'نویسنده: ','کتنې: '=>'بازدید: ','اړوند خبرونه'=>'خبرهای مرتبط','Facebook کې شریکول'=>'اشتراک در فیسبوک','په X کې شریکول'=>'اشتراک در ایکس','لینک کاپي کړئ'=>'کپی پیوند','کاپي شو'=>'کپی شد','مخکینی'=>'قبلی','راتلونکی'=>'بعدی','د ورځې او شپې بڼه'=>'حالت روشن / تاریک','میلادي:'=>'میلادی:','لمریز:'=>'هجری شمسی:','هجري قمري:'=>'هجری قمری:','مینو پرانیستل'=>'باز کردن فهرست','مینو بندول'=>'بستن فهرست','لټون'=>'جستجو','ټول حقوق خوندي دي.'=>'تمام حقوق محفوظ است.','د خبرونو او باوري معلوماتو خپلواکه سرچینه'=>'منبع مستقل خبرها و اطلاعات معتبر','مهم خبر'=>'خبر برجسته','فرعي مینو پرانیستل'=>'باز کردن زیرمنو','اصلي مینو'=>'فهرست اصلی','ژبه وټاکئ'=>'انتخاب زبان','د نېټې بڼه'=>'قالب تاریخ','میلادي'=>'میلادی','هجري لمریز'=>'هجری شمسی','هجري قمري'=>'هجری قمری','د ژبو د فعالولو لپاره Polylang نصب کړئ.'=>'برای فعال‌سازی زبان‌ها Polylang را نصب کنید.'
        ),
        'ar' => array(
            'کورپاڼه'=>'الرئيسية','خبرونه'=>'الأخبار','نورې برخې'=>'الأقسام','تحلیل او راپورونه'=>'التحليل والتقارير','خپرونې'=>'الإعلام',
            'افغانستان'=>'أفغانستان','سیمه'=>'المنطقة','نړۍ'=>'العالم','امنیت'=>'الأمن','ټولنه'=>'المجتمع','ښوونه'=>'التعليم','سیاست'=>'السياسة','سوداګرۍ او اقتصاد'=>'التجارة والاقتصاد','روغتیا'=>'الصحة','تبصرې او تحلیلونه'=>'الرأي والتحليل','راپورونه'=>'التقارير','مقالات'=>'المقالات','راډیويي خپرونې'=>'البرامج الإذاعية','ویډیوګانې'=>'الفيديوهات','بیارغونه او پراختیا'=>'الإعمار والتنمية','د اشغال دوه لسیزې'=>'عقدان من الاحتلال','عکسونه'=>'الصور','اسلام او کلتور'=>'الإسلام والثقافة','لوبې'=>'الرياضة','ټکنالوژي'=>'التكنولوجيا','مستند فلمونه'=>'الأفلام الوثائقية','سنایي اونیز'=>'الأسبوعية السنائية','سرمقاله'=>'افتتاحية','وروستي خبرونه'=>'آخر الأخبار','بېړني خبرونه'=>'أخبار عاجلة','نور وګورئ'=>'عرض الكل','تر اوسه خبر نه دی خپور شوی.'=>'لم يتم نشر أي أخبار بعد.','د اوونیزې PDF ولولئ / ښکته کړئ'=>'قراءة / تحميل PDF الأسبوعية','د اوونیزې PDF نسخه'=>'نسخة PDF الأسبوعية','PDF ولولئ'=>'قراءة PDF','PDF ډاونلوډ کړئ'=>'تحميل PDF','لیکوال: '=>'الكاتب: ','کتنې: '=>'المشاهدات: ','اړوند خبرونه'=>'أخبار ذات صلة','Facebook کې شریکول'=>'مشاركة على فيسبوك','په X کې شریکول'=>'مشاركة على X','لینک کاپي کړئ'=>'نسخ الرابط','کاپي شو'=>'تم النسخ','مخکینی'=>'السابق','راتلونکی'=>'التالي','د ورځې او شپې بڼه'=>'الوضع الفاتح / الداكن','میلادي:'=>'ميلادي:','لمریز:'=>'شمسي:','هجري قمري:'=>'هجري قمري:','مینو پرانیستل'=>'فتح القائمة','مینو بندول'=>'إغلاق القائمة','لټون'=>'بحث','ټول حقوق خوندي دي.'=>'جميع الحقوق محفوظة.','د خبرونو او باوري معلوماتو خپلواکه سرچینه'=>'مصدر مستقل للأخبار والمعلومات الموثوقة','مهم خبر'=>'خبر مميز','فرعي مینو پرانیستل'=>'فتح القائمة الفرعية','اصلي مینو'=>'القائمة الرئيسية','ژبه وټاکئ'=>'اختر اللغة','د نېټې بڼه'=>'تنسيق التاريخ','میلادي'=>'ميلادي','هجري لمریز'=>'هجري شمسي','هجري قمري'=>'هجري قمري','د ژبو د فعالولو لپاره Polylang نصب کړئ.'=>'ثبّت Polylang لتفعيل اللغات.'
        )
    );
    return isset($dictionary[$language][$text]) ? $dictionary[$language][$text] : (string) $text;
}
function sanayeeweekly_category_term_id($slug) {
    $term = get_term_by('slug', sanitize_title($slug), 'category');
    return ($term && !is_wp_error($term)) ? (int) $term->term_id : 0;
}
function sanayeeweekly_category_url($slug) {
    $id = sanayeeweekly_category_term_id($slug);
    if ($id && function_exists('pll_get_term')) {
        $translated = pll_get_term($id, sanayeeweekly_current_language());
        if ($translated) $id = (int) $translated;
    }
    return $id ? get_category_link($id) : home_url('/');
}
function sanayeeweekly_category_name($slug) {
    $id = sanayeeweekly_category_term_id($slug);
    if (!$id) return '';
    if (function_exists('pll_get_term')) {
        $translated = pll_get_term($id, sanayeeweekly_current_language());
        if ($translated) $id = (int) $translated;
    }
    $term = get_term($id, 'category');
    return ($term && !is_wp_error($term)) ? sanayeeweekly_t($term->name) : '';
}
function sanayeeweekly_post_category($post_id = null) {
    $cats = get_the_category($post_id);
    if (!$cats) return '';
    $term = $cats[0];
    if (function_exists('pll_get_term')) {
        $translated = pll_get_term($term->term_id, sanayeeweekly_current_language());
        if ($translated) $term = get_term($translated, 'category');
    }
    return '<a href="' . esc_url(get_category_link($term->term_id)) . '">' . esc_html(sanayeeweekly_t($term->name)) . '</a>';
}
function sanayeeweekly_render_menu_term($term) {
    if (!$term || is_wp_error($term)) return;
    $children = get_terms(array('taxonomy'=>'category','parent'=>(int)$term->term_id,'hide_empty'=>false,'orderby'=>'name','order'=>'ASC'));
    if (is_wp_error($children)) $children = array();
    $has_children = !empty($children);
    echo '<li class="menu-item' . ($has_children ? ' menu-item-has-children' : '') . '">';
    echo '<a href="' . esc_url(get_category_link($term->term_id)) . '">' . esc_html(sanayeeweekly_t($term->name)) . '</a>';
    if ($has_children) {
        echo '<button class="submenu-toggle" type="button" aria-expanded="false" aria-label="' . esc_attr(sanayeeweekly_t('فرعي مینو پرانیستل')) . '"><span aria-hidden="true">⌄</span></button><ul class="sub-menu">';
        foreach ($children as $child) sanayeeweekly_render_menu_term($child);
        echo '</ul>';
    }
    echo '</li>';
}
function sanayeeweekly_render_primary_menu() {
    $language = sanayeeweekly_current_language();
    $groups = array(
        'news'=>array('ps'=>'خبرونه','fa'=>'خبرها','en'=>'News','ar'=>'الأخبار'),
        'sections'=>array('ps'=>'نورې برخې','fa'=>'بخش‌ها','en'=>'Sections','ar'=>'أقسام أخرى'),
        'analysis-hub'=>array('ps'=>'تحلیل او راپورونه','fa'=>'تحلیل و گزارش‌ها','en'=>'Analysis & Reports','ar'=>'التحليل والتقارير'),
        'publications'=>array('ps'=>'خپرونې','fa'=>'رسانه','en'=>'Media','ar'=>'الإعلام')
    );
    echo '<ul class="menu"><li class="menu-item home-menu-item"><a href="' . esc_url(home_url('/')) . '">' . esc_html(sanayeeweekly_t('کورپاڼه')) . '</a></li>';
    foreach ($groups as $slug=>$labels) {
        $id = sanayeeweekly_category_term_id($slug);
        if (!$id) continue;
        $term = get_term($id, 'category');
        if (function_exists('pll_get_term')) {
            $translated = pll_get_term($id, $language);
            if ($translated) $term = get_term($translated, 'category');
        }
        if (!$term || is_wp_error($term)) continue;
        $children = get_terms(array('taxonomy'=>'category','parent'=>(int)$term->term_id,'hide_empty'=>false,'orderby'=>'name','order'=>'ASC'));
        if (is_wp_error($children)) $children = array();
        echo '<li class="menu-item menu-item-has-children menu-group"><a href="' . esc_url(get_category_link($term->term_id)) . '">' . esc_html(isset($labels[$language]) ? $labels[$language] : $labels['ps']) . '</a><button class="submenu-toggle" type="button" aria-expanded="false" aria-label="' . esc_attr(sanayeeweekly_t('فرعي مینو پرانیستل')) . '"><span aria-hidden="true">⌄</span></button>';
        if ($children) { echo '<ul class="sub-menu">'; foreach ($children as $child) sanayeeweekly_render_menu_term($child); echo '</ul>'; }
        echo '</li>';
    }
    echo '</ul>';
}
function sanayeeweekly_language_marker($normalized, $code) {
    if ($normalized === 'ps') {
        return '<span class="ps-kalima-flag" role="img" aria-label="سپین بیرغ، کلیمه طیبه"><span>لا إله إلا الله</span><span>محمد رسول الله</span></span>';
    }
    return '<span class="language-code">' . esc_html($code) . '</span>';
}
function sanayeeweekly_language_switcher() {
    // Use the official GTranslate inline widget when present. Set GTranslate to its
    // free on-page widget mode; paid subdirectory URLs require an active subscription.
    if (shortcode_exists('gtranslate')) {
        echo '<div class="sanayeeweekly-gtranslate" lang="ps" dir="rtl">' . do_shortcode('[gtranslate]') . '</div>';
        return;
    }
    $labels = array(
        'ps'=>array('name'=>'پښتو','code'=>'PS','dir'=>'rtl'),
        'fa'=>array('name'=>'دری','code'=>'دری','dir'=>'rtl'),
        'en'=>array('name'=>'English','code'=>'EN','dir'=>'ltr'),
        'ar'=>array('name'=>'العربية','code'=>'AR','dir'=>'rtl')
    );
    $current = sanayeeweekly_current_language();
    $current_label = isset($labels[$current]) ? $labels[$current]['name'] : $labels['ps']['name'];

    if (!function_exists('pll_the_languages')) {
        echo '<details class="language-dropdown" data-language-dropdown>';
        echo '<summary class="language-trigger" aria-label="' . esc_attr(sanayeeweekly_t('ژبه وټاکئ')) . '">';
        echo sanayeeweekly_language_marker($current, isset($labels[$current]) ? $labels[$current]['code'] : 'PS');
        echo '<span class="language-current">' . esc_html($current_label) . '</span>';
        echo '<svg class="language-chevron" viewBox="0 0 16 16" width="14" height="14" aria-hidden="true"><path d="m3.5 5.75 4.5 4.5 4.5-4.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        echo '</summary><ul class="language-options">';
        foreach ($labels as $code => $item) {
            echo '<li><button type="button" class="language-choice" data-language-choice="' . esc_attr($code) . '" aria-pressed="' . ($current === $code ? 'true' : 'false') . '">';
            echo sanayeeweekly_language_marker($code, $item['code']) . '<span class="language-name">' . esc_html($item['name']) . '</span>';
            if ($current === $code) echo '<span class="language-check" aria-hidden="true">✓</span>';
            echo '</button></li>';
        }
        echo '</ul></details>';
        return;
    }

    $languages = pll_the_languages(array(
        'raw' => 1,
        'hide_if_empty' => 0,
        'hide_if_no_translation' => 0,
        'force_home' => 1
    ));
    if (!is_array($languages) || empty($languages)) return;

    $aliases = array('ps'=>'ps','pus'=>'ps','pbu'=>'ps','fa'=>'fa','prs'=>'fa','dr'=>'fa','dar'=>'fa','en'=>'en','ar'=>'ar');
    $current = sanayeeweekly_current_language();
    $current_label = isset($labels[$current]) ? $labels[$current]['name'] : 'ژبه';
    foreach ($languages as $language) {
        if (!is_array($language)) continue;
        $slug = isset($language['slug']) ? sanitize_key($language['slug']) : '';
        $normalized = isset($aliases[$slug]) ? $aliases[$slug] : $slug;
        if (!empty($language['is_current']) || !empty($language['current_lang'])) {
            if (isset($labels[$normalized])) $current_label = $labels[$normalized]['name'];
        }
    }

    echo '<details class="language-dropdown" data-language-dropdown>';
    echo '<summary class="language-trigger" aria-label="' . esc_attr(sanayeeweekly_t('ژبه وټاکئ')) . '">';
    if ($current === 'ps') echo sanayeeweekly_language_marker('ps', 'PS');
    else echo '<span class="language-symbol" aria-hidden="true">文A</span>';
    echo '<span class="language-current">' . esc_html($current_label) . '</span>';
    echo '<svg class="language-chevron" viewBox="0 0 16 16" width="14" height="14" aria-hidden="true"><path d="m3.5 5.75 4.5 4.5 4.5-4.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    echo '</summary><ul class="language-options">';

    foreach ($languages as $language) {
        if (!is_array($language) || empty($language['url']) || empty($language['slug'])) continue;
        $slug = sanitize_key($language['slug']);
        $normalized = isset($aliases[$slug]) ? $aliases[$slug] : $slug;
        $key = isset($aliases[$slug]) ? $aliases[$slug] : $slug;
        $label = isset($labels[$key]) ? $labels[$key]['name'] : (isset($language['name']) ? (string) $language['name'] : strtoupper($slug));
        $code = isset($labels[$key]) ? $labels[$key]['code'] : strtoupper($slug);
        $dir = isset($labels[$key]) ? $labels[$key]['dir'] : 'ltr';
        $is_current = !empty($language['is_current']) || !empty($language['current_lang']) || $normalized === $current;
        echo '<li><a href="' . esc_url($language['url']) . '" lang="' . esc_attr($slug) . '" dir="' . esc_attr($dir) . '"' . ($is_current ? ' class="is-current" aria-current="page"' : '') . '>';
        echo sanayeeweekly_language_marker($normalized, $code) . '<span class="language-name">' . esc_html($label) . '</span>';
        if ($is_current) echo '<span class="language-check" aria-hidden="true">✓</span>';
        echo '</a></li>';
    }
    echo '</ul></details>';
}
function sanayeeweekly_youtube_id($url) {
    return preg_match('~(?:youtube\.com/(?:watch\?.*?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', (string) $url, $m) ? $m[1] : '';
}
function sanayeeweekly_thumb_html($post_id, $size = 'large', $eager = false) {
    if (has_post_thumbnail($post_id)) return get_the_post_thumbnail($post_id, $size, array('loading'=>$eager?'eager':'lazy'));
    $attached_images = get_attached_media('image', (int) $post_id);
    if (!empty($attached_images)) {
        $first_image = reset($attached_images);
        if ($first_image && !empty($first_image->ID)) return wp_get_attachment_image($first_image->ID, $size, false, array('loading'=>$eager?'eager':'lazy'));
    }
    $logo = get_template_directory_uri() . '/assets/images/sanayeeweekly-logo.jpg';
    return '<span class="thumb-placeholder" aria-hidden="true"><img src="' . esc_url($logo) . '" alt="" loading="' . ($eager ? 'eager' : 'lazy') . '"></span>';
}
function sanayeeweekly_video_html($url) {
    $id = sanayeeweekly_youtube_id($url);
    if ($id) return '<div class="video-frame"><iframe loading="lazy" src="https://www.youtube-nocookie.com/embed/' . esc_attr($id) . '" allowfullscreen title="' . esc_attr(sanayeeweekly_t('ویډیو')) . '"></iframe></div>';
    $safe = esc_url($url);
    if ($safe && preg_match('~\.(mp4|webm)(\?.*)?$~i', $safe)) return '<video class="video-file" controls preload="metadata" src="' . $safe . '"></video>';
    return $safe ? '<p><a href="' . $safe . '">' . esc_html(sanayeeweekly_t('ویډیو وګورئ')) . '</a></p>' : '';
}
function sanayeeweekly_author_name($post_id) {
    $custom = trim((string) get_post_meta((int) $post_id, '_sanayeeweekly_author_name', true));
    if ($custom !== '') return $custom;
    $name = get_the_author_meta('display_name', (int) get_post_field('post_author', $post_id));
    return $name ? $name : '';
}
function sanayeeweekly_time_ago($post_id = null) {
    // The selected calendar applies to every published story, including older archive items.
    return sanayeeweekly_post_date($post_id);
}
function sanayeeweekly_card_media_badges($post_id) {
    $badges = array();
    $video = (string) get_post_meta($post_id, '_sanayeeweekly_video', true);
    $media_ids = get_post_meta($post_id, '_sanayeeweekly_app_media_ids', true);
    if ($video !== '') $badges[] = array('ویډیو', 'video');
    $pdf_id = absint(get_post_meta($post_id, '_sanayeeweekly_weekly_pdf_id', true));
    if ($pdf_id) $badges[] = array('PDF', 'pdf');
    if (is_array($media_ids)) {
        foreach ($media_ids as $media_id) {
            $mime = (string) get_post_mime_type(absint($media_id));
            if (strpos($mime, 'video/') === 0 && !in_array(array('ویډیو','video'), $badges, true)) $badges[] = array('ویډیو','video');
            elseif ($mime === 'application/pdf' && !in_array(array('PDF','pdf'), $badges, true)) $badges[] = array('PDF','pdf');
        }
    }
    if (!$badges && has_post_thumbnail($post_id)) $badges[] = array('انځور','image');
    if (!$badges) return '';
    $html = '<span class="card-media-badges">';
    foreach ($badges as $badge) $html .= '<span class="media-badge ' . esc_attr($badge[1]) . '">' . esc_html($badge[0]) . '</span>';
    return $html . '</span>';
}
function sanayeeweekly_render_card($post_id, $class = '', $show_cat = true) {
    $pdf_id = absint(get_post_meta($post_id, '_sanayeeweekly_weekly_pdf_id', true));
    $pdf = $pdf_id ? wp_get_attachment_url($pdf_id) : '';
    echo '<article class="card ' . esc_attr($class) . '">';
    echo '<a class="thumb" href="' . esc_url(get_permalink($post_id)) . '">' . sanayeeweekly_thumb_html($post_id, 'sanayeeweekly-card') . sanayeeweekly_card_media_badges($post_id) . '</a>';
    if ($show_cat) echo '<div class="cat">' . sanayeeweekly_post_category($post_id) . '</div>';
    echo '<h3><a href="' . esc_url(get_permalink($post_id)) . '">' . esc_html(get_the_title($post_id)) . '</a></h3>';
    echo '<small>' . esc_html(sanayeeweekly_author_name($post_id)) . ' · ' . esc_html(sanayeeweekly_time_ago($post_id)) . '</small>';
    if ($pdf) echo '<p><a class="pdf-link" href="' . esc_url($pdf) . '" download>📄 ' . esc_html(sanayeeweekly_t('د اوونیزې PDF ښکته کړئ')) . '</a></p>';
    echo '</article>';
}
function sanayeeweekly_home_meta_section($title, $meta_key, $count = 4, $meta_value = '1') {
    $args = array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>absint($count),'ignore_sticky_posts'=>true,'no_found_rows'=>true);
    if ($meta_key === '_sanayeeweekly_views') {
        $args['meta_query'] = array(array('key'=>'_sanayeeweekly_views','compare'=>'EXISTS'));
        $args['meta_key'] = '_sanayeeweekly_views';
        $args['orderby'] = 'meta_value_num';
        $args['order'] = 'DESC';
    } else {
        $args['meta_key'] = $meta_key;
        $args['meta_value'] = $meta_value;
        $args['orderby'] = 'date';
        $args['order'] = 'DESC';
    }
    $q = new WP_Query($args);
    if (!$q->have_posts() && $meta_key === '_sanayeeweekly_breaking') {
        wp_reset_postdata();
        $q = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>absint($count),'meta_key'=>'_sanayeeweekly_featured','meta_value'=>'1','ignore_sticky_posts'=>true,'no_found_rows'=>true));
    }
    if (!$q->have_posts() && $meta_key === '_sanayeeweekly_views') {
        wp_reset_postdata();
        $q = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>absint($count),'orderby'=>'comment_count','order'=>'DESC','ignore_sticky_posts'=>true,'no_found_rows'=>true));
    }
    if (!$q->have_posts()) { wp_reset_postdata(); return; }
    echo '<section class="section ranking-section"><div class="section-title"><h2>' . esc_html(sanayeeweekly_t($title)) . '</h2><span class="section-mark" aria-hidden="true">✦</span></div><div class="grid">';
    while ($q->have_posts()) { $q->the_post(); sanayeeweekly_render_card(get_the_ID()); }
    echo '</div></section>';
    wp_reset_postdata();
}
function sanayeeweekly_render_row($post_id) { sanayeeweekly_render_card($post_id, 'row-card', true); }
function sanayeeweekly_home_section($title, $slug, $count = 4, $layout = 'g3') {
    $id = sanayeeweekly_category_term_id($slug);
    if (!$id) return;
    if (function_exists('pll_get_term')) { $translated = pll_get_term($id, sanayeeweekly_current_language()); if ($translated) $id = (int)$translated; }
    $q = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>absint($count),'cat'=>$id,'ignore_sticky_posts'=>true,'no_found_rows'=>true));
    if (!$q->have_posts()) { wp_reset_postdata(); return; }
    echo '<section class="section"><div class="section-title"><h2>' . esc_html(sanayeeweekly_t($title)) . '</h2><a href="' . esc_url(sanayeeweekly_category_url($slug)) . '">' . esc_html(sanayeeweekly_t('نور وګورئ')) . ' <span aria-hidden="true">←</span></a></div><div class="grid">';
    while ($q->have_posts()) { $q->the_post(); sanayeeweekly_render_card(get_the_ID()); }
    echo '</div></section>';
    wp_reset_postdata();
}
function sanayeeweekly_render_ticker() {
    $q = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>8,'meta_key'=>'_sanayeeweekly_breaking','meta_value'=>'1','no_found_rows'=>true));
    $label = sanayeeweekly_t('بېړني خبرونه');
    if (!$q->have_posts()) { wp_reset_postdata(); $q = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>8,'no_found_rows'=>true)); $label = sanayeeweekly_t('وروستي خبرونه'); }
    if (!$q->have_posts()) { wp_reset_postdata(); return; }
    echo '<div class="ticker"><div class="wrap ticker-inner"><strong>' . esc_html($label) . '</strong><div class="ticker-track">';
    while ($q->have_posts()) { $q->the_post(); echo '<a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>'; }
    echo '</div></div></div>'; wp_reset_postdata();
}
function sanayeeweekly_social_links() {
    $keys = array('facebook_url'=>'Facebook','x_url'=>'X','youtube_url'=>'YouTube','telegram_url'=>'Telegram','instagram_url'=>'Instagram');
    $out = array();
    foreach ($keys as $key=>$label) { $url = sanayeeweekly_option($key, ''); if ($url) $out[$label] = $url; }
    return $out;
}
function sanayeeweekly_date_digits($value) {
    if (sanayeeweekly_current_language() === 'en') return (string) $value;
    return strtr((string) $value, array('0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹'));
}
function sanayeeweekly_gregorian_to_jalali($gy, $gm, $gd) {
    $gdm = array(0,31,59,90,120,151,181,212,243,273,304,334);
    $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
    $days = 355666 + 365*$gy + intdiv($gy2+3,4) - intdiv($gy2+99,100) + intdiv($gy2+399,400) + $gd + $gdm[$gm-1];
    $jy = -1595 + 33*intdiv($days,12053);
    $days %= 12053;
    $jy += 4*intdiv($days,1461);
    $days %= 1461;
    if ($days > 365) { $jy += intdiv($days-1,365); $days = ($days-1)%365; }
    if ($days < 186) { $jm = 1 + intdiv($days,31); $jd = 1 + ($days%31); }
    else { $jm = 7 + intdiv($days-186,30); $jd = 1 + (($days-186)%30); }
    return array($jy,$jm,$jd);
}
function sanayeeweekly_gregorian_jdn($year, $month, $day) {
    $a = intdiv(14-$month,12);
    $y = $year + 4800 - $a;
    $m = $month + 12*$a - 3;
    return $day + intdiv(153*$m+2,5) + 365*$y + intdiv($y,4) - intdiv($y,100) + intdiv($y,400) - 32045;
}
function sanayeeweekly_islamic_to_jdn($year, $month, $day) {
    return $day + intdiv(59*($month-1)+1,2) + 354*($year-1) + intdiv(3+11*$year,30) + 1948439;
}
function sanayeeweekly_jdn_to_islamic($jdn) {
    $year = intdiv(30*($jdn-1948440)+10646,10631);
    $new_year = sanayeeweekly_islamic_to_jdn($year,1,1);
    $month = min(12, intdiv(2*($jdn-29-$new_year)+58,59)+1);
    $day = $jdn - sanayeeweekly_islamic_to_jdn($year,$month,1) + 1;
    return array($year,$month,$day);
}
function sanayeeweekly_current_calendar() {
    $allowed = array('gregorian', 'solar', 'lunar');
    $calendar = isset($_COOKIE['sanayeeweekly_calendar']) ? sanitize_key(wp_unslash($_COOKIE['sanayeeweekly_calendar'])) : 'solar';
    return in_array($calendar, $allowed, true) ? $calendar : 'solar';
}
function sanayeeweekly_calendar_label($calendar = null) {
    $calendar = $calendar ?: sanayeeweekly_current_calendar();
    $labels = array(
        'gregorian' => sanayeeweekly_t('میلادي'),
        'solar' => sanayeeweekly_t('هجري لمریز'),
        'lunar' => sanayeeweekly_t('هجري قمري')
    );
    return isset($labels[$calendar]) ? $labels[$calendar] : $labels['solar'];
}
function sanayeeweekly_format_timestamp($timestamp, $calendar = null) {
    $timestamp = (int) $timestamp;
    if ($timestamp <= 0) return '';
    $calendar = $calendar ?: sanayeeweekly_current_calendar();

    $year = (int) wp_date('Y', $timestamp, wp_timezone());
    $month = (int) wp_date('n', $timestamp, wp_timezone());
    $day = (int) wp_date('j', $timestamp, wp_timezone());

    $gregorian_months = array(
        'ps'=>array('جنوري','فبروري','مارچ','اپرېل','مې','جون','جولای','اګست','سپټمبر','اکتوبر','نومبر','ډسمبر'),
        'fa'=>array('ژانویه','فوریه','مارس','آوریل','مه','ژوئن','ژوئیه','اوت','سپتامبر','اکتبر','نوامبر','دسامبر'),
        'en'=>array('January','February','March','April','May','June','July','August','September','October','November','December'),
        'ar'=>array('يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر')
    );
    $solar_months = array(
        'ps'=>array('حمل','ثور','جوزا','سرطان','اسد','سنبله','میزان','عقرب','قوس','جدی','دلو','حوت'),
        'fa'=>array('فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'),
        'en'=>array('Hamal','Sawr','Jawza','Saratan','Asad','Sunbula','Mizan','Aqrab','Qaws','Jadi','Dalwa','Hut'),
        'ar'=>array('حمل','ثور','جوزاء','سرطان','أسد','سنبلة','ميزان','عقرب','قوس','جدي','دلو','حوت')
    );
    $lunar_months = array(
        'ps'=>array('محرم','صفر','ربیع‌الاول','ربیع‌الثاني','جمادی‌الاولی','جمادی‌الثانیه','رجب','شعبان','رمضان','شوال','ذوالقعده','ذوالحجه'),
        'fa'=>array('محرم','صفر','ربیع‌الاول','ربیع‌الثانی','جمادی‌الاول','جمادی‌الثانی','رجب','شعبان','رمضان','شوال','ذی‌القعده','ذی‌الحجه'),
        'en'=>array('Muharram','Safar','Rabi al-Awwal','Rabi al-Thani','Jumada al-Ula','Jumada al-Thani','Rajab','Shaaban','Ramadan','Shawwal','Dhu al-Qadah','Dhu al-Hijjah'),
        'ar'=>array('محرم','صفر','ربيع الأول','ربيع الآخر','جمادى الأولى','جمادى الآخرة','رجب','شعبان','رمضان','شوال','ذو القعدة','ذو الحجة')
    );

    $language = sanayeeweekly_current_language();
    $gregorian = $gregorian_months[$language] ?? $gregorian_months['ps'];
    $solar = $solar_months[$language] ?? $solar_months['ps'];
    $lunar = $lunar_months[$language] ?? $lunar_months['ps'];

    if ($calendar === 'gregorian') {
        $out_day = $day;
        $out_month = $gregorian[$month - 1];
        $out_year = $year;
    } elseif ($calendar === 'lunar') {
        // Arithmetic Islamic calendar; local moon-sighting announcements can differ by one day.
        $islamic = sanayeeweekly_jdn_to_islamic(sanayeeweekly_gregorian_jdn($year, $month, $day));
        $out_day = $islamic[2];
        $out_month = $lunar[$islamic[1] - 1];
        $out_year = $islamic[0];
    } else {
        $jalali = sanayeeweekly_gregorian_to_jalali($year, $month, $day);
        $out_day = $jalali[2];
        $out_month = $solar[$jalali[1] - 1];
        $out_year = $jalali[0];
    }

    return sanayeeweekly_date_digits($out_day) . ' ' . $out_month . ' ' . sanayeeweekly_date_digits($out_year);
}
function sanayeeweekly_post_date($post_id = null) {
    $timestamp = get_post_time('U', true, $post_id);
    return sanayeeweekly_format_timestamp($timestamp);
}
function sanayeeweekly_hijri_date() {
    $calendar = sanayeeweekly_current_calendar();
    return '<span class="today-calendar-label">' . esc_html(sanayeeweekly_calendar_label($calendar)) . '</span> <span class="today-calendar-value">' . esc_html(sanayeeweekly_format_timestamp(time(), $calendar)) . '</span>';
}
function sanayeeweekly_calendar_switcher() {
    $current = sanayeeweekly_current_calendar();
    $options = array(
        'gregorian' => sanayeeweekly_t('میلادي'),
        'solar' => sanayeeweekly_t('هجري لمریز'),
        'lunar' => sanayeeweekly_t('هجري قمري')
    );
    echo '<details class="language-dropdown calendar-dropdown" data-calendar-dropdown>';
    echo '<summary class="language-trigger calendar-trigger" aria-label="' . esc_attr(sanayeeweekly_t('د نېټې بڼه')) . '">';
    echo '<span class="language-symbol calendar-symbol" aria-hidden="true">ت</span>';
    echo '<span class="language-current">' . esc_html(sanayeeweekly_calendar_label($current)) . '</span>';
    echo '<svg class="language-chevron" viewBox="0 0 16 16" width="14" height="14" aria-hidden="true"><path d="m3.5 5.75 4.5 4.5 4.5-4.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    echo '</summary><ul class="language-options calendar-options">';
    foreach ($options as $key => $label) {
        echo '<li><button type="button" class="calendar-choice" data-calendar-choice="' . esc_attr($key) . '" aria-pressed="' . ($current === $key ? 'true' : 'false') . '"><span class="calendar-choice-name">' . esc_html($label) . '</span>';
        if ($current === $key) echo '<span class="language-check" aria-hidden="true">✓</span>';
        echo '</button></li>';
    }
    echo '</ul></details>';
}
function sanayeeweekly_localize_comment_date($date, $format, $comment) {
    if (is_object($comment) && !empty($comment->comment_date_gmt)) {
        $timestamp = strtotime($comment->comment_date_gmt . ' GMT');
        if ($timestamp) return sanayeeweekly_format_timestamp($timestamp);
    }
    return $date;
}
add_filter('get_comment_date', 'sanayeeweekly_localize_comment_date', 20, 3);
function sanayeeweekly_news_tabs() { sanayeeweekly_home_section('ډېر لوستل شوي خبرونه', 'weekly', 4); }

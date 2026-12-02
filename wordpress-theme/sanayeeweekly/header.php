<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#123e33">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#content">منځپانګې ته لاړ شئ</a>
<div class="topbar"><div class="wrap">
  <span><?php echo esc_html(sanayeeweekly_hijri_date()); ?></span>
  <div><?php sanayeeweekly_language_switcher(); ?> <button class="theme-toggle" type="button" aria-label="د ورځې او شپې بڼه">◐</button></div>
</div></div>
<header class="site-header">
  <div class="brand"><div class="wrap brand-lockup">
    <a class="sanayeeweekly-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Sanayeeweekly"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/sanayeeweekly-logo.jpg'); ?>" alt="Sanayeeweekly" width="128" height="128"></a>
    <a class="site-name" href="<?php echo esc_url(home_url('/')); ?>">Sanayeeweekly</a>
  </div></div>
  <div class="navbar"><div class="wrap">
    <button class="burger" type="button" aria-label="مینو">☰</button>
    <nav class="main-nav" aria-label="اصلي مینو"><?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'menu_class'=>'menu','fallback_cb'=>'sanayeeweekly_fallback_menu','depth'=>2)); ?></nav>
    <div class="search-mini"><?php get_search_form(); ?></div>
  </div></div>
</header>
<?php sanayeeweekly_render_ticker(); ?>

<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#075985">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text skip-link" href="#content"><?php echo esc_html(sanayeeweekly_t('منځپانګې ته لاړ شئ')); ?></a>
<div class="topbar">
  <div class="wrap topbar-inner">
    <div class="topbar-languages topbar-selectors"><?php sanayeeweekly_language_switcher(); ?><?php sanayeeweekly_calendar_switcher(); ?></div>
    <span class="today-date"><?php echo sanayeeweekly_hijri_date(); ?></span>
    <div class="topbar-actions">
      <button class="theme-toggle" type="button" aria-label="<?php echo esc_attr(sanayeeweekly_t('د ورځې او شپې بڼه')); ?>" aria-pressed="false"><span data-theme-icon aria-hidden="true">◐</span></button>
    </div>
  </div>
</div>
<header class="site-header">
  <div class="brand">
    <div class="wrap brand-lockup">
      <a class="sanayeeweekly-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="سنایي اونیز">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/sanayeeweekly-logo.jpg'); ?>" alt="سنایي اونیز" width="110" height="110">
      </a>
      <div class="brand-copy">
        <a class="site-name" href="<?php echo esc_url(home_url('/')); ?>">سنایي اونیز</a>
        <p><?php echo esc_html(sanayeeweekly_t('د خبرونو او باوري معلوماتو خپلواکه سرچینه')); ?></p>
      </div>
    </div>
  </div>
  <div class="navbar">
    <div class="wrap nav-wrap">
      <button class="burger" type="button" aria-controls="primary-navigation" aria-expanded="false" aria-label="<?php echo esc_attr(sanayeeweekly_t('مینو پرانیستل')); ?>"><span></span><span></span><span></span></button>
      <nav class="main-nav" id="primary-navigation" aria-label="<?php echo esc_attr(sanayeeweekly_t('اصلي مینو')); ?>">
        <div class="nav-head"><strong>Sanayeeweekly</strong><button class="nav-close" type="button" aria-label="<?php echo esc_attr(sanayeeweekly_t('مینو بندول')); ?>">×</button></div>
        <?php sanayeeweekly_render_primary_menu(); ?>
        <div class="mobile-nav-tools"><?php sanayeeweekly_language_switcher(); ?><?php sanayeeweekly_calendar_switcher(); ?></div>
      </nav>
      <button class="menu-backdrop" type="button" aria-label="<?php echo esc_attr(sanayeeweekly_t('مینو بندول')); ?>" tabindex="-1"></button>
      <div class="search-mini"><?php get_search_form(); ?></div>
    </div>
  </div>
</header>
<?php sanayeeweekly_render_ticker(); ?>

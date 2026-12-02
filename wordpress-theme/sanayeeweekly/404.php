<?php
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="content" class="wrap"><div class="entry">
  <h1><?php echo esc_html(sanayeeweekly_t('پاڼه ونه موندل شوه (۴۰۴)')); ?></h1>
  <p>ښايي پته بدله شوې وي یا پاڼه حذف شوې وي.</p>
  <?php get_search_form(); ?>
  <p><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(sanayeeweekly_t('کورپاڼه')); ?></a></p>
</div></main>
<?php get_footer(); ?>

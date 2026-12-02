<?php
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="content" class="wrap">
<div class="content">
  <div class="sh"><h1><?php echo esc_html(sanayeeweekly_t('د لټون پایلې')); ?>: «<?php echo esc_html(get_search_query()); ?>»</h1></div>
  <?php if (have_posts()) : ?>
    <div class="g g4"><?php while (have_posts()) : the_post(); get_template_part('template-parts/content', 'card'); endwhile; ?></div>
    <?php the_posts_pagination(array('mid_size' => 2, 'prev_text' => esc_html(sanayeeweekly_t('مخکینی')), 'next_text' => esc_html(sanayeeweekly_t('راتلونکی')))); ?>
  <?php else : ?>
    <div class="empty-state">دا عبارت ونه موندل شو. بل عبارت وازمویئ.</div>
  <?php endif; ?>
</div>
</main>
<?php get_footer(); ?>

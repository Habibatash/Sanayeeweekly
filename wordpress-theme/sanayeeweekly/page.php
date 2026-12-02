<?php
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="content" class="wrap"><article class="entry">
  <?php while (have_posts()) : the_post(); ?>
    <h1><?php the_title(); ?></h1>
    <?php if (has_post_thumbnail()) : ?><div class="featured-image"><?php the_post_thumbnail('large'); ?></div><?php endif; ?>
    <div class="body"><?php the_content(); ?></div>
    <?php wp_link_pages(); ?>
  <?php endwhile; ?>
</article></main>
<?php get_footer(); ?>

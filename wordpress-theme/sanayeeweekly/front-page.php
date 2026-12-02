<?php
if (!defined('ABSPATH')) { exit; }
get_header();
$featured = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>5,'meta_key'=>'_sanayeeweekly_featured','meta_value'=>'1','ignore_sticky_posts'=>true));
if (!$featured->have_posts()) { wp_reset_postdata(); $featured = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>5,'ignore_sticky_posts'=>true)); }
$ids = array();
?>
<main id="content" class="wrap">
<?php if ($featured->have_posts()) : ?>
<section class="hero">
 <div class="hero-main">
 <?php while ($featured->have_posts()) : $featured->the_post(); $ids[] = get_the_ID(); ?>
 <article class="hero-story">
  <a href="<?php the_permalink(); ?>"><?php if (has_post_thumbnail()) the_post_thumbnail('large'); ?></a>
  <div class="hero-caption"><span><?php echo sanayeeweekly_post_category(); ?></span><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><small><?php echo esc_html(sanayeeweekly_time_ago()); ?></small></div>
 </article>
 <?php endwhile; wp_reset_postdata(); ?>
 </div>
 <aside class="latest"><h2>وروستي خبرونه</h2>
 <?php $latest = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>8,'post__not_in'=>$ids)); if ($latest->have_posts()) : while ($latest->have_posts()) : $latest->the_post(); ?>
 <a href="<?php the_permalink(); ?>"><?php the_title(); ?><small><?php echo esc_html(sanayeeweekly_time_ago()); ?></small></a>
 <?php endwhile; endif; wp_reset_postdata(); ?>
 </aside>
</section>
<?php else : ?><p class="empty-state">تر اوسه خبر نه دی خپور شوی.</p><?php endif; ?>
<?php
sanayeeweekly_home_section('افغانستان','afghanistan',6);
sanayeeweekly_home_section('سیمه','region',4);
sanayeeweekly_home_section('نړۍ','world',4);
sanayeeweekly_home_section('سیاست','politics',4);
sanayeeweekly_home_section('اقتصاد','economy',4);
sanayeeweekly_home_section('تبصرې او تحلیلونه','analysis',4);
sanayeeweekly_home_section('راپورونه','reports',4);
sanayeeweekly_home_section('اوونیزه','weekly',4);
sanayeeweekly_home_section('ویډیوګانې','video',4);
?>
</main>
<?php get_footer(); ?>

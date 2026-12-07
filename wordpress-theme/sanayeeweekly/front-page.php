<?php
if (!defined('ABSPATH')) { exit; }
get_header();
$featured = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>1,'meta_key'=>'_sanayeeweekly_featured','meta_value'=>'1','ignore_sticky_posts'=>true));
if (!$featured->have_posts()) { wp_reset_postdata(); $featured = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>1,'ignore_sticky_posts'=>true)); }
$featured_id = 0;
?>
<main id="content" class="wrap home-content">
<?php if ($featured->have_posts()) : ?>
<section class="hero" aria-label="<?php echo esc_attr(sanayeeweekly_t('مهم خبر')); ?>">
 <div class="hero-main">
 <?php while ($featured->have_posts()) : $featured->the_post(); $featured_id = get_the_ID(); ?>
 <article class="hero-story">
  <a class="hero-image" href="<?php the_permalink(); ?>"><?php echo sanayeeweekly_thumb_html(get_the_ID(), 'sanayeeweekly-hero', true); ?></a>
  <div class="hero-caption"><span class="hero-label"><?php echo esc_html(sanayeeweekly_t('مهم خبر')); ?></span><div class="hero-category"><?php echo sanayeeweekly_post_category(); ?></div><h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1><small><?php echo esc_html(sanayeeweekly_time_ago()); ?></small></div>
 </article>
 <?php endwhile; wp_reset_postdata(); ?>
 </div>
 <aside class="latest"><div class="section-title"><h2><?php echo esc_html(sanayeeweekly_t('وروستي خبرونه')); ?></h2></div>
 <?php $latest = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>6,'post__not_in'=>$featured_id ? array($featured_id) : array(),'ignore_sticky_posts'=>true,'no_found_rows'=>true)); if ($latest->have_posts()) : while ($latest->have_posts()) : $latest->the_post(); ?>
 <a class="latest-item" href="<?php the_permalink(); ?>"><span class="latest-thumb"><?php echo sanayeeweekly_thumb_html(get_the_ID(), 'sanayeeweekly-thumb'); ?></span><span class="latest-copy"><?php the_title(); ?><small><?php echo esc_html(sanayeeweekly_time_ago()); ?></small></span></a>
 <?php endwhile; else : ?><p class="muted"><?php echo esc_html(sanayeeweekly_t('تر اوسه خبر نه دی خپور شوی.')); ?></p><?php endif; wp_reset_postdata(); ?>
 </aside>
</section>
<?php else : ?>
<section class="welcome-panel"><span class="welcome-eyebrow">سنایي اونیز</span><h1><?php echo esc_html(sanayeeweekly_t('د خبرونو او باوري معلوماتو خپلواکه سرچینه')); ?></h1><p><?php echo esc_html(sanayeeweekly_t('تر اوسه خبر نه دی خپور شوی.')); ?></p></section>
<?php endif; ?>
<nav class="quick-categories" aria-label="<?php echo esc_attr(sanayeeweekly_t('چټک کټګورۍ')); ?>">
<?php foreach (array('afghanistan','politics','economy','security','world','society','education','weekly') as $slug) : $name = sanayeeweekly_category_name($slug); if ($name) : ?>
<a href="<?php echo esc_url(sanayeeweekly_category_url($slug)); ?>"><?php echo esc_html($name); ?><span aria-hidden="true">←</span></a>
<?php endif; endforeach; ?>
</nav>
<?php
sanayeeweekly_home_meta_section('ګرم خبرونه','_sanayeeweekly_breaking',4,'1');
sanayeeweekly_home_meta_section('ټرېنډ او ډېر لوستل شوي','_sanayeeweekly_views',4);
sanayeeweekly_home_section('افغانستان','afghanistan',6);
sanayeeweekly_home_section('سیاست','politics',4);
sanayeeweekly_home_section('سوداګرۍ او اقتصاد','economy',4);
sanayeeweekly_home_section('امنیت','security',4);
sanayeeweekly_home_section('نړۍ','world',4);
sanayeeweekly_home_section('ټولنه','society',4);
sanayeeweekly_home_section('روغتیا','health',4);
sanayeeweekly_home_section('اسلام او کلتور','culture',4);
sanayeeweekly_home_section('ښوونه او روزنه','education',4);
sanayeeweekly_home_section('سیمه','region',4);
sanayeeweekly_home_section('تبصرې او تحلیلونه','analysis',4);
sanayeeweekly_home_section('راپورونه','reports',4);
sanayeeweekly_home_section('سنایي اونیز','weekly',4);
sanayeeweekly_home_section('ویډیوګانې','video',4);
?>
</main>
<?php get_footer(); ?>

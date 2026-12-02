<?php
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="content" class="wrap">
<div class="content">
<?php while (have_posts()) : the_post(); $post_id = get_the_ID(); $video = (string) get_post_meta($post_id, '_sanayeeweekly_video', true); ?>
  <article class="entry">
    <div class="meta"><?php echo sanayeeweekly_post_category(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
    <h1><?php the_title(); ?></h1>
    <div class="article-meta">
      <span><?php echo esc_html(sanayeeweekly_t('لیکوال: ')); ?><?php echo esc_html(get_the_author()); ?></span>
      <span><?php echo esc_html(get_the_date('j F Y')); ?></span>
      <span><?php echo esc_html(sanayeeweekly_t('کتنې: ')); ?><?php echo esc_html(number_format_i18n((int) get_post_meta($post_id, '_sanayeeweekly_views', true))); ?></span>
    </div>
    <?php if ($video !== '') : ?>
      <?php echo sanayeeweekly_video_html($video); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    <?php elseif (has_post_thumbnail()) : ?>
      <div class="featured-image"><?php the_post_thumbnail('large'); ?></div>
    <?php endif; ?>
    <div class="body"><?php the_content(); ?></div>
    <?php
    $weekly_pdf_id = absint(get_post_meta($post_id, '_sanayeeweekly_weekly_pdf_id', true));
    $weekly_pdf_url = $weekly_pdf_id ? wp_get_attachment_url($weekly_pdf_id) : '';
    if ($weekly_pdf_url) :
    ?>
      <section class="weekly-pdf-download" aria-label="د اوونیزې PDF نسخه">
        <h2><?php echo esc_html(sanayeeweekly_t('د اوونیزې PDF نسخه')); ?></h2>
        <div class="weekly-actions">
          <a class="btn" href="<?php echo esc_url($weekly_pdf_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(sanayeeweekly_t('PDF ولولئ')); ?></a>
          <a class="btn btn-alt" href="<?php echo esc_url($weekly_pdf_url); ?>" download><?php echo esc_html(sanayeeweekly_t('PDF ډاونلوډ کړئ')); ?></a>
        </div>
      </section>
    <?php endif; ?>
    <?php wp_link_pages(); ?>
    <div class="article-share">
      <a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode(get_permalink()); ?>"><?php echo esc_html(sanayeeweekly_t('Facebook کې شریکول')); ?></a>
      <a target="_blank" rel="noopener noreferrer" href="https://twitter.com/intent/tweet?url=<?php echo rawurlencode(get_permalink()); ?>&amp;text=<?php echo rawurlencode(get_the_title()); ?>"><?php echo esc_html(sanayeeweekly_t('په X کې شریکول')); ?></a>
      <a target="_blank" rel="noopener noreferrer" href="https://wa.me/?text=<?php echo rawurlencode(get_the_title() . ' ' . get_permalink()); ?>"><?php echo esc_html(sanayeeweekly_t('WhatsApp')); ?></a>
      <a target="_blank" rel="noopener noreferrer" href="https://t.me/share/url?url=<?php echo rawurlencode(get_permalink()); ?>&amp;text=<?php echo rawurlencode(get_the_title()); ?>"><?php echo esc_html(sanayeeweekly_t('ټېلیګرام')); ?></a>
      <button type="button" class="copy-link" data-url="<?php echo esc_url(get_permalink()); ?>"><?php echo esc_html(sanayeeweekly_t('لینک کاپي کړئ')); ?></button>
    </div>
    <?php if (comments_open() || get_comments_number()) { comments_template(); } ?>
  </article>
  <?php
  $cats = wp_get_post_categories($post_id);
  if (!empty($cats)) :
      $related = new WP_Query(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 3, 'post__not_in' => array($post_id), 'category__in' => $cats, 'ignore_sticky_posts' => true, 'no_found_rows' => true));
      if ($related->have_posts()) : ?>
    <section class="related-posts"><div class="sh"><h3><?php echo esc_html(sanayeeweekly_t('اړوند خبرونه')); ?></h3></div>
      <div class="g g3"><?php while ($related->have_posts()) : $related->the_post(); sanayeeweekly_render_card(get_the_ID(), '', false); endwhile; ?></div>
    </section>
  <?php endif; wp_reset_postdata(); endif; ?>
<?php endwhile; ?>
</div>
</main>
<?php get_footer(); ?>

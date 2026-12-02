<?php
if (!defined('ABSPATH')) { exit; }
if (post_password_required()) { return; }
?>
<section id="comments" class="comments-area">
  <?php if (have_comments()) : ?>
    <h3>نظرونه (<?php echo esc_html(number_format_i18n(get_comments_number())); ?>)</h3>
    <ol class="comment-list"><?php wp_list_comments(array('style' => 'ol', 'short_ping' => true, 'avatar_size' => 36)); ?></ol>
    <?php the_comments_navigation(); ?>
  <?php endif; ?>
  <?php comment_form(array('title_reply' => 'خپل نظر ولیکئ', 'label_submit' => 'نظر ولېږئ')); ?>
</section>

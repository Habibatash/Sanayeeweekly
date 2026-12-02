<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="site">
  <div class="wrap">
    <div class="footer-columns">
      <div>
        <strong><?php bloginfo('name'); ?></strong>
        <?php $about = (string) sanayeeweekly_option('footer_about', get_bloginfo('description')); ?>
        <?php if ($about !== '') : ?><p><?php echo esc_html($about); ?></p><?php endif; ?>
        <?php $social = sanayeeweekly_social_links(); if (!empty($social)) : ?>
          <div class="footer-social">
            <?php foreach ($social as $label => $social_url) : ?>
              <a href="<?php echo esc_url($social_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(sanayeeweekly_t($label)); ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
      <div>
        <?php
        if (has_nav_menu('footer')) {
            wp_nav_menu(array('theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-links', 'depth' => 1));
        } else {
            $pages = get_pages(array('number' => 8, 'sort_column' => 'menu_order,post_title'));
            echo '<ul class="footer-links"><li><a href="' . esc_url(home_url('/')) . '">' . esc_html(sanayeeweekly_t('کورپاڼه')) . '</a></li>';
            foreach ($pages as $page_item) {
                echo '<li><a href="' . esc_url(get_permalink($page_item)) . '">' . esc_html(get_the_title($page_item)) . '</a></li>';
            }
            echo '</ul>';
        }
        ?>
      </div>
    </div>
    <div class="theme-credit">© <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?>. <?php echo esc_html((string) sanayeeweekly_option('footer_note', 'ټول حقوق خوندي دي.')); ?></div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

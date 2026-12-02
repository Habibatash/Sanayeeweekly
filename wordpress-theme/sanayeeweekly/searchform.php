<?php
if (!defined('ABSPATH')) { exit; }
$sanayeeweekly_search_id = 'sanayeeweekly-search-' . wp_unique_id();
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
  <label class="screen-reader-text" for="<?php echo esc_attr($sanayeeweekly_search_id); ?>"><?php echo esc_html(sanayeeweekly_t('لټون')); ?></label>
  <input id="<?php echo esc_attr($sanayeeweekly_search_id); ?>" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php echo esc_attr(sanayeeweekly_t('خبر ولټوه…')); ?>">
  <button type="submit"><?php echo esc_html(sanayeeweekly_t('لټون')); ?></button>
</form>

<?php if (!defined('ABSPATH')) { exit; } $td_search_id = 'td-search-' . wp_unique_id(); ?>
<form role="search" method="get" class="filter-row td-searchform" action="<?php echo esc_url(home_url('/')); ?>">
  <label class="screen-reader-text" for="<?php echo esc_attr($td_search_id); ?>"><?php esc_html_e('Rechercher dans le guide', 'taroudant-discovery'); ?></label>
  <input id="<?php echo esc_attr($td_search_id); ?>" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php esc_attr_e('Rechercher un lieu, une ville, une oasis…', 'taroudant-discovery'); ?>">
  <button class="button" type="submit"><?php esc_html_e('Rechercher', 'taroudant-discovery'); ?></button>
</form>

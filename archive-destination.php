<?php get_header();
$current_cat = isset($_GET['category']) ? sanitize_title(wp_unslash($_GET['category'])) : '';
$current_zone = isset($_GET['zone']) ? sanitize_title(wp_unslash($_GET['zone'])) : '';
$current_commune = isset($_GET['commune']) ? sanitize_title(wp_unslash($_GET['commune'])) : '';
$current_order = isset($_GET['orderby']) ? sanitize_key(wp_unslash($_GET['orderby'])) : '';
$is_filtered = ($current_cat || $current_zone || $current_commune || $current_order || get_search_query());
?>
<main id="main-content">
<header class="page-hero">
  <div class="wrap archive-intro">
    <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Fil d’Ariane', 'taroudant-discovery'); ?>">
      <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
      <span aria-current="page"><?php esc_html_e('Destinations', 'taroudant-discovery'); ?></span>
    </nav>
    <div class="eyebrow"><?php esc_html_e('Explorer', 'taroudant-discovery'); ?></div>
    <h1 class="page-title"><?php post_type_archive_title(); ?></h1>
    <p><?php esc_html_e('Parcourez les lieux publiés dans toute la province de Taroudant. Chaque fiche indique ses sources, sa zone géographique et son niveau de vérification.', 'taroudant-discovery'); ?></p>
  </div>
</header>

<section class="section">
  <div class="wrap">
    <div class="archive-toolbar">
      <?php echo wp_kses_post(td_category_pills($current_cat)); ?>
      <form class="filter-row archive-filters" role="search" method="get" action="<?php echo esc_url(get_post_type_archive_link('destination')); ?>">
        <label class="screen-reader-text" for="td-archive-search"><?php esc_html_e('Rechercher une destination', 'taroudant-discovery'); ?></label>
        <input id="td-archive-search" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php esc_attr_e('Rechercher un lieu, une ville, une oasis…', 'taroudant-discovery'); ?>">
        <?php if ($current_cat) : ?><input type="hidden" name="category" value="<?php echo esc_attr($current_cat); ?>"><?php endif; ?>
        <select name="zone" aria-label="<?php esc_attr_e('Zone géographique', 'taroudant-discovery'); ?>">
          <option value=""><?php esc_html_e('Toutes les zones', 'taroudant-discovery'); ?></option>
          <?php $zones = get_terms(array('taxonomy' => 'destination_zone', 'hide_empty' => true)); if (!is_wp_error($zones)) : foreach ($zones as $zone) : ?>
          <option value="<?php echo esc_attr($zone->slug); ?>" <?php selected($current_zone, $zone->slug); ?>><?php echo esc_html($zone->name); ?></option>
          <?php endforeach; endif; ?>
        </select>
        <select name="commune" aria-label="<?php esc_attr_e('Commune', 'taroudant-discovery'); ?>">
          <option value=""><?php esc_html_e('Toutes les communes', 'taroudant-discovery'); ?></option>
          <?php $communes = get_terms(array('taxonomy' => 'destination_commune', 'hide_empty' => true, 'orderby' => 'name')); if (!is_wp_error($communes)) : foreach ($communes as $commune) : ?>
          <option value="<?php echo esc_attr($commune->slug); ?>" <?php selected($current_commune, $commune->slug); ?>><?php echo esc_html($commune->name); ?></option>
          <?php endforeach; endif; ?>
        </select>
        <select name="orderby" aria-label="<?php esc_attr_e('Tri', 'taroudant-discovery'); ?>">
          <option value=""><?php esc_html_e('Tri par défaut', 'taroudant-discovery'); ?></option>
          <option value="title" <?php selected($current_order, 'title'); ?>><?php esc_html_e('A → Z', 'taroudant-discovery'); ?></option>
          <option value="recent" <?php selected($current_order, 'recent'); ?>><?php esc_html_e('Plus récentes', 'taroudant-discovery'); ?></option>
        </select>
        <button class="button" type="submit"><?php esc_html_e('Filtrer', 'taroudant-discovery'); ?></button>
        <?php if ($is_filtered) : ?><a class="button button-light" href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Réinitialiser', 'taroudant-discovery'); ?></a><?php endif; ?>
      </form>
    </div>

    <?php if (have_posts()) : ?>
      <p class="archive-count" role="status"><?php echo esc_html(sprintf(_n('%d destination trouvée', '%d destinations trouvées', (int) $wp_query->found_posts, 'taroudant-discovery'), (int) $wp_query->found_posts)); ?></p>
      <div class="destination-grid">
        <?php while (have_posts()) : the_post(); td_destination_card(); endwhile; ?>
      </div>
      <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => __('← Précédent', 'taroudant-discovery'), 'next_text' => __('Suivant →', 'taroudant-discovery'))); ?>
    <?php else : ?>
      <div class="empty-state">
        <p><?php esc_html_e('Aucune destination ne correspond à ces filtres. Essayez une autre zone, une autre catégorie ou réinitialisez la recherche.', 'taroudant-discovery'); ?></p>
        <p><a class="button" href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Voir toutes les destinations', 'taroudant-discovery'); ?></a></p>
      </div>
    <?php endif; ?>

    <div class="map-cta-band">
      <div>
        <h2><?php esc_html_e('Situer les destinations sur la carte', 'taroudant-discovery'); ?></h2>
        <p><?php esc_html_e('Filtrez par catégorie, commune ou zone et ouvrez chaque itinéraire depuis Taroudant.', 'taroudant-discovery'); ?></p>
      </div>
      <a class="button button-light" href="<?php echo esc_url(td_map_url()); ?>"><?php esc_html_e('Ouvrir la carte interactive', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>

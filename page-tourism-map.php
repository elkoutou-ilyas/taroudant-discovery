<?php /* Template Name: Tourism Map */ get_header();
$map_types = array(
    'all' => __('Tous les lieux', 'taroudant-discovery'),
    'destination' => __('Destinations', 'taroudant-discovery'),
    'stay' => __('Hébergements', 'taroudant-discovery'),
    'activity' => __('Activités', 'taroudant-discovery'),
    'heritage' => __('Patrimoine & culture', 'taroudant-discovery'),
    'nature' => __('Nature & aventure', 'taroudant-discovery'),
    'services' => __('Services & prestataires', 'taroudant-discovery'),
);
function td_map_options($taxonomies) {
    $out = array();
    foreach ((array) $taxonomies as $taxonomy) {
        $terms = get_terms(array('taxonomy' => $taxonomy, 'hide_empty' => true, 'orderby' => 'name'));
        if (is_wp_error($terms)) continue;
        foreach ($terms as $term) $out[$term->slug] = $term->name;
    }
    asort($out, SORT_NATURAL | SORT_FLAG_CASE);
    return $out;
}
$map_cats = td_map_options(array('destination_category', 'stay_category', 'activity_category'));
$map_communes = td_map_options(array('destination_commune', 'stay_commune', 'activity_commune'));
$map_zones = td_map_options(array('destination_zone', 'stay_zone', 'activity_zone'));
?>
<main id="main-content">
<header class="page-hero">
  <div class="wrap">
    <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Fil d’Ariane', 'taroudant-discovery'); ?>">
      <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
      <span aria-current="page"><?php esc_html_e('Carte touristique', 'taroudant-discovery'); ?></span>
    </nav>
    <div class="eyebrow"><?php esc_html_e('Explorer toute la province', 'taroudant-discovery'); ?></div>
    <h1 class="page-title"><?php the_title(); ?></h1>
    <p><?php esc_html_e('Une seule carte pour les destinations, les hébergements et les activités. Filtrez par type, catégorie, commune ou zone : seules les fiches disposant de coordonnées vérifiées affichent un repère. Chaque fenêtre donne le nom, une photo d’illustration, la catégorie, le lien vers la fiche et un itinéraire Google Maps.', 'taroudant-discovery'); ?></p>
    <div class="hero-actions">
      <a class="button" href="<?php echo esc_url(td_activities_url()); ?>"><?php esc_html_e('Toutes les activités', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
      <a class="button button-light" href="<?php echo esc_url(td_stays_url()); ?>"><?php esc_html_e('Tous les hébergements', 'taroudant-discovery'); ?></a>
    </div>
  </div>
</header>

<section class="section map-section">
  <div class="wrap">
    <div class="map-shell" data-td-map>
      <div class="map-toolbar">
        <div class="map-search">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
          <label class="screen-reader-text" for="td-map-search"><?php esc_html_e('Rechercher un lieu', 'taroudant-discovery'); ?></label>
          <input id="td-map-search" type="search" placeholder="<?php esc_attr_e('Rechercher un lieu, une commune…', 'taroudant-discovery'); ?>" autocomplete="off">
        </div>
        <select id="td-map-type" aria-label="<?php esc_attr_e('Type de lieu', 'taroudant-discovery'); ?>">
          <?php foreach ($map_types as $slug => $label) : ?><option value="<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></option><?php endforeach; ?>
        </select>
        <select id="td-map-category" aria-label="<?php esc_attr_e('Catégorie', 'taroudant-discovery'); ?>">
          <option value=""><?php esc_html_e('Toutes les catégories', 'taroudant-discovery'); ?></option>
          <?php foreach ($map_cats as $slug => $name) : ?><option value="<?php echo esc_attr($slug); ?>"><?php echo esc_html($name); ?></option><?php endforeach; ?>
        </select>
        <select id="td-map-commune" aria-label="<?php esc_attr_e('Commune', 'taroudant-discovery'); ?>">
          <option value=""><?php esc_html_e('Toutes les communes', 'taroudant-discovery'); ?></option>
          <?php foreach ($map_communes as $slug => $name) : ?><option value="<?php echo esc_attr($slug); ?>"><?php echo esc_html($name); ?></option><?php endforeach; ?>
        </select>
        <select id="td-map-zone" aria-label="<?php esc_attr_e('Zone géographique', 'taroudant-discovery'); ?>">
          <option value=""><?php esc_html_e('Toutes les zones', 'taroudant-discovery'); ?></option>
          <?php foreach ($map_zones as $slug => $name) : ?><option value="<?php echo esc_attr($slug); ?>"><?php echo esc_html($name); ?></option><?php endforeach; ?>
        </select>
        <button id="td-map-view" class="button button-light" type="button" aria-pressed="false"><?php esc_html_e('Afficher la liste', 'taroudant-discovery'); ?></button>
        <button id="td-map-reset" class="button button-light" type="button"><?php esc_html_e('Réinitialiser', 'taroudant-discovery'); ?></button>
      </div>

      <div class="map-layout">
        <div id="td-tourism-map" class="td-map" role="application" aria-label="<?php esc_attr_e('Carte interactive des lieux publiés dans la province de Taroudant', 'taroudant-discovery'); ?>"></div>
        <div class="map-list">
          <h3><?php esc_html_e('Lieux sur la carte', 'taroudant-discovery'); ?></h3>
          <div id="td-map-results" aria-live="polite"></div>
        </div>
      </div>

      <section class="map-carousel-section" aria-label="<?php esc_attr_e('Lieux à découvrir', 'taroudant-discovery'); ?>">
        <h3><?php esc_html_e('À découvrir', 'taroudant-discovery'); ?></h3>
        <div id="td-map-carousel" class="map-carousel"></div>
      </section>

      <p class="map-status" id="td-map-status" role="status"></p>

      <div class="map-legend">
        <span class="map-legend-item is-type" data-type="destination"><span class="cat-dot" aria-hidden="true"></span><?php esc_html_e('Destination', 'taroudant-discovery'); ?></span>
        <span class="map-legend-item is-type" data-type="stay"><span class="cat-dot" aria-hidden="true"></span><?php esc_html_e('Hébergement', 'taroudant-discovery'); ?></span>
        <span class="map-legend-item is-type" data-type="activity"><span class="cat-dot" aria-hidden="true"></span><?php esc_html_e('Activité', 'taroudant-discovery'); ?></span>
        <?php foreach ($map_cats as $slug => $name) : ?>
        <span class="map-legend-item" data-cat="<?php echo esc_attr($slug); ?>"><span class="cat-dot" aria-hidden="true"></span><?php echo esc_html($name); ?></span>
        <?php endforeach; ?>
        <span class="map-legend-credits"><?php esc_html_e('Fonds de carte : Plan © OpenStreetMap contributors · Satellite © Esri, Maxar, Earthstar Geographics · Relief © OpenTopoMap (CC-BY-SA). Limite de province indicative ; les repères proviennent uniquement des fiches WordPress publiées. Itinéraires routiers : OSRM / OpenStreetMap.', 'taroudant-discovery'); ?></span>
      </div>
    </div>

    <?php while (have_posts()) : the_post(); if (trim(get_the_content())) : ?>
    <div class="section-intro map-intro" style="margin-top:36px"><?php the_content(); ?></div>
    <?php endif; endwhile; ?>
  </div>
</section>
</main>
<?php get_footer(); ?>

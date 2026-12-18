<?php get_header(); while (have_posts()) : the_post();
$id = get_the_ID();
$permalink = get_permalink();
$lat = get_post_meta($id, 'td_latitude', true); $lng = get_post_meta($id, 'td_longitude', true);
$loc = get_post_meta($id, 'td_location_label', true); $src = get_post_meta($id, 'td_source_url', true);
$coord_src = get_post_meta($id, 'td_coordinate_source_url', true); $access = get_post_meta($id, 'td_access_note', true);
$img = td_image_or_placeholder('large');
$route = td_route_meta($id);
$gallery = td_get_gallery($id);
$zone_name = td_primary_term_name($id, 'destination_zone');
$zone_slug = td_primary_term_slug($id, 'destination_zone');
$commune_name = td_primary_term_name($id, 'destination_commune');
$cat_terms = get_the_terms($id, 'destination_category');
$cat_slug = td_primary_term_slug($id, 'destination_category');
$highlights = array_filter(array_map('trim', explode("\n", (string) get_post_meta($id, 'td_highlights', true))));
$history = get_post_meta($id, 'td_history', true); $culture = get_post_meta($id, 'td_culture', true); $on_the_way = get_post_meta($id, 'td_on_the_way', true);
$best_season = get_post_meta($id, 'td_best_season', true); $activities = get_post_meta($id, 'td_activities', true); $safety = get_post_meta($id, 'td_safety', true);
$verification = td_verification_level($id);
$photographer = get_post_meta($id, 'td_photographer', true);
$route_points = array();
if ($route['geometry']) {
    $decoded = json_decode($route['geometry'], true);
    if (isset($decoded['coordinates']) && is_array($decoded['coordinates'])) $route_points = $decoded['coordinates'];
}
$has_coords = ($lat !== '' && $lng !== '');
$directions = ($has_coords && $loc !== '') ? 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($lat . ',' . $lng) : '';
$icons = array(
    'pin' => '<path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
    'road' => '<path d="M4 20 9 4M20 20 15 4M12 6v3M12 12v3M12 18v2"/>',
    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
    'zone' => '<path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11z"/><path d="M9.5 10.5 12 8l2.5 2.5"/>',
);
$facts = array();
if ($commune_name) $facts[] = array('icon' => 'pin', 'label' => __('Commune', 'taroudant-discovery'), 'value' => $commune_name);
if (!empty($route['distance_km'])) $facts[] = array('icon' => 'road', 'label' => __('Distance depuis Taroudant', 'taroudant-discovery'), 'value' => $route['distance_km'] . ' km');
if (!empty($route['duration_min'])) $facts[] = array('icon' => 'clock', 'label' => __('Temps de trajet estimé', 'taroudant-discovery'), 'value' => td_format_duration($route['duration_min']));
if ($best_season) $facts[] = array('icon' => 'sun', 'label' => __('Meilleure saison', 'taroudant-discovery'), 'value' => wp_html_excerpt(wp_strip_all_tags($best_season), 46, '…'));
if (!$facts && $zone_name) $facts[] = array('icon' => 'zone', 'label' => __('Zone géographique', 'taroudant-discovery'), 'value' => $zone_name);
?>
<main id="main-content">
  <header class="destination-hero<?php echo $img ? ' has-image' : ''; ?>"<?php if ($img) : ?> style="--dest-image:url('<?php echo esc_url($img); ?>')"<?php endif; ?>>
    <div class="wrap destination-hero-copy">
      <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Fil d’Ariane', 'taroudant-discovery'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <a href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Destinations', 'taroudant-discovery'); ?></a>
        <?php if ($zone_name && $zone_slug) : ?><span class="sep" aria-hidden="true">/</span><a href="<?php echo esc_url(get_term_link($zone_slug, 'destination_zone')); ?>"><?php echo esc_html($zone_name); ?></a><?php endif; ?>
        <span class="sep" aria-hidden="true">/</span><span aria-current="page"><?php the_title(); ?></span>
      </nav>
      <div class="eyebrow"><?php echo esc_html($loc ?: __('Province de Taroudant', 'taroudant-discovery')); ?><?php if ($zone_name) : ?> · <?php echo esc_html($zone_name); ?><?php endif; ?></div>
      <h1><?php the_title(); ?></h1>
      <p class="lede"><?php echo esc_html(get_the_excerpt()); ?></p>
      <div class="tag-row">
        <?php if ($cat_terms && !is_wp_error($cat_terms)) : foreach ($cat_terms as $term) : ?><a class="tag" data-cat="<?php echo esc_attr($term->slug); ?>" href="<?php echo esc_url(get_term_link($term)); ?>"><span class="cat-dot" aria-hidden="true"></span><?php echo esc_html($term->name); ?></a><?php endforeach; endif; ?>
        <?php if ($zone_name && $zone_slug) : ?><a class="tag" href="<?php echo esc_url(get_term_link($zone_slug, 'destination_zone')); ?>"><?php echo esc_html($zone_name); ?></a><?php endif; ?>
        <?php echo wp_kses_post(td_verification_badge($id)); ?>
      </div>
      <div class="hero-actions">
        <?php if ($directions) : ?><a class="button" href="<?php echo esc_url($directions); ?>" target="_blank" rel="noopener"><?php esc_html_e('Ouvrir l’itinéraire', 'taroudant-discovery'); ?> ↗</a><?php endif; ?>
        <?php if ($has_coords) : ?><a class="button button-light" href="#itineraire"><?php esc_html_e('Voir sur la carte', 'taroudant-discovery'); ?></a><?php endif; ?>
        <a class="button button-light" href="<?php echo esc_url(td_map_url()); ?>"><?php esc_html_e('Carte de la province', 'taroudant-discovery'); ?></a>
      </div>
      <?php if ($facts) : ?>
      <div class="hero-facts">
        <?php foreach ($facts as $fact) : ?>
        <div class="hero-fact"><svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $icons[$fact['icon']]; ?></svg><div><small><?php echo esc_html($fact['label']); ?></small><strong><?php echo esc_html($fact['value']); ?></strong></div></div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <?php if ($img && $photographer) : ?><p class="hero-credit"><?php echo wp_kses_post(td_credit_inner($photographer, get_post_meta($id, 'td_license', true), get_post_meta($id, 'td_image_source_url', true))); ?></p><?php endif; ?>
    </div>
  </header>

  <div class="section">
    <div class="wrap content-layout">
      <article class="content-main">
        <div class="destination-story"><?php the_content(); ?></div>

        <?php if ($highlights) : ?>
        <section class="dest-block">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Points forts', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Pourquoi visiter', 'taroudant-discovery'); ?></h2></div>
          <ul class="highlight-list"><?php foreach ($highlights as $h) : ?><li><?php echo esc_html($h); ?></li><?php endforeach; ?></ul>
        </section>
        <?php endif; ?>

        <?php if ($history || $culture) : ?>
        <div class="dest-block dest-history">
          <?php if ($history) : ?><div class="block-head"><div class="eyebrow"><?php esc_html_e('Mémoire des lieux', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Histoire et patrimoine', 'taroudant-discovery'); ?></h2></div><p><?php echo esc_html($history); ?></p><?php endif; ?>
          <?php if ($culture) : ?><div class="block-head"<?php if ($history) : ?> style="margin-top:26px"<?php endif; ?>><div class="eyebrow"><?php esc_html_e('Vivre ici', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Culture, traditions et produits locaux', 'taroudant-discovery'); ?></h2></div><p><?php echo esc_html($culture); ?></p><?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($on_the_way) : ?>
        <section class="dest-block dest-on-the-way">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Itinéraire', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Sur la route', 'taroudant-discovery'); ?></h2></div>
          <p><?php echo esc_html($on_the_way); ?></p>
        </section>
        <?php endif; ?>

        <?php if ($has_coords) : ?>
        <section class="dest-block dest-map-block" id="itineraire">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Localisation', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Venir depuis Taroudant', 'taroudant-discovery'); ?></h2></div>
          <div class="detail-map-shell">
            <div class="map-route-card">
              <div>
                <strong><?php echo esc_html(sprintf(__('Taroudant → %s', 'taroudant-discovery'), get_the_title())); ?></strong>
                <small><?php echo $route['via'] ? esc_html($route['via']) : esc_html__('Tracé routier calculé sur le réseau OpenStreetMap, à titre indicatif.', 'taroudant-discovery'); ?></small>
                <div class="map-route-stats">
                  <?php if (!empty($route['distance_km'])) : ?><span><?php echo esc_html($route['distance_km']); ?> km</span><?php endif; ?>
                  <?php if (!empty($route['duration_min'])) : ?><span><?php echo esc_html(td_format_duration($route['duration_min'])); ?></span><?php endif; ?>
                  <?php if (!empty($route_points)) : ?><span class="is-route"><?php esc_html_e('Départ : centre de Taroudant', 'taroudant-discovery'); ?></span><?php endif; ?>
                </div>
              </div>
              <?php if ($directions) : ?><a class="button button-sm" href="<?php echo esc_url($directions); ?>" target="_blank" rel="noopener"><?php esc_html_e('Ouvrir l’itinéraire', 'taroudant-discovery'); ?> ↗</a><?php endif; ?>
            </div>
            <div class="detail-map td-map" data-single-lat="<?php echo esc_attr($lat); ?>" data-single-lng="<?php echo esc_attr($lng); ?>" data-single-title="<?php echo esc_attr(get_the_title()); ?>" data-single-category="<?php echo esc_attr($cat_slug); ?>" data-single-commune="<?php echo esc_attr($commune_name); ?>" data-route-points="<?php echo esc_attr(wp_json_encode($route_points)); ?>"></div>
          </div>
          <p class="coordinate-note"><?php echo esc_html($lat . ', ' . $lng); ?><?php if ($coord_src) : ?> · <a href="<?php echo esc_url($coord_src); ?>" target="_blank" rel="nofollow noopener"><?php esc_html_e('Source des coordonnées', 'taroudant-discovery'); ?> ↗</a><?php endif; ?><?php if ($directions) : ?> · <a href="<?php echo esc_url($directions); ?>" target="_blank" rel="noopener"><?php esc_html_e('Itinéraire Google Maps', 'taroudant-discovery'); ?> ↗</a> · <a href="<?php echo esc_url(td_gmaps_place_url($lat, $lng)); ?>" target="_blank" rel="noopener"><?php esc_html_e('Voir le lieu sur Google Maps', 'taroudant-discovery'); ?> ↗</a><?php endif; ?><?php if (!empty($route['distance_km'])) : ?> · <?php esc_html_e('Distance et durée routières calculées depuis le centre de Taroudant (OSRM, OpenStreetMap). Le dernier tronçon peut nécessiter une marche ou une piste ; vérifiez sur place.', 'taroudant-discovery'); ?><?php endif; ?></p>
        </section>
        <?php endif; ?>

        <section class="dest-block practical-info">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Préparer la visite', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Informations pratiques', 'taroudant-discovery'); ?></h2></div>
          <dl class="destination-facts">
            <?php if ($commune_name) : ?><dt><?php esc_html_e('Commune', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($commune_name); ?></dd><?php endif; ?>
            <?php if ($zone_name) : ?><dt><?php esc_html_e('Zone géographique', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($zone_name); ?></dd><?php endif; ?>
            <?php if ($loc) : ?><dt><?php esc_html_e('Lieu', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($loc); ?></dd><?php endif; ?>
            <?php if (!empty($route['distance_km'])) : ?><dt><?php esc_html_e('Distance depuis Taroudant', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($route['distance_km']); ?> km</dd><?php endif; ?>
            <?php if (!empty($route['duration_min'])) : ?><dt><?php esc_html_e('Temps de trajet estimé', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html(td_format_duration($route['duration_min'])); ?></dd><?php endif; ?>
            <?php if (!empty($route['via'])) : ?><dt><?php esc_html_e('Axes principaux', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($route['via']); ?></dd><?php endif; ?>
            <?php if ($best_season) : ?><dt><?php esc_html_e('Meilleure saison', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($best_season); ?></dd><?php endif; ?>
            <?php if ($activities) : ?><dt><?php esc_html_e('Activités', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($activities); ?></dd><?php endif; ?>
            <?php echo wp_kses_post(td_destination_extra_fact_rows($id)); ?>
          </dl>
        </section>

        <?php if ($access) : ?><aside class="access-callout"><strong><?php esc_html_e('Accès et conseils', 'taroudant-discovery'); ?></strong><p><?php echo esc_html($access); ?></p></aside><?php endif; ?>
        <?php if ($safety) : ?><aside class="access-callout safety-callout"><strong><?php esc_html_e('Sécurité et respect des lieux', 'taroudant-discovery'); ?></strong><p><?php echo esc_html($safety); ?></p></aside><?php endif; ?>

        <section class="dest-block dest-directory-block">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Composer un séjour', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Dormir et faire autour', 'taroudant-discovery'); ?></h2></div>
          <div class="directory-nearby">
            <div>
              <h3><?php esc_html_e('Hébergements proches', 'taroudant-discovery'); ?></h3>
              <?php echo wp_kses_post(td_nearby_directory_list($id, 'stay', 3, 70)); ?>
              <a class="text-link" href="<?php echo esc_url(add_query_arg('zone', td_primary_term_slug($id, 'destination_zone'), td_stays_url())); ?>"><?php esc_html_e('Voir les hébergements de la région', 'taroudant-discovery'); ?> →</a>
            </div>
            <div>
              <h3><?php esc_html_e('Activités proches', 'taroudant-discovery'); ?></h3>
              <?php echo wp_kses_post(td_nearby_directory_list($id, 'activity', 3, 70)); ?>
              <a class="text-link" href="<?php echo esc_url(add_query_arg('zone', td_primary_term_slug($id, 'destination_zone'), td_activities_url())); ?>"><?php esc_html_e('Voir les activités de la région', 'taroudant-discovery'); ?> →</a>
            </div>
          </div>
          <p class="coordinate-note"><?php esc_html_e('Ces suggestions sont classées à vol d’oiseau autour de ce lieu. Combinez-les avec les itinéraires routiers ci-dessus et les distances réelles affichées sur chaque fiche ; aucun trajet n’est garanti.', 'taroudant-discovery'); ?></p>
        </section>

        <?php if ($gallery) : ?>
        <section class="dest-block dest-gallery">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('En images', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Galerie photographique', 'taroudant-discovery'); ?></h2></div>
          <div class="gallery-grid">
            <?php foreach ($gallery as $g) : ?>
            <figure class="gallery-item">
              <a href="<?php echo esc_url($g['url']); ?>" aria-label="<?php echo esc_attr(sprintf(__('Agrandir : %s', 'taroudant-discovery'), $g['caption'] ?? get_the_title())); ?>"><img src="<?php echo esc_url($g['url']); ?>" alt="<?php echo esc_attr($g['caption'] ?? get_the_title()); ?>" loading="lazy"></a>
              <figcaption><?php if (!empty($g['period'])) : ?><span class="gallery-period"><?php echo esc_html($g['period']); ?></span><?php endif; ?><?php echo wp_kses_post(td_credit_inner($g['author'] ?? '', $g['license'] ?? '', $g['source'] ?? '')); ?><?php if (!empty($g['caption'])) : ?><span class="gallery-caption"><?php echo esc_html($g['caption']); ?></span><?php endif; ?></figcaption>
            </figure>
            <?php endforeach; ?>
          </div>
        </section>
        <?php endif; ?>

        <?php if ($src || $coord_src || $photographer) : ?>
        <section class="dest-block dest-sources">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Transparence', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Sources et crédits', 'taroudant-discovery'); ?></h2></div>
          <ul class="source-list">
            <?php if ($src) : ?><li><?php esc_html_e('Source des informations', 'taroudant-discovery'); ?> : <a href="<?php echo esc_url($src); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html(parse_url($src, PHP_URL_HOST)); ?> ↗</a></li><?php endif; ?>
            <?php if ($coord_src) : ?><li><?php esc_html_e('Source des coordonnées', 'taroudant-discovery'); ?> : <a href="<?php echo esc_url($coord_src); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html(parse_url($coord_src, PHP_URL_HOST)); ?> ↗</a></li><?php endif; ?>
            <?php if ($img && get_post_meta($id, 'td_image_source_url', true)) : ?><li><?php esc_html_e('Crédit photo principal', 'taroudant-discovery'); ?> : <?php echo wp_kses_post(td_credit_inner($photographer, get_post_meta($id, 'td_license', true), get_post_meta($id, 'td_image_source_url', true))); ?></li><?php endif; ?>
            <li><?php echo wp_kses_post(td_verification_badge($id)); ?> — <?php esc_html_e('Vérifié le', 'taroudant-discovery'); ?> <?php echo esc_html(get_post_meta($id, 'td_verified_on', true)); ?></li>
          </ul>
          <?php if ($verification !== 'verified') : ?><p class="coordinate-note"><?php esc_html_e('Certaines informations de cette fiche proviennent de sources secondaires ou restent à confirmer localement.', 'taroudant-discovery'); ?></p><?php endif; ?>
        </section>
        <?php endif; ?>
      </article>

      <aside class="destination-sidebar">
        <div class="sidebar-sticky">
          <div class="sidebar-card share-card">
            <div class="eyebrow"><?php esc_html_e('Partager', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Faire découvrir ce lieu', 'taroudant-discovery'); ?></h2>
            <div class="share-row">
              <button type="button" class="share-btn" data-copy-url="<?php echo esc_attr($permalink); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M10.6 13.4a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1.5 1.5"/><path d="M13.4 10.6a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1.5-1.5"/></svg><?php esc_html_e('Copier le lien', 'taroudant-discovery'); ?></button>
              <a class="share-btn" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode($permalink); ?>" target="_blank" rel="noopener nofollow"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.7c0-.9.3-1.6 1.6-1.6h1.7V4.2c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.4V14h2.7v8h3.4z"/></svg>Facebook</a>
              <a class="share-btn" href="https://wa.me/?text=<?php echo rawurlencode(get_the_title() . ' — ' . $permalink); ?>" target="_blank" rel="noopener nofollow"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.6 0-3.1-.4-4.4-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.1-.7l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.3-.9.9-.9 2.1s.9 2.5 1 2.6c.1.2 1.8 2.8 4.4 3.9 1.6.7 2.3.8 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.2-.2-.4-.3z"/></svg>WhatsApp</a>
            </div>
          </div>

          <?php
          $commune_ids = wp_get_post_terms($id, 'destination_commune', array('fields' => 'ids'));
          if (!is_wp_error($commune_ids) && $commune_ids) :
              $related = new WP_Query(array('post_type' => 'destination', 'post_status' => 'publish', 'posts_per_page' => 4, 'post__not_in' => array($id), 'no_found_rows' => true, 'tax_query' => array(array('taxonomy' => 'destination_commune', 'field' => 'term_id', 'terms' => $commune_ids))));
              ?>
          <div class="sidebar-card">
            <div class="eyebrow"><?php esc_html_e('Même commune', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Continuer à explorer', 'taroudant-discovery'); ?></h2>
            <?php if ($related->have_posts()) : ?>
            <ul class="nearby-list">
              <?php while ($related->have_posts()) : $related->the_post(); $rthumb = td_image_for(get_the_ID(), 'thumbnail'); $rcat = td_primary_term_name(get_the_ID(), 'destination_category'); ?>
              <li><a class="nearby-item" href="<?php the_permalink(); ?>"><?php if ($rthumb) : ?><img class="nearby-thumb" src="<?php echo esc_url($rthumb); ?>" alt="" loading="lazy"><?php else : ?><span class="nearby-thumb placeholder" aria-hidden="true"><?php echo esc_html(mb_substr(get_the_title(), 0, 1)); ?></span><?php endif; ?><span class="nearby-copy"><strong><?php the_title(); ?></strong><small><?php echo esc_html($rcat ?: get_the_excerpt()); ?></small></span></a></li>
              <?php endwhile; wp_reset_postdata(); ?>
            </ul>
            <?php else : ?><p><?php esc_html_e('D’autres lieux de cette commune apparaîtront à mesure que l’annuaire s’enrichit.', 'taroudant-discovery'); ?></p><?php endif; ?>
            <a class="text-link" href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Voir toutes les destinations', 'taroudant-discovery'); ?> →</a>
          </div>
          <?php endif; ?>

          <?php $nearby = td_nearby_with_distance($id, 5, 60); if ($nearby) : ?>
          <div class="sidebar-card">
            <div class="eyebrow"><?php esc_html_e('À proximité', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Lieux proches à combiner', 'taroudant-discovery'); ?></h2>
            <ul class="nearby-list">
              <?php foreach ($nearby as $item) : $nthumb = td_image_for($item['id'], 'thumbnail'); $ncat = td_primary_term_name($item['id'], 'destination_category'); ?>
              <li><a class="nearby-item" href="<?php echo esc_url(get_permalink($item['id'])); ?>"><?php if ($nthumb) : ?><img class="nearby-thumb" src="<?php echo esc_url($nthumb); ?>" alt="" loading="lazy"><?php else : ?><span class="nearby-thumb placeholder" aria-hidden="true"><?php echo esc_html(mb_substr(get_the_title($item['id']), 0, 1)); ?></span><?php endif; ?><span class="nearby-copy"><strong><?php echo esc_html(get_the_title($item['id'])); ?></strong><small><?php echo esc_html(($ncat ? $ncat . ' · ' : '') . sprintf(__('à %d km à vol d’oiseau', 'taroudant-discovery'), (int) round($item['distance']))); ?></small></span></a></li>
              <?php endforeach; ?>
            </ul>
            <p class="coordinate-note"><?php esc_html_e('Sélection par distance à vol d’oiseau. Les routes réelles et temps de trajet peuvent différer ; vérifiez sur la carte et auprès des conseils locaux.', 'taroudant-discovery'); ?></p>
          </div>
          <?php endif; ?>

          <?php if ($zone_name && $zone_slug) : ?>
          <div class="sidebar-card">
            <div class="eyebrow"><?php esc_html_e('Même zone', 'taroudant-discovery'); ?></div>
            <h2><?php echo esc_html($zone_name); ?></h2>
            <p><?php esc_html_e('Explorez les autres destinations de ce secteur géographique.', 'taroudant-discovery'); ?></p>
            <a class="text-link" href="<?php echo esc_url(get_term_link($zone_slug, 'destination_zone')); ?>"><?php esc_html_e('Explorer cette zone', 'taroudant-discovery'); ?> →</a>
          </div>
          <?php endif; ?>

          <div class="sidebar-card contact-card">
            <div class="eyebrow"><?php esc_html_e('Besoin d’un conseil ?', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Écrire à la rédaction', 'taroudant-discovery'); ?></h2>
            <p><?php esc_html_e('Une question sur l’accès, une information à corriger ou un souhait d’itinéraire ? Envoyez un message, nous examinerons la demande.', 'taroudant-discovery'); ?></p>
            <a class="button button-sm" href="<?php echo esc_url(td_contact_url()); ?>"><?php esc_html_e('Nous contacter', 'taroudant-discovery'); ?></a>
          </div>

          <div class="sidebar-card source-reminder">
            <strong><?php esc_html_e('Avant de partir', 'taroudant-discovery'); ?></strong>
            <p><?php esc_html_e('Vérifiez l’accès actuel, la météo et les conseils locaux. Les routes et conditions peuvent changer.', 'taroudant-discovery'); ?></p>
            <p><a href="<?php echo esc_url(td_suggest_url()); ?>"><?php esc_html_e('Proposer une correction ou un lieu', 'taroudant-discovery'); ?> →</a></p>
          </div>
        </div>
      </aside>
    </div>
  </div>
</main>
<?php
$schema = array(
    '@context' => 'https://schema.org', '@type' => 'TouristAttraction', 'name' => get_the_title(),
    'description' => wp_strip_all_tags(get_the_excerpt()), 'url' => $permalink,
    'address' => array('@type' => 'PostalAddress', 'addressLocality' => $commune_name, 'addressRegion' => 'Souss-Massa', 'addressCountry' => 'MA'),
);
if ($has_coords) $schema['geo'] = array('@type' => 'GeoCoordinates', 'latitude' => (float) $lat, 'longitude' => (float) $lng);
if ($img) $schema['image'] = $img;
echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
endwhile; get_footer(); ?>

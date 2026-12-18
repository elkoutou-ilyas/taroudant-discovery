<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Accommodation & activity directory helpers.
 * Content is stored with the existing WordPress post types (td_stay, td_activity)
 * so everything stays editable in the admin and nothing is hardcoded in templates.
 */

function td_stay_categories() {
    return array(
        'hotel' => array('label' => __('Hôtel', 'taroudant-discovery'), 'desc' => __('Hôtels classiques et établissements urbains.', 'taroudant-discovery')),
        'riad' => array('label' => __('Riad', 'taroudant-discovery'), 'desc' => __('Maisons traditionnelles à patio, souvent dans la médina.', 'taroudant-discovery')),
        'maison-hotes' => array('label' => __('Maison d’hôtes', 'taroudant-discovery'), 'desc' => __('Chambres chez l’habitant ou petites maisons familiales.', 'taroudant-discovery')),
        'gite-rural' => array('label' => __('Gîte rural', 'taroudant-discovery'), 'desc' => __('Hébergement rural, ferme ou gîte d’étape.', 'taroudant-discovery')),
        'auberge' => array('label' => __('Auberge', 'taroudant-discovery'), 'desc' => __('Auberges simples, souvent en montagne ou sur la route.', 'taroudant-discovery')),
        'residence' => array('label' => __('Résidence touristique', 'taroudant-discovery'), 'desc' => __('Appartements ou résidences avec services.', 'taroudant-discovery')),
        'refuge' => array('label' => __('Refuge / gîte d’étape', 'taroudant-discovery'), 'desc' => __('Refuges de montagne et gîtes d’étape pour randonneurs.', 'taroudant-discovery')),
        'ecolodge' => array('label' => __('Écolodge', 'taroudant-discovery'), 'desc' => __('Hébergements à vocation nature et responsable.', 'taroudant-discovery')),
        'camping' => array('label' => __('Camping', 'taroudant-discovery'), 'desc' => __('Campings, bivouacs et hébergements de plein air.', 'taroudant-discovery')),
    );
}

function td_activity_categories() {
    return array(
        'nature' => array('label' => __('Nature', 'taroudant-discovery'), 'desc' => __('Paysages, oasis, lacs et observation de la nature.', 'taroudant-discovery')),
        'aventure' => array('label' => __('Aventure', 'taroudant-discovery'), 'desc' => __('Trek, cols, itinéraires sportifs et grands espaces.', 'taroudant-discovery')),
        'culture' => array('label' => __('Culture', 'taroudant-discovery'), 'desc' => __('Rencontres, savoir-faire et vie locale.', 'taroudant-discovery')),
        'patrimoine' => array('label' => __('Patrimoine', 'taroudant-discovery'), 'desc' => __('Monuments, médinas, kasbahs et sites archéologiques.', 'taroudant-discovery')),
        'gastronomie' => array('label' => __('Gastronomie', 'taroudant-discovery'), 'desc' => __('Produits du terroir, safran, marchés et cuisine locale.', 'taroudant-discovery')),
        'experiences-locales' => array('label' => __('Expériences locales', 'taroudant-discovery'), 'desc' => __('Artisanat, coopératives et immersion dans les villages.', 'taroudant-discovery')),
        'sports' => array('label' => __('Sports', 'taroudant-discovery'), 'desc' => __('Randonnée sportive, vélo, activités de plein air.', 'taroudant-discovery')),
        'famille' => array('label' => __('Famille', 'taroudant-discovery'), 'desc' => __('Sorties faciles à partager en famille.', 'taroudant-discovery')),
    );
}

/** Geographic zones, aligned with the destination zones already used on the site. */
function td_directory_zones() {
    return function_exists('td_tourism_zones') ? td_tourism_zones() : array();
}

function td_stays_url() {
    return get_post_type_archive_link('td_stay') ?: home_url('/accommodation/');
}
function td_activities_url() {
    return get_post_type_archive_link('td_activity') ?: home_url('/activities/');
}
function td_stay_details($post_id) {
    return array(
        'address' => get_post_meta($post_id, 'td_address', true),
        'phone' => get_post_meta($post_id, 'td_phone', true),
        'website' => get_post_meta($post_id, 'td_website', true) ?: get_post_meta($post_id, 'td_booking_url', true),
        'email' => get_post_meta($post_id, 'td_contact_email', true),
        'booking' => get_post_meta($post_id, 'td_booking_url', true),
        'services' => get_post_meta($post_id, 'td_services', true),
        'price_note' => get_post_meta($post_id, 'td_price_note', true),
        'checkin' => get_post_meta($post_id, 'td_checkin_note', true),
        'accessibility' => get_post_meta($post_id, 'td_accessibility', true),
    );
}
function td_activity_details($post_id) {
    return array(
        'mode' => get_post_meta($post_id, 'td_activity_mode', true) ?: 'independent',
        'duration' => get_post_meta($post_id, 'td_duration', true),
        'requirements' => get_post_meta($post_id, 'td_requirements', true),
        'provider' => get_post_meta($post_id, 'td_provider', true),
        'provider_url' => get_post_meta($post_id, 'td_provider_url', true),
        'accessibility' => get_post_meta($post_id, 'td_accessibility', true),
    );
}

/** Split a "services" or "requirements" textarea into a clean list. */
function td_split_list($value) {
    $parts = preg_split('/[\r\n,;]+/', (string) $value);
    return array_values(array_filter(array_map('trim', (array) $parts), function ($v) { return $v !== ''; }));
}

/** Latitude / longitude pair or null when one of them is missing. */
function td_coords($post_id) {
    $lat = get_post_meta($post_id, 'td_latitude', true);
    $lng = get_post_meta($post_id, 'td_longitude', true);
    if ($lat === '' || $lng === '') return null;
    if (abs((float) $lat) > 90 || abs((float) $lng) > 180) return null;
    return array((float) $lat, (float) $lng);
}

function td_gmaps_directions_url($lat, $lng) {
    if ($lat === '' || $lng === '') return '';
    return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($lat . ',' . $lng) . '&travelmode=driving';
}
function td_gmaps_place_url($lat, $lng) {
    if ($lat === '' || $lng === '') return '';
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($lat . ',' . $lng);
}
function td_gmaps_search_url($query) {
    $query = trim((string) $query);
    if ($query === '') return '';
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($query);
}

/** Google Maps link for a record: exact pin when coordinates exist, name search otherwise. */
function td_record_maps_url($post_id, $locality = '') {
    $coords = td_coords($post_id);
    if ($coords) return td_gmaps_place_url($coords[0], $coords[1]);
    $q = get_the_title($post_id);
    if ($locality) $q .= ', ' . $locality;
    if ($q) $q .= ', Maroc';
    return td_gmaps_search_url($q);
}

/** Generic nearby search across post types, sorted by straight-line distance. */
function td_nearby_posts($post_id, $post_types = array('td_stay', 'td_activity'), $limit = 4, $radius_km = 60, $exclude = array()) {
    $origin = td_coords($post_id);
    if (!$origin) return array();
    $post_types = (array) $post_types;
    $query = new WP_Query(array(
        'post_type' => $post_types, 'post_status' => 'publish', 'posts_per_page' => 400,
        'post__not_in' => array_merge(array((int) $post_id), array_map('intval', (array) $exclude)),
        'no_found_rows' => true, 'fields' => 'ids', 'orderby' => 'title', 'order' => 'ASC',
    ));
    $found = array();
    foreach ($query->posts as $candidate) {
        $other = td_coords($candidate);
        if (!$other) continue;
        $distance = td_distance_km($origin[0], $origin[1], $other[0], $other[1]);
        if ($distance <= $radius_km) $found[$candidate] = $distance;
    }
    asort($found, SORT_NUMERIC);
    $out = array();
    foreach (array_slice($found, 0, $limit, true) as $id => $distance) {
        $out[] = array('id' => (int) $id, 'distance' => $distance);
    }
    return $out;
}

/** Destination IDs linked by editors (td_related_destinations), or nearest destinations. */
function td_related_destinations($post_id, $limit = 4) {
    $slugs = td_split_list(get_post_meta($post_id, 'td_related_destinations', true));
    $ids = array();
    foreach ($slugs as $slug) {
        $found = get_page_by_path($slug, OBJECT, 'destination');
        if ($found && $found->post_status === 'publish') $ids[] = (int) $found->ID;
    }
    if ($ids) return array_slice($ids, 0, $limit);
    $nearby = td_nearby_posts($post_id, array('destination'), $limit, 90);
    return array_map(function ($n) { return $n['id']; }, $nearby);
}

/** Small inline icon set shared by directory templates. */
function td_icon($name, $class = '') {
    $paths = array(
        'bed' => '<path d="M3 18v-7a2 2 0 0 1 2-2h9a3 3 0 0 1 3 3v1h3a1 1 0 0 1 1 1v4"/><path d="M3 18h18M6 9V6h6v3"/>',
        'bike' => '<circle cx="6" cy="17" r="3.2"/><circle cx="18" cy="17" r="3.2"/><path d="M6 17l4-7h5l3 7M9 6h3M13 10l2-4h3"/>',
        'pin' => '<path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'phone' => '<path d="M4 5a2 2 0 0 1 2-2h2l2 5-2 1.5a12 12 0 0 0 6 6L16 13l5 2v2a2 2 0 0 1-2 2A16 16 0 0 1 4 5z"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18a14 14 0 0 1 0-18z"/>',
        'route' => '<path d="M4 20 9 4M20 20 15 4M12 6v3M12 12v3M12 18v2"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'ticket' => '<path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2 2 2 0 0 0 0 4 2 2 0 0 1-2 2H5a2 2 0 0 1-2-2 2 2 0 0 0 0-4z"/><path d="M13 7v10"/>',
        'shield' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="m9 12 2 2 4-4"/>',
        'map' => '<path d="m9 4-6 3v13l6-3 6 3 6-3V4l-6 3-6-3z"/><path d="M9 4v13M15 7v13"/>',
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    );
    if (!isset($paths[$name])) return '';
    return '<svg class="td-icon ' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[$name] . '</svg>';
}

/** Accommodation card, mirrors the destination card markup for visual consistency. */
function td_stay_card() {
    $post_id = get_the_ID();
    $img = td_image_or_placeholder('medium_large');
    $cat = td_primary_term_name($post_id, 'stay_category');
    $cat_slug = td_primary_term_slug($post_id, 'stay_category');
    $zone = td_primary_term_name($post_id, 'stay_zone');
    $locality = get_post_meta($post_id, 'td_location_label', true);
    $level = td_verification_level($post_id);
    $details = td_stay_details($post_id);
    $services = array_slice(td_split_list($details['services']), 0, 3);
    $author = get_post_meta($post_id, 'td_photographer', true);
    $alt = get_the_title();
    ?>
<article class="destination-card stay-card" data-cat="<?php echo esc_attr($cat_slug ?: 'hotel'); ?>">
  <div class="card-media">
    <a class="card-media-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
      <?php if ($img) : ?><img class="card-image" src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($alt); ?>" loading="lazy"><?php else : ?><span class="card-image card-placeholder"><span><?php echo esc_html(wp_trim_words(get_the_title(), 3, '')); ?></span><small><?php esc_html_e('Photo à venir', 'taroudant-discovery'); ?></small></span><?php endif; ?>
    </a>
    <div class="card-badges">
      <?php if ($cat) : ?><span class="card-badge is-stay"><?php echo esc_html($cat); ?></span><?php endif; ?>
      <span class="card-badge is-type"><?php esc_html_e('Hébergement', 'taroudant-discovery'); ?></span>
    </div>
    <?php if ($img && $author) : ?><span class="card-credit">© <?php echo esc_html(wp_html_excerpt($author, 24, '…')); ?></span><?php endif; ?>
  </div>
  <div class="card-body">
    <div class="card-meta"><?php echo esc_html($locality ?: ($zone ?: __('Province de Taroudant', 'taroudant-discovery'))); ?></div>
    <h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <p class="card-excerpt"><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(wp_strip_all_tags(get_the_content()), 26)); ?></p>
    <?php if ($services) : ?>
    <ul class="card-chips" aria-label="<?php esc_attr_e('Services indiqués', 'taroudant-discovery'); ?>">
      <?php foreach ($services as $service) : ?><li><?php echo esc_html($service); ?></li><?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <div class="card-footer">
      <span class="card-verify is-<?php echo esc_attr($level); ?>"><?php echo esc_html(td_verification_short_label($post_id)); ?></span>
      <span class="card-more" aria-hidden="true"><?php esc_html_e('Voir la fiche', 'taroudant-discovery'); ?> <?php echo td_icon('arrow'); ?></span>
    </div>
  </div>
</article>
<?php }

/** Activity card. */
function td_activity_card() {
    $post_id = get_the_ID();
    $img = td_image_or_placeholder('medium_large');
    $cat = td_primary_term_name($post_id, 'activity_category');
    $cat_slug = td_primary_term_slug($post_id, 'activity_category');
    $zone = td_primary_term_name($post_id, 'activity_zone');
    $locality = get_post_meta($post_id, 'td_location_label', true);
    $level = td_verification_level($post_id);
    $details = td_activity_details($post_id);
    $author = get_post_meta($post_id, 'td_photographer', true);
    ?>
<article class="destination-card activity-card" data-cat="<?php echo esc_attr($cat_slug ?: 'nature'); ?>">
  <div class="card-media">
    <a class="card-media-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
      <?php if ($img) : ?><img class="card-image" src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy"><?php else : ?><span class="card-image card-placeholder"><span><?php echo esc_html(wp_trim_words(get_the_title(), 3, '')); ?></span><small><?php esc_html_e('Photo à venir', 'taroudant-discovery'); ?></small></span><?php endif; ?>
    </a>
    <div class="card-badges">
      <?php if ($cat) : ?><span class="card-badge is-activity"><?php echo esc_html($cat); ?></span><?php endif; ?>
      <?php if ($details['mode'] === 'provider' && $details['provider']) : ?><span class="card-badge is-type"><?php esc_html_e('Avec prestataire', 'taroudant-discovery'); ?></span><?php else : ?><span class="card-badge is-type"><?php esc_html_e('En autonomie', 'taroudant-discovery'); ?></span><?php endif; ?>
    </div>
    <?php if ($img && $author) : ?><span class="card-credit">© <?php echo esc_html(wp_html_excerpt($author, 24, '…')); ?></span><?php endif; ?>
  </div>
  <div class="card-body">
    <div class="card-meta"><?php echo esc_html($locality ?: ($zone ?: __('Province de Taroudant', 'taroudant-discovery'))); ?></div>
    <h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <p class="card-excerpt"><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(wp_strip_all_tags(get_the_content()), 26)); ?></p>
    <?php if (!empty($details['duration'])) : ?>
    <p class="card-fact"><?php echo td_icon('clock'); ?><?php echo esc_html($details['duration']); ?></p>
    <?php endif; ?>
    <div class="card-footer">
      <span class="card-verify is-<?php echo esc_attr($level); ?>"><?php echo esc_html(td_verification_short_label($post_id)); ?></span>
      <span class="card-more" aria-hidden="true"><?php esc_html_e('Découvrir', 'taroudant-discovery'); ?> <?php echo td_icon('arrow'); ?></span>
    </div>
  </div>
</article>
<?php }

/** Category pills for stay / activity archives. */
function td_directory_pills($type, $current = '') {
    if ($type === 'stay') {
        $taxonomy = 'stay_category'; $archive = td_stays_url(); $all = __('Toutes', 'taroudant-discovery');
        $total = (int) wp_count_posts('td_stay')->publish;
    } else {
        $taxonomy = 'activity_category'; $archive = td_activities_url(); $all = __('Toutes', 'taroudant-discovery');
        $total = (int) wp_count_posts('td_activity')->publish;
    }
    $cats = get_terms(array('taxonomy' => $taxonomy, 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC'));
    if (is_wp_error($cats) || !$cats) return '';
    $out = '<nav class="category-pills" aria-label="' . esc_attr__('Filtrer par catégorie', 'taroudant-discovery') . '">';
    $out .= '<a class="pill' . ($current === '' ? ' is-active' : '') . '" href="' . esc_url($archive) . '">' . esc_html($all) . '<span class="pill-count">' . $total . '</span></a>';
    foreach ($cats as $cat) {
        $active = $current === $cat->slug ? ' is-active' : '';
        $out .= '<a class="pill' . $active . '" data-cat="' . esc_attr($cat->slug) . '" href="' . esc_url(add_query_arg('category', $cat->slug, $archive)) . '"><span class="pill-dot" aria-hidden="true"></span>' . esc_html($cat->name) . '<span class="pill-count">' . (int) $cat->count . '</span></a>';
    }
    return $out . '</nav>';
}

/** Accessible search + category + zone filter form used on both archives. */
function td_directory_filters($type) {
    if ($type === 'stay') {
        $taxonomy = 'stay_category'; $zone_tax = 'stay_zone'; $archive = td_stays_url();
        $search_label = __('Rechercher un hébergement, une localité…', 'taroudant-discovery');
    } else {
        $taxonomy = 'activity_category'; $zone_tax = 'activity_zone'; $archive = td_activities_url();
        $search_label = __('Rechercher une activité, un lieu…', 'taroudant-discovery');
    }
    $current_search = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
    $current_cat = isset($_GET['category']) ? sanitize_title(wp_unslash($_GET['category'])) : '';
    $current_zone = isset($_GET['zone']) ? sanitize_title(wp_unslash($_GET['zone'])) : '';
    $cats = get_terms(array('taxonomy' => $taxonomy, 'hide_empty' => true, 'orderby' => 'name'));
    $zones = get_terms(array('taxonomy' => $zone_tax, 'hide_empty' => true, 'orderby' => 'name'));
    ob_start(); ?>
<form class="directory-filters" method="get" action="<?php echo esc_url($archive); ?>" role="search">
  <div class="filter-field filter-search">
    <label class="screen-reader-text" for="td-dir-search"><?php echo esc_html($search_label); ?></label>
    <input id="td-dir-search" type="search" name="s" value="<?php echo esc_attr($current_search); ?>" placeholder="<?php echo esc_attr($search_label); ?>">
  </div>
  <div class="filter-field">
    <label for="td-dir-cat"><?php esc_html_e('Catégorie', 'taroudant-discovery'); ?></label>
    <select id="td-dir-cat" name="category">
      <option value=""><?php esc_html_e('Toutes', 'taroudant-discovery'); ?></option>
      <?php if (!is_wp_error($cats)) : foreach ($cats as $cat) : ?>
      <option value="<?php echo esc_attr($cat->slug); ?>" <?php selected($current_cat, $cat->slug); ?>><?php echo esc_html($cat->name); ?> (<?php echo (int) $cat->count; ?>)</option>
      <?php endforeach; endif; ?>
    </select>
  </div>
  <div class="filter-field">
    <label for="td-dir-zone"><?php esc_html_e('Zone', 'taroudant-discovery'); ?></label>
    <select id="td-dir-zone" name="zone">
      <option value=""><?php esc_html_e('Toutes les zones', 'taroudant-discovery'); ?></option>
      <?php if (!is_wp_error($zones)) : foreach ($zones as $zone) : ?>
      <option value="<?php echo esc_attr($zone->slug); ?>" <?php selected($current_zone, $zone->slug); ?>><?php echo esc_html($zone->name); ?></option>
      <?php endforeach; endif; ?>
    </select>
  </div>
  <button class="button button-sm" type="submit"><?php esc_html_e('Filtrer', 'taroudant-discovery'); ?></button>
  <?php if ($current_search || $current_cat || $current_zone) : ?><a class="filter-reset" href="<?php echo esc_url($archive); ?>"><?php esc_html_e('Réinitialiser', 'taroudant-discovery'); ?></a><?php endif; ?>
</form>
<?php return ob_get_clean();
}

/** Compact "Where to sleep / What to do nearby" list used on destination pages. */
function td_nearby_directory_list($post_id, $type, $limit = 3, $radius = 60) {
    $post_type = $type === 'stay' ? 'td_stay' : 'td_activity';
    $taxonomy = $type === 'stay' ? 'stay_category' : 'activity_category';
    $items = td_nearby_posts($post_id, array($post_type), $limit, $radius);
    if (!$items) return '';
    $out = '<ul class="nearby-list">';
    foreach ($items as $item) {
        $id = $item['id'];
        $thumb = td_image_for($id, 'thumbnail');
        $cat = td_primary_term_name($id, $taxonomy);
        $out .= '<li><a class="nearby-item" href="' . esc_url(get_permalink($id)) . '">';
        if ($thumb) $out .= '<img class="nearby-thumb" src="' . esc_url($thumb) . '" alt="" loading="lazy">';
        else $out .= '<span class="nearby-thumb placeholder" aria-hidden="true">' . esc_html(mb_substr(get_the_title($id), 0, 1)) . '</span>';
        $out .= '<span class="nearby-copy"><strong>' . esc_html(get_the_title($id)) . '</strong><small>' . esc_html(($cat ? $cat . ' · ' : '') . sprintf(__('à %d km à vol d’oiseau', 'taroudant-discovery'), (int) round($item['distance']))) . '</small></span></a></li>';
    }
    return $out . '</ul>';
}

/** Enhanced practical facts for a stay or activity (definition list rows). */
function td_directory_fact_rows($post_id, $type) {
    $rows = '';
    $zone_tax = $type === 'stay' ? 'stay_zone' : 'activity_zone';
    $commune_tax = $type === 'stay' ? 'stay_commune' : 'activity_commune';
    $zone = td_primary_term_name($post_id, $zone_tax);
    $commune = td_primary_term_name($post_id, $commune_tax);
    $locality = get_post_meta($post_id, 'td_location_label', true);
    $best_season = get_post_meta($post_id, 'td_best_season', true);
    if ($commune) $rows .= '<dt>' . esc_html__('Commune', 'taroudant-discovery') . '</dt><dd>' . esc_html($commune) . '</dd>';
    if ($zone) $rows .= '<dt>' . esc_html__('Zone géographique', 'taroudant-discovery') . '</dt><dd>' . esc_html($zone) . '</dd>';
    if ($locality) $rows .= '<dt>' . esc_html__('Lieu-dit', 'taroudant-discovery') . '</dt><dd>' . esc_html($locality) . '</dd>';
    if ($best_season) $rows .= '<dt>' . esc_html__('Meilleure saison', 'taroudant-discovery') . '</dt><dd>' . esc_html($best_season) . '</dd>';
    $verified = get_post_meta($post_id, 'td_verified_on', true);
    if ($verified) $rows .= '<dt>' . esc_html__('Vérifié le', 'taroudant-discovery') . '</dt><dd>' . esc_html($verified) . '</dd>';
    return $rows;
}

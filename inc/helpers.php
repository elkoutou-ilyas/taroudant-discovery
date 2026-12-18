<?php
if (!defined('ABSPATH')) { exit; }

/** Resolve an internal page URL safely, with a fallback when the page does not exist yet. */
function td_page_url($slug, $fallback = '') {
    $page = get_page_by_path($slug);
    if ($page && $page->post_status === 'publish') return get_permalink($page);
    return $fallback ?: home_url('/');
}
function td_map_url() { return td_page_url('tourism-map', get_post_type_archive_link('destination') ?: home_url('/')); }
function td_communes_url() { return td_page_url('communes-et-villages', home_url('/')); }
function td_about_url() { return td_page_url('a-propos', home_url('/')); }
function td_suggest_url() { return td_page_url('proposer-un-lieu', home_url('/')); }
function td_contact_url() { return td_page_url('contact', home_url('/')); }
function td_photo_archive_url() { return get_post_type_archive_link('td_photo') ?: home_url('/'); }

/** Image URL for any post ID (featured image first, then remote image meta). */
function td_image_for($post_id = 0, $size = 'large') {
    $post_id = (int) $post_id;
    if (!$post_id) return '';
    if (has_post_thumbnail($post_id)) {
        $url = get_the_post_thumbnail_url($post_id, $size);
        if ($url) return $url;
    }
    return esc_url(get_post_meta($post_id, 'td_remote_image_url', true));
}
function td_image_or_placeholder($size = 'large') {
    return td_image_for(get_the_ID(), $size);
}

function td_media_credit($post_id) {
    $source = get_post_meta($post_id, 'td_image_source_url', true);
    $author = get_post_meta($post_id, 'td_photographer', true);
    $license = get_post_meta($post_id, 'td_license', true);
    if (!$source && !$author && !$license) return '';
    return '<small class="media-credit">' . td_credit_inner($author, $license, $source) . '</small>';
}

function td_license_url($license) {
    $license_url = 'https://creativecommons.org/licenses/by/4.0/';
    if (strpos($license, 'BY-SA 4.0') !== false) $license_url = 'https://creativecommons.org/licenses/by-sa/4.0/';
    elseif (strpos($license, 'BY-SA 3.0') !== false) $license_url = 'https://creativecommons.org/licenses/by-sa/3.0/';
    elseif (strpos($license, 'BY 3.0') !== false) $license_url = 'https://creativecommons.org/licenses/by/3.0/';
    elseif (strpos($license, 'BY 4.0') !== false) $license_url = 'https://creativecommons.org/licenses/by/4.0/';
    elseif (strpos($license, 'CC0') !== false) $license_url = 'https://creativecommons.org/publicdomain/zero/1.0/';
    elseif (stripos($license, 'public domain') !== false) $license_url = 'https://creativecommons.org/publicdomain/mark/1.0/';
    return $license_url;
}

function td_credit_inner($author, $license, $source) {
    $out = '';
    if ($source) {
        $out .= '<a rel="nofollow noopener" target="_blank" href="' . esc_url($source) . '">' . sprintf(esc_html__('Photo : %s', 'taroudant-discovery'), esc_html($author ?: __('source', 'taroudant-discovery'))) . '</a>';
    } else {
        $out .= esc_html($author);
    }
    if ($license) {
        $out .= ' · <a rel="nofollow noopener" target="_blank" href="' . esc_url(td_license_url($license)) . '">' . esc_html($license) . '</a>';
    }
    return $out;
}

/** Decode the structured gallery attached to a record. */
function td_get_gallery($post_id) {
    $raw = get_post_meta($post_id, 'td_gallery_json', true);
    if (!$raw) return array();
    $items = json_decode($raw, true);
    if (!is_array($items)) return array();
    return array_values(array_filter($items, function ($i) { return is_array($i) && !empty($i['url']); }));
}

/** Destination category slug (first term). */
function td_primary_term_slug($post_id, $taxonomy) {
    $terms = get_the_terms($post_id, $taxonomy);
    if (!$terms || is_wp_error($terms)) return '';
    return $terms[0]->slug;
}
function td_primary_term_name($post_id, $taxonomy) {
    $terms = get_the_terms($post_id, $taxonomy);
    if (!$terms || is_wp_error($terms)) return '';
    return $terms[0]->name;
}

/** Verification level metadata with a safe default. */
function td_verification_level($post_id) {
    $level = get_post_meta($post_id, 'td_verification_level', true);
    return $level ?: 'verified';
}
function td_verification_short_label($post_id) {
    $level = td_verification_level($post_id);
    $labels = array(
        'verified' => __('Vérifié', 'taroudant-discovery'),
        'secondary' => __('À recouper', 'taroudant-discovery'),
        'unverified' => __('À confirmer', 'taroudant-discovery'),
    );
    return $labels[$level] ?? $labels['verified'];
}
function td_verification_badge($post_id) {
    $level = td_verification_level($post_id);
    $labels = array(
        'verified' => __('Information vérifiée et sourcée', 'taroudant-discovery'),
        'secondary' => __('Source secondaire à recouper', 'taroudant-discovery'),
        'unverified' => __('Informations à confirmer', 'taroudant-discovery'),
    );
    return '<span class="verify-badge verify-' . esc_attr($level) . '">' . esc_html($labels[$level] ?? $labels['verified']) . '</span>';
}

/** Destination card used in grids, archives, search and homepage. */
function td_destination_card() {
    $post_id = get_the_ID();
    $img = td_image_or_placeholder('medium_large');
    $zone = td_primary_term_name($post_id, 'destination_zone');
    $cat = td_primary_term_name($post_id, 'destination_category');
    $cat_slug = td_primary_term_slug($post_id, 'destination_category');
    $route = td_route_meta($post_id);
    $level = td_verification_level($post_id);
    $author = get_post_meta($post_id, 'td_photographer', true);
    $alt = get_post_meta(get_post_thumbnail_id($post_id), '_wp_attachment_image_alt', true) ?: get_the_title();
    $km = '';
    if (!empty($route['distance_km'])) {
        $km = $route['distance_km'] . ' km';
        if (!empty($route['duration_min'])) $km .= ' · ' . td_format_duration($route['duration_min']);
    }
    ?>
<article class="destination-card" data-cat="<?php echo esc_attr($cat_slug ?: 'patrimoine'); ?>">
  <div class="card-media">
    <a class="card-media-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
      <?php if ($img) : ?><img class="card-image" src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($alt); ?>" loading="lazy"><?php else : ?><span class="card-image card-placeholder" role="img" aria-label="<?php esc_attr_e('Photographie à ajouter', 'taroudant-discovery'); ?>"><span><?php echo esc_html(wp_trim_words(get_the_title(), 3, '')); ?></span><small><?php esc_html_e('Photo à venir', 'taroudant-discovery'); ?></small></span><?php endif; ?>
    </a>
    <?php if ($cat) : ?><div class="card-badges"><span class="card-badge"><?php echo esc_html($cat); ?></span></div><?php endif; ?>
    <?php if ($km) : ?><span class="card-km"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><?php echo esc_html($km); ?></span><?php endif; ?>
    <?php if ($img && $author) : ?><span class="card-credit">© <?php echo esc_html(wp_html_excerpt($author, 24, '…')); ?></span><?php endif; ?>
  </div>
  <div class="card-body">
    <div class="card-meta"><?php echo $zone ? esc_html($zone) : esc_html__('Province de Taroudant', 'taroudant-discovery'); ?></div>
    <h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <p class="card-excerpt"><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(wp_strip_all_tags(get_the_content()), 26)); ?></p>
    <div class="card-footer">
      <span class="card-verify is-<?php echo esc_attr($level); ?>"><?php echo esc_html(td_verification_short_label($post_id)); ?></span>
      <span class="card-more" aria-hidden="true"><?php esc_html_e('Découvrir', 'taroudant-discovery'); ?> <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
    </div>
  </div>
</article>
<?php }

function td_distance_km($lat1, $lng1, $lat2, $lng2) {
    $a = deg2rad((float) $lat1); $b = deg2rad((float) $lat2);
    $delta_a = deg2rad((float) $lat2 - (float) $lat1); $delta_b = deg2rad((float) $lng2 - (float) $lng1);
    $h = sin($delta_a / 2) ** 2 + cos($a) * cos($b) * sin($delta_b / 2) ** 2;
    return 6371 * 2 * atan2(sqrt($h), sqrt(max(0, 1 - $h)));
}

function td_nearby_destinations($post_id, $limit = 4, $radius_km = 35) {
    $lat = get_post_meta($post_id, 'td_latitude', true); $lng = get_post_meta($post_id, 'td_longitude', true);
    if ($lat === '' || $lng === '') return array();
    $query = new WP_Query(array('post_type' => 'destination', 'post_status' => 'publish', 'posts_per_page' => 500, 'post__not_in' => array((int) $post_id), 'no_found_rows' => true, 'fields' => 'ids'));
    $nearby = array();
    foreach ($query->posts as $candidate) {
        $other_lat = get_post_meta($candidate, 'td_latitude', true); $other_lng = get_post_meta($candidate, 'td_longitude', true);
        if ($other_lat === '' || $other_lng === '') continue;
        $distance = td_distance_km($lat, $lng, $other_lat, $other_lng);
        if ($distance <= $radius_km) $nearby[$candidate] = $distance;
    }
    asort($nearby, SORT_NUMERIC);
    return array_slice(array_keys($nearby), 0, $limit);
}

/** Nearby destinations with straight-line distance (km), sorted ascending. */
function td_nearby_with_distance($post_id, $limit = 5, $radius_km = 45) {
    $ids = td_nearby_destinations($post_id, $limit, $radius_km);
    $lat = get_post_meta($post_id, 'td_latitude', true); $lng = get_post_meta($post_id, 'td_longitude', true);
    $out = array();
    foreach ($ids as $id) {
        $olat = get_post_meta($id, 'td_latitude', true); $olng = get_post_meta($id, 'td_longitude', true);
        $out[] = array('id' => $id, 'distance' => ($lat !== '' && $lng !== '' && $olat !== '' && $olng !== '') ? td_distance_km($lat, $lng, $olat, $olng) : 0);
    }
    return $out;
}

/** Extra fact rows (dt/dd) for the practical information table. */
function td_destination_extra_fact_rows($post_id) {
    $names = array('td_name_ar' => __('Arabe', 'taroudant-discovery'), 'td_name_fr' => __('Français', 'taroudant-discovery'), 'td_name_en' => __('Anglais', 'taroudant-discovery'));
    $rows = '';
    foreach ($names as $key => $label) { $value = get_post_meta($post_id, $key, true); if ($value !== '') $rows .= '<dt>' . esc_html($label) . '</dt><dd dir="auto">' . esc_html($value) . '</dd>'; }
    $elevation = get_post_meta($post_id, 'td_elevation_m', true); if ($elevation !== '') $rows .= '<dt>' . esc_html__('Altitude', 'taroudant-discovery') . '</dt><dd>' . esc_html($elevation) . ' m</dd>';
    $source = get_post_meta($post_id, 'td_verified_on', true); if ($source) $rows .= '<dt>' . esc_html__('Vérifié le', 'taroudant-discovery') . '</dt><dd>' . esc_html($source) . '</dd>';
    return $rows;
}
function td_destination_extra_facts($post_id) {
    $rows = td_destination_extra_fact_rows($post_id);
    return $rows ? '<dl class="destination-facts">' . $rows . '</dl>' : '';
}

function td_route_meta($post_id) {
    return array(
        'distance_km' => get_post_meta($post_id, 'td_route_distance_km', true),
        'duration_min' => get_post_meta($post_id, 'td_route_duration_min', true),
        'via' => get_post_meta($post_id, 'td_route_via', true),
        'geometry' => get_post_meta($post_id, 'td_route_geometry', true),
    );
}

function td_format_duration($minutes) {
    $minutes = (int) $minutes; if ($minutes <= 0) return '';
    if ($minutes < 60) return sprintf(__('%d min', 'taroudant-discovery'), $minutes);
    return sprintf(__('%dh%02d', 'taroudant-discovery'), intdiv($minutes, 60), $minutes % 60);
}

/** Dynamic category filter pills (homepage, archive). */
function td_category_pills($current = '') {
    $archive = get_post_type_archive_link('destination');
    if (!$archive) return '';
    $cats = get_terms(array('taxonomy' => 'destination_category', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC'));
    if (is_wp_error($cats) || !$cats) return '';
    $total = (int) wp_count_posts('destination')->publish;
    $out = '<nav class="category-pills" aria-label="' . esc_attr__('Catégories de destinations', 'taroudant-discovery') . '">';
    $out .= '<a class="pill' . ($current === '' ? ' is-active' : '') . '" href="' . esc_url($archive) . '">' . esc_html__('Toutes', 'taroudant-discovery') . '<span class="pill-count">' . $total . '</span></a>';
    foreach ($cats as $cat) {
        $active = $current === $cat->slug ? ' is-active' : '';
        $out .= '<a class="pill' . $active . '" data-cat="' . esc_attr($cat->slug) . '" href="' . esc_url(add_query_arg('category', $cat->slug, $archive)) . '"><span class="pill-dot" aria-hidden="true"></span>' . esc_html($cat->name) . '<span class="pill-count">' . (int) $cat->count . '</span></a>';
    }
    return $out . '</nav>';
}

function td_commune_directory_shortcode() {
    $terms = get_terms(array('taxonomy' => 'destination_commune', 'hide_empty' => false, 'orderby' => 'name', 'order' => 'ASC'));
    if (is_wp_error($terms) || !$terms) return '<p>' . esc_html__('Le registre des communes n’est pas encore disponible.', 'taroudant-discovery') . '</p>';
    $out = '<div class="commune-grid">';
    foreach ($terms as $term) {
        $count = (int) $term->count;
        $out .= '<a class="commune-card' . ($count > 0 ? ' has-places' : '') . '" href="' . esc_url(get_term_link($term)) . '"><span>' . esc_html($term->name) . '</span><small>' . esc_html(sprintf(_n('%d lieu publié', '%d lieux publiés', $count, 'taroudant-discovery'), $count)) . '</small></a>';
    }
    $out .= '</div>';
    return $out;
}
add_shortcode('td_commune_directory', 'td_commune_directory_shortcode');

function td_menu_fallback() {
    $items = array(
        array('label' => __('Accueil', 'taroudant-discovery'), 'url' => home_url('/'), 'class' => ''),
        array('label' => __('Destinations', 'taroudant-discovery'), 'url' => get_post_type_archive_link('destination'), 'class' => ''),
        array('label' => __('Hébergements', 'taroudant-discovery'), 'url' => td_stays_url(), 'class' => ''),
        array('label' => __('Activités', 'taroudant-discovery'), 'url' => td_activities_url(), 'class' => ''),
        array('label' => __('Carte touristique', 'taroudant-discovery'), 'url' => td_map_url(), 'class' => ''),
        array('label' => __('Communes et villages', 'taroudant-discovery'), 'url' => td_communes_url(), 'class' => ''),
        array('label' => __('Photothèque', 'taroudant-discovery'), 'url' => td_photo_archive_url(), 'class' => ''),
        array('label' => __('À propos', 'taroudant-discovery'), 'url' => td_about_url(), 'class' => ''),
        array('label' => __('Proposer un lieu', 'taroudant-discovery'), 'url' => td_suggest_url(), 'class' => 'menu-item-cta'),
    );
    echo '<ul class="nav-list">';
    foreach ($items as $item) {
        printf('<li class="%s"><a href="%s">%s</a></li>', esc_attr($item['class']), esc_url($item['url']), esc_html($item['label']));
    }
    echo '</ul>';
}

/** Representative free-licensed photo for each geographic zone. */
function td_zone_image($slug) {
    $map = array(
        'taroudant-plaine-du-souss' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b4/Taroudant_Walls_-_May_2016.jpg/1280px-Taroudant_Walls_-_May_2016.jpg',
        'oasis-de-tiout-piemont' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/85/Oasis_Tiout%2C_Taroudant_province%2C_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg/1280px-Oasis_Tiout%2C_Taroudant_province%2C_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg',
        'vallee-de-laoulouz-taliouine' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/cc/Crocus_sativus%2C_Taliouine%2C_Morocco_02.jpg/1280px-Crocus_sativus%2C_Taliouine%2C_Morocco_02.jpg',
        'haut-atlas-toubkal' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/56/Jebel_Toubkal_and_a_group_of_hikers.jpg/1280px-Jebel_Toubkal_and_a_group_of_hikers.jpg',
        'anti-atlas-igiliz' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a8/Assads2.jpg/1280px-Assads2.jpg',
        'sud-anti-atlas' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/39/A%C3%AFt_Abdallah_CF9A9849.jpg/1280px-A%C3%AFt_Abdallah_CF9A9849.jpg',
        'ouest-argana-inzerki' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/38/ARGANA.jpg/1280px-ARGANA.jpg',
    );
    return isset($map[$slug]) ? $map[$slug] : '';
}

/** Zone mosaic used on the homepage. */
function td_zone_cards() {
    $zones = get_terms(array('taxonomy' => 'destination_zone', 'hide_empty' => true, 'orderby' => 'name', 'order' => 'ASC'));
    if (is_wp_error($zones) || !$zones) return '';
    $taglines = function_exists('td_tourism_zones') ? td_tourism_zones() : array();
    $out = '<div class="zone-grid">';
    foreach ($zones as $zone) {
        $count = (int) $zone->count;
        $image = td_zone_image($zone->slug);
        $tagline = '';
        if (isset($taglines[$zone->name])) $tagline = $taglines[$zone->name];
        elseif (!empty($zone->description)) $tagline = wp_strip_all_tags($zone->description);
        $out .= '<a class="zone-card" href="' . esc_url(get_term_link($zone)) . '">';
        if ($image) $out .= '<span class="zone-card-bg" style="background-image:url(\'' . esc_url($image) . '\')" aria-hidden="true"></span>';
        $out .= '<span class="zone-card-shade" aria-hidden="true"></span>';
        $out .= '<span class="zone-card-body"><span class="zone-card-count">' . esc_html(sprintf(_n('%d destination', '%d destinations', $count, 'taroudant-discovery'), $count)) . '</span>';
        $out .= '<span class="zone-card-name">' . esc_html($zone->name) . '</span>';
        if ($tagline) $out .= '<span class="zone-card-tag">' . esc_html($tagline) . '</span>';
        $out .= '</span><span class="zone-card-arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>';
    }
    $out .= '</div>';
    return $out;
}

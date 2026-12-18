<?php
if (!defined('ABSPATH')) { exit; }

/** Create the category / zone / commune terms used by the directory. */
function td_seed_directory_terms() {
    foreach (td_stay_categories() as $slug => $data) {
        if (!term_exists($slug, 'stay_category')) {
            wp_insert_term($data['label'], 'stay_category', array('slug' => $slug, 'description' => $data['desc']));
        }
    }
    foreach (td_activity_categories() as $slug => $data) {
        if (!term_exists($slug, 'activity_category')) {
            wp_insert_term($data['label'], 'activity_category', array('slug' => $slug, 'description' => $data['desc']));
        }
    }
    foreach (td_directory_zones() as $zone => $description) {
        foreach (array('stay_zone', 'activity_zone') as $taxonomy) {
            if (!term_exists($zone, $taxonomy)) wp_insert_term($zone, $taxonomy, array('description' => $description));
        }
    }
}

/** Create or update one directory record, idempotent by slug. */
function td_directory_upsert($post_type, $row, $taxonomies) {
    $row = array_merge(array(
        'locality' => '', 'address' => '', 'phone' => '', 'website' => '', 'email' => '',
        'booking' => '', 'services' => '', 'price_note' => '', 'checkin' => '',
        'accessibility' => '', 'source' => '', 'coord_source' => '', 'disclaimer' => '',
        'verification' => 'unverified', 'lat' => '', 'lng' => '', 'mode' => 'independent',
        'duration' => '', 'requirements' => '', 'provider' => '', 'provider_url' => '',
    ), $row);
    $existing = get_page_by_path($row['slug'], OBJECT, $post_type);
    $postarr = array(
        'post_type' => $post_type, 'post_status' => 'publish', 'post_name' => $row['slug'],
        'post_title' => $row['title'], 'post_excerpt' => $row['excerpt'], 'post_content' => $row['content'],
    );
    if ($existing) { $postarr['ID'] = $existing->ID; $id = wp_update_post($postarr, true); }
    else { $id = wp_insert_post($postarr, true); }
    if (is_wp_error($id) || !$id) return 0;

    // Taxonomy assignment (names for zones/communes, slugs for categories).
    foreach ($taxonomies as $taxonomy => $values) {
        $values = array_filter((array) $values);
        if (!$values) continue;
        $terms = array();
        foreach ($values as $value) {
            $term = term_exists($value, $taxonomy);
            if (!$term) $term = wp_insert_term($value, $taxonomy);
            if ($term && !is_wp_error($term)) {
                $terms[] = (int) (is_array($term) ? $term['term_id'] : $term);
            }
        }
        if ($terms) wp_set_object_terms($id, $terms, $taxonomy, false);
    }

    $image = !empty($row['image']) ? td_directory_image($row['image']) : null;
    $meta = array(
        'td_location_label' => $row['locality'],
        'td_address' => $row['address'],
        'td_phone' => $row['phone'],
        'td_website' => $row['website'],
        'td_contact_email' => $row['email'],
        'td_booking_url' => $row['booking'],
        'td_services' => $row['services'],
        'td_price_note' => $row['price_note'],
        'td_checkin_note' => $row['checkin'],
        'td_accessibility' => $row['accessibility'],
        'td_source_url' => $row['source'],
        'td_coordinate_source_url' => $row['coord_source'],
        'td_verified_on' => get_post_meta($id, 'td_verified_on', true) ?: '2026-12-15',
        'td_verification_level' => $row['verification'],
        'td_image_disclaimer' => $row['disclaimer'],
        'td_best_season' => isset($row['best_season']) ? $row['best_season'] : '',
        'td_access_note' => isset($row['access']) ? $row['access'] : '',
        'td_related_destinations' => isset($row['related']) ? $row['related'] : '',
        'td_remote_image_url' => $image ? $image['url'] : '',
        'td_image_source_url' => $image ? $image['source'] : '',
        'td_photographer' => $image ? $image['author'] : '',
        'td_license' => $image ? $image['license'] : '',
        'td_image_period' => $image ? $image['period'] : '',
    );
    if ($post_type === 'td_activity') {
        $meta['td_activity_mode'] = $row['mode'];
        $meta['td_duration'] = $row['duration'];
        $meta['td_requirements'] = $row['requirements'];
        $meta['td_provider'] = $row['provider'];
        $meta['td_provider_url'] = $row['provider_url'];
        $meta['td_access_transport'] = isset($row['access']) ? $row['access'] : '';
    }
    foreach ($meta as $key => $value) update_post_meta($id, $key, $value);
    update_post_meta($id, 'td_latitude', $row['lat'] === '' ? '' : td_sanitize_coordinate($row['lat']));
    update_post_meta($id, 'td_longitude', $row['lng'] === '' ? '' : td_sanitize_coordinate($row['lng']));
    return $id;
}

/** Import / update every stay and activity. Safe to run more than once. */
function td_seed_directory() {
    td_seed_directory_terms();
    $counts = array('stays' => 0, 'activities' => 0);

    $stays = array_merge(td_stays_dataset(), td_stays_dataset_more());
    foreach ($stays as $row) {
        $id = td_directory_upsert('td_stay', $row, array(
            'stay_category' => array($row['category']),
            'stay_zone' => array($row['zone']),
            'stay_commune' => array($row['commune']),
        ));
        if ($id) $counts['stays']++;
    }

    $activities = array_merge(td_activities_dataset(), td_activities_dataset_more());
    foreach ($activities as $row) {
        $id = td_directory_upsert('td_activity', $row, array(
            'activity_category' => (array) $row['category'],
            'activity_zone' => array($row['zone']),
            'activity_commune' => array($row['commune']),
        ));
        if ($id) $counts['activities']++;
    }
    return $counts;
}

/** Human-readable state of the directory, used by the admin notice. */
function td_directory_status() {
    return array(
        'stays' => (int) wp_count_posts('td_stay')->publish,
        'activities' => (int) wp_count_posts('td_activity')->publish,
    );
}

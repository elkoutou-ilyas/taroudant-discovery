<?php
if (!defined('ABSPATH')) { exit; }

function td_record_types() {
    return array('destination', 'td_event', 'td_restaurant', 'td_stay', 'td_activity', 'td_photo');
}

function td_register_meta() {
    $fields = array(
        'td_latitude' => 'number', 'td_longitude' => 'number', 'td_elevation_m' => 'integer',
        'td_name_ar' => 'string', 'td_name_fr' => 'string', 'td_name_en' => 'string',
        'td_coordinate_source_url' => 'string', 'td_location_label' => 'string', 'td_source_url' => 'string',
        'td_verified_on' => 'string', 'td_access_note' => 'string', 'td_photographer' => 'string',
        'td_license' => 'string', 'td_image_period' => 'string', 'td_remote_image_url' => 'string',
        'td_image_source_url' => 'string', 'td_booking_url' => 'string', 'td_contact_public' => 'string',
        'td_event_date' => 'string',
        // Extended rich content
        'td_highlights' => 'string', 'td_history' => 'string', 'td_culture' => 'string', 'td_on_the_way' => 'string',
        'td_best_season' => 'string', 'td_activities' => 'string', 'td_safety' => 'string',
        'td_gallery_json' => 'string', 'td_verification_level' => 'string',
        // Real routing data (computed from OSRM, stored as metadata)
        'td_route_distance_km' => 'string', 'td_route_duration_min' => 'integer', 'td_route_via' => 'string', 'td_route_geometry' => 'string',
        // Directory fields: accommodation and activities
        'td_address' => 'string', 'td_phone' => 'string', 'td_website' => 'string', 'td_contact_email' => 'string',
        'td_services' => 'string', 'td_price_note' => 'string', 'td_checkin_note' => 'string', 'td_accessibility' => 'string',
        'td_activity_mode' => 'string', 'td_duration' => 'string', 'td_requirements' => 'string',
        'td_provider' => 'string', 'td_provider_url' => 'string', 'td_related_destinations' => 'string',
        'td_image_disclaimer' => 'string', 'td_access_transport' => 'string',
        // Editorial flags
        'td_featured' => 'string', 'td_offbeat' => 'string',
    );
    foreach (td_record_types() as $post_type) {
        foreach ($fields as $key => $type) {
            if ($key === 'td_latitude' || $key === 'td_longitude') {
                $callback = 'td_sanitize_coordinate';
            } elseif ($type === 'integer') {
                $callback = 'absint';
            } elseif ($key === 'td_contact_email') {
                $callback = 'sanitize_email';
            } elseif (in_array($key, array('td_coordinate_source_url', 'td_source_url', 'td_remote_image_url', 'td_image_source_url', 'td_booking_url', 'td_website', 'td_provider_url'), true)) {
                $callback = 'esc_url_raw';
            } elseif (in_array($key, array('td_gallery_json', 'td_route_geometry'), true)) {
                $callback = 'td_sanitize_json_string';
            } else {
                $callback = 'sanitize_text_field';
            }
            register_post_meta($post_type, $key, array(
                'type' => $type, 'single' => true, 'show_in_rest' => true,
                'sanitize_callback' => $callback,
                'auth_callback' => function () { return current_user_can('edit_posts'); },
            ));
        }
    }
}
add_action('init', 'td_register_meta');

function td_sanitize_json_string($value) {
    if (is_string($value)) {
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE) return wp_json_encode($decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
    return sanitize_textarea_field(is_string($value) ? $value : '');
}

function td_sanitize_coordinate($value) {
    $n = filter_var($value, FILTER_VALIDATE_FLOAT);
    return ($n === false || !is_finite((float) $n) || abs((float) $n) > 180) ? '' : (string) $n;
}

function td_record_box() {
    foreach (td_record_types() as $type) {
        add_meta_box('td_record_details', __('Fiche, sources et informations', 'taroudant-discovery'), 'td_render_record_box', $type, 'normal', 'high');
    }
}
add_action('add_meta_boxes', 'td_record_box');

function td_render_record_box($post) {
    wp_nonce_field('td_save_meta', 'td_meta_nonce');
    $rows = array(
        'td_name_fr' => __('Nom en français', 'taroudant-discovery'),
        'td_name_ar' => __('Nom en arabe', 'taroudant-discovery'),
        'td_name_en' => __('Nom en anglais', 'taroudant-discovery'),
        'td_location_label' => __('Lieu / commune (libellé)', 'taroudant-discovery'),
        'td_latitude' => __('Latitude (degrés décimaux)', 'taroudant-discovery'),
        'td_longitude' => __('Longitude (degrés décimaux)', 'taroudant-discovery'),
        'td_elevation_m' => __('Altitude en mètres (vérifiée)', 'taroudant-discovery'),
        'td_coordinate_source_url' => __('URL source des coordonnées', 'taroudant-discovery'),
        'td_source_url' => __('URL source des informations', 'taroudant-discovery'),
        'td_verified_on' => __('Source vérifiée le (AAAA-MM-JJ)', 'taroudant-discovery'),
        'td_access_note' => __('Note d’accès vérifiée', 'taroudant-discovery'),
        'td_best_season' => __('Meilleure saison', 'taroudant-discovery'),
        'td_activities' => __('Activités possibles', 'taroudant-discovery'),
        'td_safety' => __('Consignes de sécurité', 'taroudant-discovery'),
        'td_remote_image_url' => __('URL de l’image principale (licenciée)', 'taroudant-discovery'),
        'td_image_source_url' => __('Page source de l’image', 'taroudant-discovery'),
        'td_photographer' => __('Auteur / crédit photo', 'taroudant-discovery'),
        'td_license' => __('Licence', 'taroudant-discovery'),
        'td_image_period' => __('Période : historique / contemporaine', 'taroudant-discovery'),
        'td_event_date' => __('Date d’événement confirmée', 'taroudant-discovery'),
        'td_booking_url' => __('URL officielle de réservation / information', 'taroudant-discovery'),
        'td_contact_public' => __('Contact public vérifié', 'taroudant-discovery'),
        'td_address' => __('Adresse publiée (hébergement / activité)', 'taroudant-discovery'),
        'td_phone' => __('Téléphone public vérifié', 'taroudant-discovery'),
        'td_website' => __('Site officiel', 'taroudant-discovery'),
        'td_contact_email' => __('E-mail public vérifié', 'taroudant-discovery'),
        'td_price_note' => __('Mention tarifs (sans inventer de prix)', 'taroudant-discovery'),
        'td_checkin_note' => __('Réception / arrivée (information vérifiée)', 'taroudant-discovery'),
        'td_accessibility' => __('Accessibilité (information vérifiée)', 'taroudant-discovery'),
        'td_duration' => __('Durée indicative (activité)', 'taroudant-discovery'),
        'td_provider' => __('Prestataire identifié (activité)', 'taroudant-discovery'),
        'td_provider_url' => __('Site du prestataire', 'taroudant-discovery'),
        'td_related_destinations' => __('Destinations liées (slugs séparés par des virgules)', 'taroudant-discovery'),
        'td_image_disclaimer' => __('Mention photo (ex. « photo d’illustration »)', 'taroudant-discovery'),
    );
    foreach ($rows as $key => $label) {
        $v = get_post_meta($post->ID, $key, true);
        $attr = '';
        if (in_array($key, array('td_latitude', 'td_longitude'), true)) $attr = 'type="number" step="any"';
        elseif ($key === 'td_elevation_m') $attr = 'type="number" min="0" step="1"';
        elseif ($key === 'td_contact_email') $attr = 'type="email"';
        printf('<p><label for="%1$s"><strong>%2$s</strong></label><br><input class="widefat" id="%1$s" name="%1$s" value="%3$s" %4$s></p>', esc_attr($key), esc_html($label), esc_attr($v), $attr);
    }
    $activity_mode = get_post_meta($post->ID, 'td_activity_mode', true) ?: 'independent';
    echo '<p><label for="td_activity_mode"><strong>' . esc_html__('Modalité de l’activité', 'taroudant-discovery') . '</strong></label><br><select id="td_activity_mode" name="td_activity_mode">';
    foreach (array('independent' => __('À faire en autonomie (sans prestataire identifié)', 'taroudant-discovery'), 'provider' => __('Proposée par un prestataire identifié', 'taroudant-discovery'), 'mixed' => __('Autonomie possible / prestataires locaux existants', 'taroudant-discovery')) as $k => $lab) {
        printf('<option value="%s" %s>%s</option>', esc_attr($k), selected($activity_mode, $k, false), esc_html($lab));
    }
    echo '</select></p>';
    foreach (array(
        'td_services' => __('Services disponibles (un par ligne ou séparés par des virgules)', 'taroudant-discovery'),
        'td_requirements' => __('Équipement / conditions requises (activité)', 'taroudant-discovery'),
        'td_access_transport' => __('Options d’accès et de transport vérifiées', 'taroudant-discovery'),
    ) as $key => $label) {
        $v = get_post_meta($post->ID, $key, true);
        printf('<p><label for="%1$s"><strong>%2$s</strong></label><br><textarea class="widefat" rows="3" id="%1$s" name="%1$s">%3$s</textarea></p>', esc_attr($key), esc_html($label), esc_textarea($v));
    }
    echo '<hr><h3>' . esc_html__('Contenu éditorial structuré', 'taroudant-discovery') . '</h3>';
    $textareas = array(
        'td_highlights' => __('Pourquoi visiter (points forts, un par ligne)', 'taroudant-discovery'),
        'td_history' => __('Histoire et patrimoine (qui, pourquoi, importance)', 'taroudant-discovery'),
        'td_culture' => __('Culture, traditions et produits locaux', 'taroudant-discovery'),
        'td_on_the_way' => __('Sur la route : villages, cols, points de vue, étapes', 'taroudant-discovery'),
    );
    foreach ($textareas as $key => $label) {
        $v = get_post_meta($post->ID, $key, true);
        printf('<p><label for="%1$s"><strong>%2$s</strong></label><br><textarea class="widefat" rows="4" id="%1$s" name="%1$s">%3$s</textarea></p>', esc_attr($key), esc_html($label), esc_textarea($v));
    }
    $level = get_post_meta($post->ID, 'td_verification_level', true) ?: 'verified';
    echo '<p><label for="td_verification_level"><strong>' . esc_html__('Niveau de vérification', 'taroudant-discovery') . '</strong></label><br><select id="td_verification_level" name="td_verification_level">';
    foreach (array('verified' => __('Vérifié (source principale)', 'taroudant-discovery'), 'secondary' => __('Source secondaire', 'taroudant-discovery'), 'unverified' => __('À confirmer', 'taroudant-discovery')) as $k => $lab) {
        printf('<option value="%s" %s>%s</option>', esc_attr($k), selected($level, $k, false), esc_html($lab));
    }
    echo '</select></p>';
    $gallery = get_post_meta($post->ID, 'td_gallery_json', true);
    $placeholder = '[{"url":"https://…","author":"…","license":"CC BY-SA 4.0","source":"https://…","period":"historique","caption":"…"}]';
    printf('<p><label for="td_gallery_json"><strong>%1$s</strong></label><br><textarea class="widefat" rows="4" id="td_gallery_json" name="td_gallery_json" placeholder="%3$s">%2$s</textarea></p>', esc_html__('Galerie (JSON : url, author, license, source, period, caption)', 'taroudant-discovery'), esc_textarea($gallery), esc_attr($placeholder));
    printf('<p><label><input type="checkbox" name="td_featured" value="1" %1$s> %2$s</label> &nbsp; <label><input type="checkbox" name="td_offbeat" value="1" %3$s> %4$s</label></p>', checked(get_post_meta($post->ID, 'td_featured', true), '1', false), esc_html__('Mettre en avant sur l’accueil', 'taroudant-discovery'), checked(get_post_meta($post->ID, 'td_offbeat', true), '1', false), esc_html__('Hors des sentiers battus', 'taroudant-discovery'));
    echo '<p class="description">' . esc_html__('Publiez uniquement des informations vérifiées auprès d’une source fiable. Une destination a besoin de coordonnées vérifiées pour apparaître sur la carte. Le thème ne crée ni notes ni prix.', 'taroudant-discovery') . '</p>';
}

function td_save_record_meta($post_id) {
    if (!isset($_POST['td_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['td_meta_nonce'])), 'td_save_meta') || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !current_user_can('edit_post', $post_id)) return;
    $keys = array(
        'td_name_fr', 'td_name_ar', 'td_name_en', 'td_location_label', 'td_latitude', 'td_longitude', 'td_elevation_m',
        'td_coordinate_source_url', 'td_source_url', 'td_verified_on', 'td_access_note', 'td_best_season', 'td_activities', 'td_safety',
        'td_highlights', 'td_history', 'td_culture', 'td_on_the_way', 'td_remote_image_url', 'td_image_source_url',
        'td_photographer', 'td_license', 'td_image_period', 'td_event_date', 'td_booking_url', 'td_contact_public',
        'td_gallery_json', 'td_verification_level', 'td_route_distance_km', 'td_route_duration_min', 'td_route_via', 'td_route_geometry',
        'td_address', 'td_phone', 'td_website', 'td_contact_email', 'td_services', 'td_price_note', 'td_checkin_note', 'td_accessibility',
        'td_activity_mode', 'td_duration', 'td_requirements', 'td_provider', 'td_provider_url', 'td_related_destinations',
        'td_image_disclaimer', 'td_access_transport',
    );
    foreach ($keys as $key) {
        if (!isset($_POST[$key])) continue;
        $raw = wp_unslash($_POST[$key]);
        if (in_array($key, array('td_latitude', 'td_longitude'), true)) {
            $value = td_sanitize_coordinate($raw);
        } elseif ($key === 'td_elevation_m') {
            $value = absint($raw);
        } elseif ($key === 'td_contact_email') {
            $value = sanitize_email($raw);
        } elseif (in_array($key, array('td_gallery_json', 'td_route_geometry'), true)) {
            $value = td_sanitize_json_string($raw);
        } elseif (in_array($key, array('td_coordinate_source_url', 'td_source_url', 'td_remote_image_url', 'td_image_source_url', 'td_booking_url', 'td_website', 'td_provider_url'), true)) {
            $value = esc_url_raw($raw);
        } elseif ($key === 'td_activity_mode') {
            $value = in_array($raw, array('independent', 'provider', 'mixed'), true) ? $raw : 'independent';
        } elseif (in_array($key, array('td_services', 'td_requirements', 'td_access_transport'), true)) {
            $value = sanitize_textarea_field($raw);
        } else {
            $value = sanitize_text_field($raw);
        }
        if ($key === 'td_latitude' && $value !== '' && abs((float) $value) > 90) $value = '';
        update_post_meta($post_id, $key, $value);
    }
    update_post_meta($post_id, 'td_featured', !empty($_POST['td_featured']) ? '1' : '');
    update_post_meta($post_id, 'td_offbeat', !empty($_POST['td_offbeat']) ? '1' : '');
}
foreach (td_record_types() as $type) add_action('save_post_' . $type, 'td_save_record_meta');

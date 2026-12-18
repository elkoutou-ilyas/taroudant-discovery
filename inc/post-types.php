<?php
if (!defined('ABSPATH')) { exit; }
function td_register_content() {
    register_post_type('destination', array(
        'labels' => array('name' => __('Destinations', 'taroudant-discovery'), 'singular_name' => __('Destination', 'taroudant-discovery'), 'add_new_item' => __('Ajouter une destination', 'taroudant-discovery'), 'edit_item' => __('Modifier la destination', 'taroudant-discovery'), 'all_items' => __('Toutes les destinations', 'taroudant-discovery')),
        'public' => true, 'show_in_rest' => true, 'has_archive' => true, 'rewrite' => array('slug' => 'destinations'), 'menu_icon' => 'dashicons-location-alt', 'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields'),
    ));
    register_taxonomy('destination_category', 'destination', array(
        'labels' => array('name' => __('Catégories de destinations', 'taroudant-discovery'), 'singular_name' => __('Catégorie', 'taroudant-discovery')),
        'public' => true, 'show_in_rest' => true, 'hierarchical' => true, 'rewrite' => array('slug' => 'destination-category'),
    ));
    register_taxonomy('destination_commune', 'destination', array(
        'labels' => array('name' => __('Communes', 'taroudant-discovery'), 'singular_name' => __('Commune', 'taroudant-discovery')),
        'public' => true, 'show_in_rest' => true, 'hierarchical' => true, 'rewrite' => array('slug' => 'commune'),
    ));
    register_taxonomy('destination_zone', 'destination', array(
        'labels' => array('name' => __('Zones géographiques', 'taroudant-discovery'), 'singular_name' => __('Zone géographique', 'taroudant-discovery')),
        'public' => true, 'show_in_rest' => true, 'hierarchical' => true, 'rewrite' => array('slug' => 'zone-geographique'),
    ));
    register_post_type('td_suggestion', array(
        'labels' => array('name' => __('Suggestions de lieux', 'taroudant-discovery'), 'singular_name' => __('Suggestion de lieu', 'taroudant-discovery'), 'edit_item' => __('Relire la suggestion', 'taroudant-discovery'), 'all_items' => __('Suggestions en attente', 'taroudant-discovery')),
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'show_in_rest' => false, 'has_archive' => false, 'supports' => array('title', 'editor', 'revisions'), 'capability_type' => 'post', 'map_meta_cap' => true, 'menu_icon' => 'dashicons-lightbulb',
    ));
    register_post_type('td_event', array(
        'labels' => array('name' => __('Événements', 'taroudant-discovery'), 'singular_name' => __('Événement', 'taroudant-discovery'), 'add_new_item' => __('Ajouter un événement', 'taroudant-discovery')),
        'public' => true, 'show_in_rest' => true, 'has_archive' => true, 'rewrite' => array('slug' => 'events'), 'menu_icon' => 'dashicons-calendar-alt', 'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
    ));
    $directories = array(
        'td_restaurant' => array(__('Restaurants', 'taroudant-discovery'), __('Restaurant', 'taroudant-discovery'), 'restaurant', 'dashicons-food'),
        'td_stay' => array(__('Hébergements', 'taroudant-discovery'), __('Hébergement', 'taroudant-discovery'), 'accommodation', 'dashicons-building'),
        'td_activity' => array(__('Activités', 'taroudant-discovery'), __('Activité', 'taroudant-discovery'), 'activities', 'dashicons-bicycle'),
        'td_photo' => array(__('Photothèque', 'taroudant-discovery'), __('Photographie', 'taroudant-discovery'), 'photo-archive', 'dashicons-format-image'),
    );
    foreach ($directories as $type => $data) {
        register_post_type($type, array(
            'labels' => array('name' => $data[0], 'singular_name' => $data[1], 'add_new_item' => sprintf(__('Ajouter : %s', 'taroudant-discovery'), $data[1])),
            'public' => true, 'show_in_rest' => true, 'has_archive' => true, 'rewrite' => array('slug' => $data[2]), 'menu_icon' => $data[3], 'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
        ));
    }

    // Directory taxonomies for accommodation and activities. They are kept separate
    // from destination_zone so zone archives for destinations stay clean.
    $directory_taxonomies = array(
        'stay_category' => array('td_stay', __('Catégories d’hébergement', 'taroudant-discovery'), __('Catégorie d’hébergement', 'taroudant-discovery'), 'categorie-hebergement'),
        'stay_zone' => array('td_stay', __('Zones d’hébergement', 'taroudant-discovery'), __('Zone d’hébergement', 'taroudant-discovery'), 'zone-hebergement'),
        'stay_commune' => array('td_stay', __('Communes d’hébergement', 'taroudant-discovery'), __('Commune d’hébergement', 'taroudant-discovery'), 'commune-hebergement'),
        'activity_category' => array('td_activity', __('Catégories d’activité', 'taroudant-discovery'), __('Catégorie d’activité', 'taroudant-discovery'), 'categorie-activite'),
        'activity_zone' => array('td_activity', __('Zones d’activité', 'taroudant-discovery'), __('Zone d’activité', 'taroudant-discovery'), 'zone-activite'),
        'activity_commune' => array('td_activity', __('Communes d’activité', 'taroudant-discovery'), __('Commune d’activité', 'taroudant-discovery'), 'commune-activite'),
    );
    foreach ($directory_taxonomies as $taxonomy => $data) {
        register_taxonomy($taxonomy, $data[0], array(
            'labels' => array('name' => $data[1], 'singular_name' => $data[2]),
            'public' => true, 'show_in_rest' => true, 'hierarchical' => true,
            'rewrite' => array('slug' => $data[3]),
        ));
    }

    // Private inbox for messages sent through the public contact form.
    register_post_type('td_message', array(
        'labels' => array('name' => __('Messages du site', 'taroudant-discovery'), 'singular_name' => __('Message', 'taroudant-discovery'), 'all_items' => __('Messages reçus', 'taroudant-discovery'), 'edit_item' => __('Lire le message', 'taroudant-discovery')),
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'show_in_rest' => false, 'has_archive' => false,
        'supports' => array('title', 'editor'), 'capability_type' => 'post', 'map_meta_cap' => true, 'menu_icon' => 'dashicons-email-alt2',
        'capabilities' => array('create_posts' => 'do_not_allow'),
    ));
}
add_action('init', 'td_register_content');

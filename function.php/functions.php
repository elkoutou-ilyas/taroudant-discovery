<?php
/** Theme bootstrap. */
if (!defined('ABSPATH')) { exit; }
define('TD_VERSION', '1.4.1');
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/meta-fields.php';
require_once get_template_directory() . '/inc/rest-api.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/starter-content.php';
require_once get_template_directory() . '/inc/communes.php';
require_once get_template_directory() . '/inc/suggestions.php';
require_once get_template_directory() . '/inc/destinations-seed.php';
require_once get_template_directory() . '/inc/directory-images.php';
require_once get_template_directory() . '/inc/directory.php';
require_once get_template_directory() . '/inc/directory-seed-stays.php';
require_once get_template_directory() . '/inc/directory-seed-stays-2.php';
require_once get_template_directory() . '/inc/directory-seed-activities.php';
require_once get_template_directory() . '/inc/directory-seed-activities-2.php';
require_once get_template_directory() . '/inc/directory-seed.php';
require_once get_template_directory() . '/inc/contact.php';

function td_setup() {
    load_theme_textdomain('taroudant-discovery', get_template_directory() . '/languages');
    add_theme_support('title-tag'); add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('custom-logo', array('height'=>80,'width'=>240,'flex-height'=>true,'flex-width'=>true));
    add_theme_support('responsive-embeds'); add_theme_support('align-wide');
    register_nav_menus(array('primary'=>__('Navigation principale','taroudant-discovery'),'footer'=>__('Navigation de pied de page','taroudant-discovery')));
}
add_action('after_setup_theme','td_setup');

function td_resource_hints($urls, $relation_type) {
    if ($relation_type === 'preconnect') {
        $urls[] = array('href' => 'https://fonts.googleapis.com');
        $urls[] = array('href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous');
        $urls[] = array('href' => 'https://tile.openstreetmap.org');
    }
    return $urls;
}
add_filter('wp_resource_hints', 'td_resource_hints', 10, 2);

function td_assets() {
    wp_enqueue_style('td-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null);
    wp_enqueue_style('td-theme', get_stylesheet_uri(), array('td-fonts'), TD_VERSION);
    wp_enqueue_style('td-editorial',get_template_directory_uri().'/assets/css/editorial.css',array('td-theme'),TD_VERSION);
    wp_enqueue_script('td-navigation', get_template_directory_uri().'/assets/js/navigation.js', array(), TD_VERSION, true);
    wp_enqueue_script('td-ui', get_template_directory_uri().'/assets/js/ui.js', array(), TD_VERSION, true);
    wp_localize_script('td-ui', 'tdUiConfig', array(
        'copied' => __('Lien copié dans le presse-papiers', 'taroudant-discovery'),
        'copy' => __('Copier le lien', 'taroudant-discovery'),
        'close' => __('Fermer', 'taroudant-discovery'),
    ));
    $map_context = is_page_template('page-tourism-map.php') || is_front_page()
        || is_singular(array('destination', 'td_stay', 'td_activity'))
        || is_post_type_archive(array('destination', 'td_stay', 'td_activity'))
        || is_tax(array('destination_zone', 'destination_category', 'destination_commune', 'stay_zone', 'stay_category', 'stay_commune', 'activity_zone', 'activity_category', 'activity_commune'));
    if ($map_context) {
        wp_enqueue_style('leaflet','https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',array(),'1.9.4');
        wp_enqueue_script('leaflet','https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',array(),'1.9.4',true);
        wp_enqueue_style('leaflet-markercluster','https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css',array('leaflet'),'1.5.3');
        wp_enqueue_style('leaflet-markercluster-default','https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css',array('leaflet-markercluster'),'1.5.3');
        wp_enqueue_script('leaflet-markercluster','https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js',array('leaflet'),'1.5.3',true);
        wp_enqueue_script('td-map',get_template_directory_uri().'/assets/js/map.js',array('leaflet','leaflet-markercluster'),TD_VERSION,true);
        wp_localize_script('td-map','tdMapConfig',array(
            'endpoint'=>esc_url_raw(rest_url('taroudant/v1/map-items')),
            'boundary'=>esc_url_raw(get_template_directory_uri().'/assets/data/taroudant-province.geojson'),
            'origin'=>array('lat'=>30.4711,'lng'=>-8.8778,'label'=>'Taroudant'),
            'labels'=>array(
                'loading'=>__('Chargement des lieux…','taroudant-discovery'),
                'empty'=>__('Aucun lieu publié avec des coordonnées vérifiées pour le moment. Ajoutez des coordonnées dans l’éditeur correspondant pour afficher un repère.','taroudant-discovery'),
                'error'=>__('Les données de la carte n’ont pas pu être chargées. Réessayez plus tard.','taroudant-discovery'),
                'plan'=>__('Plan', 'taroudant-discovery'),
                'satellite'=>__('Satellite', 'taroudant-discovery'),
                'relief'=>__('Relief', 'taroudant-discovery'),
                'layers'=>__('Fond de carte', 'taroudant-discovery'),
                'fullscreen'=>__('Plein écran', 'taroudant-discovery'),
                'fullscreenExit'=>__('Quitter le plein écran', 'taroudant-discovery'),
                'locate'=>__('Ma position', 'taroudant-discovery'),
                'locateDenied'=>__('Position indisponible ou refusée', 'taroudant-discovery'),
                'resetView'=>__('Recentrer sur la province', 'taroudant-discovery'),
                'origin'=>__('Départ : Taroudant', 'taroudant-discovery'),
                'destination'=>__('Destination', 'taroudant-discovery'),
            )
        ));
    }
    if(is_post_type_archive('td_photo')||is_singular('td_photo'))wp_enqueue_script('td-gallery',get_template_directory_uri().'/assets/js/gallery.js',array(),TD_VERSION,true);
}
add_action('wp_enqueue_scripts','td_assets');

function td_customize_register($customize) {
    $customize->add_section('td_homepage',array('title'=>__('Page d’accueil','taroudant-discovery'),'priority'=>35));
    $customize->add_setting('td_hero_image',array('sanitize_callback'=>'esc_url_raw'));
    $customize->add_control(new WP_Customize_Image_Control($customize,'td_hero_image',array('label'=>__('Photographie principale de l’accueil','taroudant-discovery'),'section'=>'td_homepage','settings'=>'td_hero_image')));
    $customize->add_section('td_contact',array('title'=>__('Formulaire de contact','taroudant-discovery'),'priority'=>36));
    $customize->add_setting('td_contact_email',array('default'=>get_option('admin_email'),'sanitize_callback'=>'sanitize_email'));
    $customize->add_control('td_contact_email',array('type'=>'email','label'=>__('Destinataire des messages','taroudant-discovery'),'description'=>__('Adresse e-mail qui reçoit les messages du formulaire public.','taroudant-discovery'),'section'=>'td_contact'));
}
add_action('customize_register','td_customize_register');

function td_widgets() { register_sidebar(array('name'=>__('Pied de page','taroudant-discovery'),'id'=>'footer-1','before_widget'=>'<section class="footer-widget">','after_widget'=>'</section>','before_title'=>'<h3>','after_title'=>'</h3>')); }
add_action('widgets_init','td_widgets');

function td_excerpt_length($length) { return 26; }
add_filter('excerpt_length','td_excerpt_length',99);

/** Server-side filters for destination and directory archives. */
function td_archive_query($query) {
    if (is_admin() || !$query->is_main_query()) return;

    $directory = array(
        'td_stay' => array('stay_category','stay_zone','stay_commune'),
        'td_activity' => array('activity_category','activity_zone','activity_commune'),
    );
    $directory_type = '';
    foreach ($directory as $post_type => $taxonomies) {
        if ($query->is_post_type_archive($post_type) || $query->is_tax($taxonomies)) { $directory_type = $post_type; break; }
    }

    if ($query->is_post_type_archive('destination') || $query->is_tax(array('destination_zone','destination_category','destination_commune')) || $directory_type) {
        $query->set('posts_per_page', 12);
    }

    if ($directory_type) {
        $taxonomies = $directory[$directory_type];
        $tax_query = $query->get('tax_query');
        $tax_query = is_array($tax_query) ? $tax_query : array();
        $category = isset($_GET['category']) ? sanitize_title(wp_unslash($_GET['category'])) : '';
        $zone = isset($_GET['zone']) ? sanitize_title(wp_unslash($_GET['zone'])) : '';
        if ($category && $query->is_post_type_archive($directory_type)) {
            $tax_query[] = array('taxonomy'=>$taxonomies[0],'field'=>'slug','terms'=>$category);
        }
        if ($zone) $tax_query[] = array('taxonomy'=>$taxonomies[1],'field'=>'slug','terms'=>$zone);
        if ($tax_query) $query->set('tax_query', $tax_query);
        return;
    }

    if ($query->is_post_type_archive('destination')) {
        $tax_query = array();
        $cat = isset($_GET['category']) ? sanitize_title(wp_unslash($_GET['category'])) : '';
        $zone = isset($_GET['zone']) ? sanitize_title(wp_unslash($_GET['zone'])) : '';
        $commune = isset($_GET['commune']) ? sanitize_title(wp_unslash($_GET['commune'])) : '';
        if ($cat) $tax_query[] = array('taxonomy'=>'destination_category','field'=>'slug','terms'=>$cat);
        if ($zone) $tax_query[] = array('taxonomy'=>'destination_zone','field'=>'slug','terms'=>$zone);
        if ($commune) $tax_query[] = array('taxonomy'=>'destination_commune','field'=>'slug','terms'=>$commune);
        if ($tax_query) $query->set('tax_query', $tax_query);
        $orderby = isset($_GET['orderby']) ? sanitize_key(wp_unslash($_GET['orderby'])) : '';
        if ($orderby === 'title') { $query->set('orderby','title'); $query->set('order','ASC'); }
        elseif ($orderby === 'recent') { $query->set('orderby','date'); $query->set('order','DESC'); }
    }
}
add_action('pre_get_posts','td_archive_query');

/** Reuse directory archive templates for their taxonomy archives. */
function td_directory_template($template) {
    if (is_tax(array('stay_category','stay_zone','stay_commune'))) return get_template_directory() . '/archive-td_stay.php';
    if (is_tax(array('activity_category','activity_zone','activity_commune'))) return get_template_directory() . '/archive-td_activity.php';
    return $template;
}
add_filter('template_include','td_directory_template');

/** French document titles for search, 404 and photo archive. */
function td_document_title_parts($parts) {
    if (is_search()) $parts['title'] = sprintf(__('Résultats pour « %s »', 'taroudant-discovery'), get_search_query());
    elseif (is_404()) $parts['title'] = __('Page introuvable', 'taroudant-discovery');
    elseif (is_post_type_archive('td_photo')) $parts['title'] = __('Photothèque', 'taroudant-discovery');
    return $parts;
}
add_filter('document_title_parts', 'td_document_title_parts');

/** Register a lightweight "featured" query flag via REST for future use. */
function td_body_class($classes) {
    if (is_singular('destination')) $classes[] = 'td-destination-single';
    if (is_singular('td_stay') || is_post_type_archive('td_stay') || is_tax(array('stay_category','stay_zone','stay_commune'))) $classes[] = 'td-stay-directory';
    if (is_singular('td_activity') || is_post_type_archive('td_activity') || is_tax(array('activity_category','activity_zone','activity_commune'))) $classes[] = 'td-activity-directory';
    return $classes;
}
add_filter('body_class','td_body_class');

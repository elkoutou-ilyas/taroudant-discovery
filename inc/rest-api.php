<?php
if (!defined('ABSPATH')) { exit; }
function td_rest_register() {
    register_rest_route('taroudant/v1','/destinations',array('methods'=>'GET','callback'=>'td_rest_destinations','permission_callback'=>'__return_true'));
    register_rest_route('taroudant/v1','/map-items',array('methods'=>'GET','callback'=>'td_rest_map_items','permission_callback'=>'__return_true'));
}
add_action('rest_api_init','td_rest_register');

/** Shared record formatter for the unified map (destinations + stays + activities). */
function td_rest_map_record($p, $type) {
    $lat=get_post_meta($p->ID,'td_latitude',true); $lng=get_post_meta($p->ID,'td_longitude',true);
    if($lat===''||$lng===''||abs((float)$lat)>90||abs((float)$lng)>180)return null;
    $dec=function($s){ return html_entity_decode((string)$s, ENT_QUOTES, 'UTF-8'); };
    if($type==='stay'){$cat_tax='stay_category';$zone_tax='stay_zone';$commune_tax='stay_commune';}
    elseif($type==='activity'){$cat_tax='activity_category';$zone_tax='activity_zone';$commune_tax='activity_commune';}
    else{$cat_tax='destination_category';$zone_tax='destination_zone';$commune_tax='destination_commune';}
    $cat_terms=wp_get_post_terms($p->ID,$cat_tax); $zone_terms=wp_get_post_terms($p->ID,$zone_tax); $commune_terms=wp_get_post_terms($p->ID,$commune_tax);
    $cat_names=is_wp_error($cat_terms)?array():array_map($dec,wp_list_pluck($cat_terms,'name'));
    $commune_names=is_wp_error($commune_terms)?array():array_map($dec,wp_list_pluck($commune_terms,'name'));
    $zone_names=is_wp_error($zone_terms)?array():array_map($dec,wp_list_pluck($zone_terms,'name'));
    $item=array(
        'id'=>$p->ID,'type'=>$type,'title'=>$dec(get_the_title($p)),'url'=>get_permalink($p),
        'excerpt'=>$dec(wp_strip_all_tags(get_the_excerpt($p))),
        'image'=>get_the_post_thumbnail_url($p,'medium_large') ?: esc_url_raw(get_post_meta($p->ID,'td_remote_image_url',true)),
        'latitude'=>(float)$lat,'longitude'=>(float)$lng,
        'location'=>$dec(get_post_meta($p->ID,'td_location_label',true)),
        'route_url'=>td_gmaps_directions_url($lat,$lng),
        'category'=>implode(', ',$cat_names),'category_slug'=>!is_wp_error($cat_terms)&&$cat_terms?$cat_terms[0]->slug:'',
        'commune'=>implode(', ',$commune_names),'commune_slug'=>!is_wp_error($commune_terms)&&$commune_terms?$commune_terms[0]->slug:'',
        'zone'=>implode(', ',$zone_names),'zone_slug'=>!is_wp_error($zone_terms)&&$zone_terms?$zone_terms[0]->slug:'',
        'verification'=>get_post_meta($p->ID,'td_verification_level',true) ?: 'verified',
        'featured'=>get_post_meta($p->ID,'td_featured',true)==='1',
        'offbeat'=>get_post_meta($p->ID,'td_offbeat',true)==='1',
    );
    if($type==='destination'){
        $item['elevation']=get_post_meta($p->ID,'td_elevation_m',true)!==''?(int)get_post_meta($p->ID,'td_elevation_m',true):null;
        $item['route_distance_km']=get_post_meta($p->ID,'td_route_distance_km',true);
        $item['route_duration_min']=(int)get_post_meta($p->ID,'td_route_duration_min',true);
    }elseif($type==='stay'){
        $item['phone']=$dec(get_post_meta($p->ID,'td_phone',true));
        $item['website']=esc_url_raw(get_post_meta($p->ID,'td_website',true));
        $item['services']=$dec(get_post_meta($p->ID,'td_services',true));
    }else{
        $item['mode']=$dec(get_post_meta($p->ID,'td_activity_mode',true) ?: 'independent');
        $item['duration']=$dec(get_post_meta($p->ID,'td_duration',true));
        $item['provider']=$dec(get_post_meta($p->ID,'td_provider',true));
    }
    return $item;
}

/** All geolocated content in one payload, filtered by unified map controls. */
function td_rest_map_items($request) {
    $type=sanitize_key($request->get_param('type') ?: 'all');
    $category=sanitize_title($request->get_param('category') ?: '');
    $commune=sanitize_title($request->get_param('commune') ?: '');
    $zone=sanitize_title($request->get_param('zone') ?: '');
    $search=sanitize_text_field($request->get_param('search') ?: '');
    $post_types=array('destination'=>'destination','stay'=>'td_stay','activity'=>'td_activity');
    $types=array('destination','stay','activity');
    if($type!=='all'&&isset($post_types[$type]))$types=array($type);
    $out=array();
    foreach($types as $label){
        $post_type=$post_types[$label];
        $taxonomies=array('destination'=>array('destination_category','destination_zone','destination_commune'),'stay'=>array('stay_category','stay_zone','stay_commune'),'activity'=>array('activity_category','activity_zone','activity_commune'));
        $args=array('post_type'=>$post_type,'post_status'=>'publish','posts_per_page'=>500,'orderby'=>'title','order'=>'ASC','no_found_rows'=>true);
        if($search)$args['s']=$search;
        $tax_query=array('relation'=>'AND');
        foreach(array(0=>$category,1=>$zone,2=>$commune) as $index=>$value){
            if($value)$tax_query[]=array('taxonomy'=>$taxonomies[$label][$index],'field'=>'slug','terms'=>$value);
        }
        if(count($tax_query)>1)$args['tax_query']=$tax_query;
        $q=new WP_Query($args);
        foreach($q->posts as $p){
            // When a category filter is active, ignore records that have no such term (AND across types is handled per type).
            $record=td_rest_map_record($p,$label);
            if($record)$out[]=$record;
        }
    }
    return rest_ensure_response($out);
}
function td_rest_destinations($request) {
    $args=array('post_type'=>'destination','post_status'=>'publish','posts_per_page'=>500,'orderby'=>'title','order'=>'ASC','no_found_rows'=>true);
    $commune=sanitize_text_field($request->get_param('commune')); $category=sanitize_text_field($request->get_param('category')); $zone=sanitize_text_field($request->get_param('zone')); $search=sanitize_text_field($request->get_param('search')); $featured=$request->get_param('featured'); $offbeat=$request->get_param('offbeat');
    if($commune) $args['tax_query'][]=array('taxonomy'=>'destination_commune','field'=>'slug','terms'=>$commune);
    if($category) $args['tax_query'][]=array('taxonomy'=>'destination_category','field'=>'slug','terms'=>$category);
    if($zone) $args['tax_query'][]=array('taxonomy'=>'destination_zone','field'=>'slug','terms'=>$zone);
    if($search) $args['s']=$search;
    foreach(array('featured'=>'td_featured','offbeat'=>'td_offbeat') as $param=>$meta_key){ if($request->get_param($param)!==null && $request->get_param($param)!==''){ $args['meta_query'][]=array('key'=>$meta_key,'value'=>sanitize_text_field($request->get_param($param)),'compare'=>'='); } }
    $q=new WP_Query($args); $out=array();
    foreach($q->posts as $p){
        $lat=get_post_meta($p->ID,'td_latitude',true);$lng=get_post_meta($p->ID,'td_longitude',true);
        if($lat===''||$lng===''||abs((float)$lat)>90||abs((float)$lng)>180)continue;
        $dec=function($s){ return html_entity_decode((string)$s, ENT_QUOTES, 'UTF-8'); };
        $terms=wp_get_post_terms($p->ID,'destination_category',array('fields'=>'names'));
        $communes=wp_get_post_terms($p->ID,'destination_commune',array('fields'=>'names'));
        $zones=wp_get_post_terms($p->ID,'destination_zone',array('fields'=>'names'));
        $terms=is_wp_error($terms)?array():array_map($dec,$terms);
        $communes=is_wp_error($communes)?array():array_map($dec,$communes);
        $zones=is_wp_error($zones)?array():array_map($dec,$zones);
        $cat_terms=wp_get_post_terms($p->ID,'destination_category');
        $commune_terms=wp_get_post_terms($p->ID,'destination_commune');
        $zone_terms=wp_get_post_terms($p->ID,'destination_zone');
        $location=get_post_meta($p->ID,'td_location_label',true);
        $route_url='https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($lat.','.$lng);
        $source=get_post_meta($p->ID,'td_source_url',true);
        $out[]=array(
            'id'=>$p->ID,'title'=>$dec(get_the_title($p)),'url'=>get_permalink($p),
            'excerpt'=>$dec(wp_strip_all_tags(get_the_excerpt($p))),
            'image'=>get_the_post_thumbnail_url($p,'medium_large') ?: esc_url_raw(get_post_meta($p->ID,'td_remote_image_url',true)),
            'latitude'=>(float)$lat,'longitude'=>(float)$lng,
            'elevation'=>get_post_meta($p->ID,'td_elevation_m',true)!==''?(int)get_post_meta($p->ID,'td_elevation_m',true):null,
            'location'=>$dec($location),'route_url'=>$route_url,
            'category'=>implode(', ',$terms),'category_slug'=>!is_wp_error($cat_terms)&&$cat_terms?$cat_terms[0]->slug:'',
            'commune'=>implode(', ',$communes),'commune_slug'=>!is_wp_error($commune_terms)&&$commune_terms?$commune_terms[0]->slug:'',
            'zone'=>implode(', ',$zones),'zone_slug'=>!is_wp_error($zone_terms)&&$zone_terms?$zone_terms[0]->slug:'',
            'verification'=>get_post_meta($p->ID,'td_verification_level',true) ?: 'verified',
            'featured'=>get_post_meta($p->ID,'td_featured',true)==='1',
            'offbeat'=>get_post_meta($p->ID,'td_offbeat',true)==='1',
            'route_distance_km'=>get_post_meta($p->ID,'td_route_distance_km',true),
            'route_duration_min'=>(int)get_post_meta($p->ID,'td_route_duration_min',true),
            'source'=>$source
        );
    }
    return rest_ensure_response($out);
}

<?php
if (!defined('ABSPATH')) { exit; }
function td_starter_page($slug,$title,$content){$found=get_page_by_path($slug);if($found)return $found->ID;$id=wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title,'post_content'=>$content));return is_wp_error($id)?0:$id;}
function td_starter_photo($slug,$title,$caption,$image,$source,$author,$license,$period){if(get_page_by_path($slug,OBJECT,'td_photo'))return;$id=wp_insert_post(array('post_type'=>'td_photo','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title,'post_excerpt'=>$caption,'post_content'=>'<p>'.esc_html($caption).'</p>'));if(is_wp_error($id))return;update_post_meta($id,'td_remote_image_url',esc_url_raw($image));update_post_meta($id,'td_image_source_url',esc_url_raw($source));update_post_meta($id,'td_photographer',sanitize_text_field($author));update_post_meta($id,'td_license',sanitize_text_field($license));update_post_meta($id,'td_image_period',sanitize_text_field($period));update_post_meta($id,'td_verified_on','2026-12-15');}

/** Runs the whole starter installation. Kept separate so it can be called from CLI/tests. */
function td_run_starter_content(){
    td_seed_hcp_communes();
    td_seed_tourism_zones();
    $home=td_starter_page('accueil','Accueil','<p>Un guide pour découvrir les paysages, le patrimoine et les récits de la province de Taroudant. Les informations de chaque fiche indiquent leurs sources.</p><p><a href="/destinations/">Parcourir les destinations</a> · <a href="/tourism-map/">Voir la carte</a></p>');
    $map=td_starter_page('tourism-map','Carte touristique','<p>Recherchez les lieux publiés et filtrez-les par catégorie, commune ou zone géographique. Les repères apparaissent seulement lorsque des coordonnées vérifiées sont renseignées.</p>');
    if($map)update_post_meta($map,'_wp_page_template','page-tourism-map.php');
    $communes=td_starter_page('communes-et-villages','Communes et villages','<h2>Les 89 communes de la province</h2><p>Cette liste administrative suit les publications du Haut-Commissariat au Plan (RGPH 2024). Les fiches touristiques sont enrichies avec des lieux, des routes et des photographies à mesure que les sources locales sont vérifiées.</p><p><a href="https://www.hcp.ma/region-agadir/Caracteristiques-de-la-population-RGPH-2024-Province-Taroudannt_a202.html" target="_blank" rel="noopener">Consulter le registre et les cartes du HCP</a></p>[td_commune_directory]');
    $about=td_starter_page('a-propos','À propos','<h2>Un guide à construire avec des sources</h2><p>Taroudant Discovery est un mini-projet CMS consacré aux lieux et aux récits de la province. Les fiches sont gérées dans WordPress afin de pouvoir être complétées et corrigées par les éditeurs.</p><p>Les pages touristiques officielles présentent Taroudant pour ses remparts, ses traditions artisanales et son contexte entre montagnes. Consultez les références de chaque fiche avant de planifier un déplacement.</p><p><a href="https://www.visitmorocco.com/fr/voyage/taroudant" rel="nofollow noopener" target="_blank">Référence touristique officielle : Visit Morocco</a></p>');
    $heritage=td_starter_page('patrimoine','Histoire et patrimoine','<h2>Patrimoine bâti et mémoire locale</h2><p>Les remparts et la médina font partie des éléments mis en avant dans les présentations touristiques de Taroudant. Cette page est conçue pour accueillir des notices documentées, des photographies autorisées et des témoignages clairement identifiés.</p><p>Avant publication, ajoutez pour chaque fait historique une référence bibliographique ou institutionnelle. Distinguez les traditions orales des éléments établis par les sources.</p><p><a href="https://www.visitmorocco.com/en/travel/taroudant" rel="nofollow noopener" target="_blank">Voir la présentation de Taroudant sur Visit Morocco</a></p>');
    $nature=td_starter_page('nature-et-oasis','Nature et oasis','<h2>Des paysages variés</h2><p>Les sources touristiques régionales présentent les paysages de Taroudant entre Haut Atlas, Anti-Atlas et vallées du Souss. L’oasis de Tiout est une destination nature régulièrement proposée au départ de la ville.</p><p>Vérifiez les conditions d’accès et de sécurité auprès de sources locales avant de publier des conseils de randonnée ou des informations saisonnières.</p><p><a href="https://www.visitmorocco.com/en/travel/taroudant/nature" rel="nofollow noopener" target="_blank">Référence : Visit Morocco — Nature in Taroudant</a></p>');
    $contact=td_starter_page('contact','Contact','<p>Une correction, une source locale ou une proposition de destination ? Envoyez un message à l’équipe éditoriale.</p>' . "\n" . '[td_contact_form]');
    $suggest=td_starter_page('proposer-un-lieu','Proposer un lieu','<h2>Partagez un lieu à vérifier</h2><p>Les propositions sont relues avant publication. Ajoutez une source et, si possible, un repère cartographique.</p>[td_destination_suggestion_form]');

    // Licensed photo records (historical and contemporary views).
    td_starter_photo('rucher-inzerki','Rucher d’Inzerki','Vue du rucher collectif d’Inzerki, dans la province de Taroudant.','https://upload.wikimedia.org/wikipedia/commons/thumb/9/9d/Inzerki3.jpg/1280px-Inzerki3.jpg','https://commons.wikimedia.org/wiki/File:Inzerki3.jpg','Argana92','CC0 1.0','Photographie · 2010');
    td_starter_photo('kasbah-taliouine-2013','Kasbah du Glaoui · Taliouine · 2013','Vue extérieure de la Kasbah du Glaoui à Taliouine, photographie datée de mars 2013.','https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/Taliouine_Kasbah_05.JPG/1280px-Taliouine_Kasbah_05.JPG','https://commons.wikimedia.org/wiki/File:Taliouine_Kasbah_05.JPG','Julian Nyča','CC BY-SA 3.0','Photographie · 2013');
    td_starter_photo('remparts-taroudant-1998','Taroudant · porte de la ville · 1998','Vue de la porte de la ville, datée de 1998 sur Wikimedia Commons.','https://upload.wikimedia.org/wikipedia/commons/thumb/4/49/Taroudant1998.jpg/1280px-Taroudant1998.jpg','https://commons.wikimedia.org/wiki/File:Taroudant1998.jpg','Togodumnus','CC BY-SA 3.0','Historique · 1998');
    td_starter_photo('remparts-taroudant-2016','Remparts de Taroudant · 2016','Photographie des remparts prise en mai 2016.','https://upload.wikimedia.org/wikipedia/commons/thumb/b/b4/Taroudant_Walls_-_May_2016.jpg/1280px-Taroudant_Walls_-_May_2016.jpg','https://commons.wikimedia.org/wiki/File:Taroudant_Walls_-_May_2016.jpg','Hamza Izourane','CC BY-SA 4.0','Contemporaine · 2016');
    td_starter_photo('remparts-taroudant-archive','Taroudant · muraille orientale · archive','Diapositive historique de Leo Wehrli montrant la muraille orientale de Taroudant.','https://upload.wikimedia.org/wikipedia/commons/thumb/a/aa/ETH-BIB-Taroudant%2C_%C3%B6stliche_Stadtmauer_und_Atlas%2C_von_S%C3%BCden-Dia_247-09130.tif/lossy-page1-1280px-ETH-BIB-Taroudant%2C_%C3%B6stliche_Stadtmauer_und_Atlas%2C_von_S%C3%BCden-Dia_247-09130.tif.jpg','https://commons.wikimedia.org/wiki/File:ETH-BIB-Taroudant,_%C3%B6stliche_Stadtmauer_und_Atlas,_von_S%C3%BCden-Dia_247-09130.tif','Leo Wehrli','CC BY-SA 4.0','Historique');
    td_starter_photo('oasis-tioute-2012','Oasis de Tioute · 2012','Photographie de la palmeraie de Tioute datée de 2012.','https://upload.wikimedia.org/wikipedia/commons/thumb/8/85/Oasis_Tiout%2C_Taroudant_province%2C_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg/1280px-Oasis_Tiout%2C_Taroudant_province%2C_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg','https://commons.wikimedia.org/wiki/File:Oasis_Tiout,_Taroudant_province,_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg','طالب الجنان','CC BY-SA 4.0','Contemporaine · 2012');
    td_starter_photo('safran-taliouine-2019','Safran de Taliouine · 2019','Fleur de Crocus sativus à Taliouine, photographie datée de novembre 2019.','https://upload.wikimedia.org/wikipedia/commons/thumb/3/32/Crocus_sativus%2C_Taliouine%2C_Morocco_01.jpg/1280px-Crocus_sativus%2C_Taliouine%2C_Morocco_01.jpg','https://commons.wikimedia.org/wiki/File:Crocus_sativus,_Taliouine,_Morocco_01.jpg','Francois Rodolphe INGOLD','CC BY 4.0','Contemporaine · 2019');
    td_starter_photo('lac-ifni-2015','Lac d’Ifni · 2015','Lac d’Ifni dans la province de Taroudant, photographie datée d’août 2015.','https://upload.wikimedia.org/wikipedia/commons/thumb/e/e7/Lake_Ifni.jpg/1280px-Lake_Ifni.jpg','https://commons.wikimedia.org/wiki/File:Lake_Ifni.jpg','Anass ERRIHANI','CC BY-SA 4.0','Contemporaine · 2015');
    td_starter_photo('puits-aoulouz-2015','Puits traditionnel · Aoulouz · 2015','Puits traditionnel à Aoulouz, dans la vallée de l’Aoulouz, photographie datée de mai 2015.','https://upload.wikimedia.org/wikipedia/commons/thumb/3/32/The_well_-_Aoulouz%2C_Morocco.jpg/1280px-The_well_-_Aoulouz%2C_Morocco.jpg','https://commons.wikimedia.org/wiki/File:The_well_-_Aoulouz,_Morocco.jpg','Yusuf.marokkaner','CC BY-SA 4.0','Contemporaine · 2015');
    td_starter_photo('massif-siroua-2007','Massif du Siroua · 2007','Le massif volcanique du Siroua entre Haut Atlas et Anti-Atlas, photographie datée de mai 2007.','https://upload.wikimedia.org/wikipedia/commons/thumb/0/0c/Massif_du_Siroua.JPG/1280px-Massif_du_Siroua.JPG','https://commons.wikimedia.org/wiki/File:Massif_du_Siroua.JPG','Fabrice Cadou','CC BY-SA 3.0','Contemporaine · 2007');
    td_starter_photo('irherm-2015','Irherm (Igherm) · 2015','Vue d’Irherm dans l’Anti-Atlas, photographie datée d’octobre 2015.','https://upload.wikimedia.org/wikipedia/commons/c/c2/0682-078-PA214001_Crop.jpg','https://commons.wikimedia.org/wiki/File:0682-078-PA214001_Crop.jpg','MarokkoErfahren','CC BY-SA 4.0','Contemporaine · 2015');
    td_starter_photo('argana-2013','Argana · 2013','Illustration d’Argana issue de l’article Wikipédia de la commune, photographie datée de mai 2013.','https://upload.wikimedia.org/wikipedia/commons/thumb/3/38/ARGANA.jpg/1280px-ARGANA.jpg','https://commons.wikimedia.org/wiki/File:ARGANA.jpg','Salwa Jamal Eddine BOUZENDAGA','CC BY-SA 4.0','Contemporaine · 2013');
    td_starter_photo('tizi-ntest-2008','Col du Tizi n’Test · 2008','Vue vers le sud depuis le col du Tizi n’Test, dans le Haut Atlas, photographie datée de mars 2008.','https://upload.wikimedia.org/wikipedia/commons/thumb/a/ae/Tizi-n-Test_Marokko.jpg/1280px-Tizi-n-Test_Marokko.jpg','https://commons.wikimedia.org/wiki/File:Tizi-n-Test_Marokko.jpg','Alexander Leisser','CC BY-SA 4.0','Contemporaine · 2008');
    td_starter_photo('ait-abdallah-2014','Aït Abdallah · 2014','Village et reliefs d’Aït Abdallah dans l’Anti-Atlas, province de Taroudant, photographie datée de décembre 2014.','https://upload.wikimedia.org/wikipedia/commons/thumb/3/39/A%C3%AFt_Abdallah_CF9A9849.jpg/1280px-A%C3%AFt_Abdallah_CF9A9849.jpg','https://commons.wikimedia.org/wiki/File:A%C3%AFt_Abdallah_CF9A9849.jpg','Christian Pirkl','CC BY-SA 4.0','Contemporaine · 2014');
    td_starter_photo('assads-2000','Assads · village de l’Anti-Atlas · 2000','Vue du village d’Assads dans l’Anti-Atlas, photographie datée d’août 2000.','https://upload.wikimedia.org/wikipedia/commons/c/cc/Assads.jpg','https://commons.wikimedia.org/wiki/File:Assads.jpg','BlackDot','Public domain','Contemporaine · 2000');
    td_starter_photo('imoulass-2021','Commune d’Imoulass · 2021','Siège de la commune rurale d’Imoulass, photographie datée de mars 2021.','https://upload.wikimedia.org/wikipedia/commons/thumb/3/3d/Commune_Imoulass_-_2021.jpg/1280px-Commune_Imoulass_-_2021.jpg','https://commons.wikimedia.org/wiki/File:Commune_Imoulass_-_2021.jpg','Hamza Izourane','CC BY-SA 4.0','Contemporaine · 2021');
    td_starter_photo('tamaloukte-2021','Douar Hanouane · Tamaloukte · 2021','Village de Douar Hanouane dans la commune de Tamaloukte, province de Taroudant, photographie datée de mars 2021.','https://upload.wikimedia.org/wikipedia/commons/thumb/9/9f/Douar_Hanouane_-_Commune_Tamaloukt_-_Province_de_Taroudant.jpg/1280px-Douar_Hanouane_-_Commune_Tamaloukt_-_Province_de_Taroudant.jpg','https://commons.wikimedia.org/wiki/File:Douar_Hanouane_-_Commune_Tamaloukt_-_Province_de_Taroudant.jpg','Hamza Izourane','CC BY-SA 4.0','Contemporaine · 2021');
    td_starter_photo('tafraouten-2020','Douar Tamsoult · Tafraouten · 2020','Village de Douar Tamsoult dans la commune rurale de Tafraouten, photographie datée de septembre 2020.','https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/Douar_Tamsoult_Commune_rurale_Tafraouten_-_2020.jpg/1280px-Douar_Tamsoult_Commune_rurale_Tafraouten_-_2020.jpg','https://commons.wikimedia.org/wiki/File:Douar_Tamsoult_Commune_rurale_Tafraouten_-_2020.jpg','Hamza Izourane','CC BY-SA 4.0','Contemporaine · 2020');
    td_starter_photo('place-asarag-2021','Place Assarag · Taroudant · 2021','Place Assarag au cœur de la médina de Taroudant, photographie datée de février 2021.','https://upload.wikimedia.org/wikipedia/commons/thumb/7/7a/Place_Assarag_%2812-02-2021%29.jpg/1280px-Place_Assarag_%2812-02-2021%29.jpg','https://commons.wikimedia.org/wiki/File:Place_Assarag_(12-02-2021).jpg','Hamza Izourane','CC BY-SA 4.0','Contemporaine · 2021');
    td_starter_photo('toubkal-2022','Massif du Toubkal · 2022','Randonneurs dans le massif du Toubkal, parc national du Toubkal, photographie datée d’octobre 2022.','https://upload.wikimedia.org/wikipedia/commons/thumb/5/56/Jebel_Toubkal_and_a_group_of_hikers.jpg/1280px-Jebel_Toubkal_and_a_group_of_hikers.jpg','https://commons.wikimedia.org/wiki/File:Jebel_Toubkal_and_a_group_of_hikers.jpg','Kurinurm','CC BY-SA 4.0','Contemporaine · 2022');
    td_starter_photo('oulad-berhil-2013','Oulad Berhil · 2013','Rue principale d’Oulad Berhil, province de Taroudant, photographie datée d’avril 2013.','https://upload.wikimedia.org/wikipedia/commons/thumb/0/0e/Morocco%2C_Souss-Massa-Draa_Region%2C_Taroudant_Province%2C_Oulad_Berhil.JPG/1280px-Morocco%2C_Souss-Massa-Draa_Region%2C_Taroudant_Province%2C_Oulad_Berhil.JPG','https://commons.wikimedia.org/wiki/File:Morocco,_Souss-Massa-Draa_Region,_Taroudant_Province,_Oulad_Berhil.JPG','Vincent van Zeijst','CC BY-SA 3.0','Contemporaine · 2013');
    td_starter_photo('lac-ifni-toubkal-2022','Lac d’Ifni · commune de Toubkal · 2022','Le lac d’Ifni dans la commune de Toubkal, Haut Atlas, photographie datée d’août 2022.','https://upload.wikimedia.org/wikipedia/commons/thumb/6/63/Lake_Ifni_in_the_Toubkal_commune%2C_High_Atlas%2C_Morocco.jpg/1280px-Lake_Ifni_in_the_Toubkal_commune%2C_High_Atlas%2C_Morocco.jpg','https://commons.wikimedia.org/wiki/File:Lake_Ifni_in_the_Toubkal_commune,_High_Atlas,_Morocco.jpg','Mounir Neddi','CC BY-SA 4.0','Contemporaine · 2022');
    td_starter_photo('remparts-taroudant-2026','Tour des remparts de Taroudant · 2026','Une tour de l’enceinte de Taroudant, photographie datée d’octobre 2026.','https://upload.wikimedia.org/wikipedia/commons/thumb/6/63/One_of_the_towers_of_the_Taroudant_wall.jpg/1280px-One_of_the_towers_of_the_Taroudant_wall.jpg','https://commons.wikimedia.org/wiki/File:One_of_the_towers_of_the_Taroudant_wall.jpg','JBPedia','CC BY-SA 4.0','Contemporaine · 2026');

    // Sourced destinations plus the accommodation / activity directory.
    $destinations_count=td_seed_destinations();
    td_seed_directory();

    if($home){update_option('show_on_front','page');update_option('page_on_front',$home);}
    update_option('blogname','Taroudant Discovery');
    update_option('blogdescription','Guide de découverte de la province de Taroudant');
    $menu_name='Taroudant Discovery';$menu=wp_get_nav_menu_object($menu_name);$menu_id=$menu?$menu->term_id:wp_create_nav_menu($menu_name);
    if(!is_wp_error($menu_id)){
        // Menu principal ordonné : Accueil, Destinations, Hébergements, Activités, Carte, Communes, Photothèque, À propos, Proposer un lieu (CTA).
        $desired=array();
        if($home)$desired[]=array('title'=>get_the_title($home),'object'=>'page','object_id'=>$home,'type'=>'post_type','url'=>'','classes'=>'');
        $desired[]=array('title'=>__('Destinations','taroudant-discovery'),'object'=>'','object_id'=>0,'type'=>'custom','url'=>get_post_type_archive_link('destination'),'classes'=>'');
        $desired[]=array('title'=>__('Hébergements','taroudant-discovery'),'object'=>'','object_id'=>0,'type'=>'custom','url'=>td_stays_url(),'classes'=>'');
        $desired[]=array('title'=>__('Activités','taroudant-discovery'),'object'=>'','object_id'=>0,'type'=>'custom','url'=>td_activities_url(),'classes'=>'');
        if($map)$desired[]=array('title'=>get_the_title($map),'object'=>'page','object_id'=>$map,'type'=>'post_type','url'=>'','classes'=>'');
        if($communes)$desired[]=array('title'=>get_the_title($communes),'object'=>'page','object_id'=>$communes,'type'=>'post_type','url'=>'','classes'=>'');
        $desired[]=array('title'=>__('Photothèque','taroudant-discovery'),'object'=>'','object_id'=>0,'type'=>'custom','url'=>get_post_type_archive_link('td_photo'),'classes'=>'');
        if($about)$desired[]=array('title'=>get_the_title($about),'object'=>'page','object_id'=>$about,'type'=>'post_type','url'=>'','classes'=>'');
        if($suggest)$desired[]=array('title'=>get_the_title($suggest),'object'=>'page','object_id'=>$suggest,'type'=>'post_type','url'=>'','classes'=>'menu-item-cta');
        $existing=wp_get_nav_menu_items($menu_id,array('post_status'=>'publish'));
        $by_key=array();
        foreach(($existing?:array()) as $ex){
            $key=$ex->object_id?('p'.$ex->object_id):('u'.$ex->url);
            $by_key[$key]=$ex->ID;
        }
        $keep=array();
        $position=1;
        foreach($desired as $item){
            $key=$item['object_id']?('p'.$item['object_id']):('u'.$item['url']);
            $args=array(
                'menu-item-title'=>$item['title'],
                'menu-item-position'=>$position++,
                'menu-item-status'=>'publish',
                'menu-item-classes'=>$item['classes'],
            );
            if($item['type']==='custom'){
                $args['menu-item-url']=$item['url'];$args['menu-item-type']='custom';
            } else {
                $args['menu-item-object']=$item['object'];$args['menu-item-object-id']=$item['object_id'];$args['menu-item-type']=$item['type'];
            }
            $id=!empty($by_key[$key])?wp_update_nav_menu_item($menu_id,(int)$by_key[$key],$args):wp_update_nav_menu_item($menu_id,0,$args);
            if(!is_wp_error($id))$keep[]=(int)$id;
        }
        foreach(($existing?:array()) as $ex){
            if(!in_array((int)$ex->ID,$keep,true))wp_delete_post($ex->ID,true);
        }
        $locations=get_theme_mod('nav_menu_locations',array());$locations['primary']=$menu_id;set_theme_mod('nav_menu_locations',$locations);
    }
    flush_rewrite_rules();
    return $destinations_count;
}

function td_install_starter_content(){
    if(!current_user_can('manage_options'))wp_die(esc_html__('Vous n’êtes pas autorisé à lancer cette installation.','taroudant-discovery'));
    check_admin_referer('td_install_starter');
    td_run_starter_content();
    wp_safe_redirect(add_query_arg('td_starter_done','1',admin_url('tools.php?page=td-starter-content')));exit;
}
add_action('admin_post_td_install_starter','td_install_starter_content');

function td_import_destinations_handler(){
    if(!current_user_can('manage_options'))wp_die(esc_html__('Vous n’êtes pas autorisé à lancer cet import.','taroudant-discovery'));
    check_admin_referer('td_import_destinations');
    $n=td_seed_destinations();
    wp_safe_redirect(add_query_arg('td_import_done',$n,admin_url('tools.php?page=td-starter-content')));exit;
}
add_action('admin_post_td_import_destinations','td_import_destinations_handler');

function td_import_directory_handler(){
    if(!current_user_can('manage_options'))wp_die(esc_html__('Vous n’êtes pas autorisé à lancer cet import.','taroudant-discovery'));
    check_admin_referer('td_import_directory');
    $counts=td_seed_directory();
    wp_safe_redirect(add_query_arg('td_directory_done',$counts['stays'].'-'.$counts['activities'],admin_url('tools.php?page=td-starter-content')));exit;
}
add_action('admin_post_td_import_directory','td_import_directory_handler');

function td_starter_admin_menu(){add_management_page(__('Contenu de départ Taroudant','taroudant-discovery'),__('Taroudant setup','taroudant-discovery'),'manage_options','td-starter-content','td_starter_admin_page');}
add_action('admin_menu','td_starter_admin_menu');
function td_starter_admin_page(){
    if(!current_user_can('manage_options'))return;
    ?><div class="wrap"><h1><?php esc_html_e('Installation Taroudant Discovery','taroudant-discovery'); ?></h1>
    <?php if(isset($_GET['td_starter_done']))echo '<div class="notice notice-success"><p>'.esc_html__('Pages de départ, 89 communes, zones géographiques, photothèque créditée et destinations sourcées prêtes. Vérifiez le contenu et les notes d’itinéraire avant votre présentation.','taroudant-discovery').'</p></div>'; ?>
    <?php if(isset($_GET['td_import_done']))echo '<div class="notice notice-success"><p>'.esc_html(sprintf(__('%d destinations importées ou mises à jour.','taroudant-discovery'),(int)$_GET['td_import_done'])).'</p></div>'; ?>
    <?php if(isset($_GET['td_directory_done'])){ $parts=explode('-',sanitize_text_field(wp_unslash($_GET['td_directory_done']))); echo '<div class="notice notice-success"><p>'.esc_html(sprintf(__('%1$d hébergements et %2$d activités importés ou mis à jour.','taroudant-discovery'),(int)($parts[0]??0),(int)($parts[1]??0))).'</p></div>'; } ?>
    <p><?php esc_html_e('Crée un site de départ en français avec carte interactive, annuaire des 89 communes, page contact, plus de 35 destinations sourcées, un annuaire d’hébergements et d’activités, et des archives photo créditées. Les pages et fiches existantes de même slug sont conservées et mises à jour. Aucune note, aucun prix et aucun horaire ne sont inventés.','taroudant-discovery'); ?></p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="td_install_starter"><?php wp_nonce_field('td_install_starter'); ?><p><button class="button button-primary"><?php esc_html_e('Installer les pages, communes et contenus sourcés','taroudant-discovery'); ?></button></p></form>
    <hr><h2><?php esc_html_e('Mettre à jour uniquement les destinations','taroudant-discovery'); ?></h2><p><?php esc_html_e('Réimporte le jeu de données des destinations (idempotent : les slugs existants sont mis à jour, rien n’est dupliqué).','taroudant-discovery'); ?></p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="td_import_destinations"><?php wp_nonce_field('td_import_destinations'); ?><p><button class="button"><?php esc_html_e('Importer / mettre à jour les destinations','taroudant-discovery'); ?></button></p></form>
    <hr><h2><?php esc_html_e('Mettre à jour l’annuaire hébergements et activités','taroudant-discovery'); ?></h2><p><?php esc_html_e('Réimporte les fiches sourcées et leurs taxonomies sans écraser les modifications manuelles de contenu WordPress.','taroudant-discovery'); ?></p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="td_import_directory"><?php wp_nonce_field('td_import_directory'); ?><p><button class="button"><?php esc_html_e('Importer / mettre à jour l’annuaire','taroudant-discovery'); ?></button></p></form>
    </div><?php
}

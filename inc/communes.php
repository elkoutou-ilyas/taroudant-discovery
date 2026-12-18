<?php
if (!defined('ABSPATH')) { exit; }
function td_hcp_communes(){return array('Adar','Agadir Melloul','Ahl Ramel','Ahl Tifnoute','Ahmar Laglalcha','Ait Abdallah','Ait Igas','Ait Iaaza','Ait Makhlouf','Amalou','Aoulouz','Arazane','Argana','Askaouen','Assads','Assaisse','Assaki','Azaghar N\'Irs','Azrar','Bigoudine','Bounrar','Eddir','El Faid','El Guerdane','El Koudia El Beida','Freija','Ida Ou Moumen','Ida Ougailal','Ida Ougoummad','Igli','Igoudar Mnabha','Iguidi','Imaouen','Imi N\'Tayart','Imilmaiss','Imoulass','Irherm','Issen','Lagfifat','Lakhnafif','Lamhadi','Lamhara','Lamnizla','Machraa El Ain','Nihit','Oualqadi','Oulad Aissa','Oulad Berhil','Oulad Teima','Ouneine','Ouzioua','Sidi Abdallah Ou Said','Sidi Ahmed Ou Abdallah','Sidi Ahmed Ou Amar','Sidi Boaal','Sidi Borja','Sidi Boumoussa','Sidi Dahmane','Sidi Hsaine','Sidi Moussa Lhamri','Sidi Mzal','Sidi Ouaaziz','Tabia','Tafingoult','Tafraouten','Talgjount','Talmakante','Taouyalte','Tassoussfi','Tataoute','Tazemmourt','Tindine','Tinzart','Toubkal','Toufelaazt','Toumliline','Toughmart','Tigougua','Tizi N\'Test','Tizgzaouine','Tisfane','Tisrasse','Taliouine','Taroudannt','Tamaloukte','Tidsi Nissendalene','Tiout','Zaouia Sidi Tahar','Zagmouzen');}
function td_seed_hcp_communes(){
    $source='https://www.hcp.ma/region-agadir/Caracteristiques-de-la-population-RGPH-2024-Province-Taroudannt_a202.html';
    foreach(array_unique(td_hcp_communes()) as $name){$exists=term_exists($name,'destination_commune');if(!$exists)wp_insert_term($name,'destination_commune',array('description'=>sprintf(__('Commune administrative inscrite au registre HCP 2024 de la province de Taroudant. Les informations touristiques locales ne sont ajoutées à cette page qu’après vérification des sources. Source : %s','taroudant-discovery'),$source)));}
}
function td_seed_geographic_zones(){
    $zones=array(
      'Toubkal'=> 'Cluster touristique du Toubkal, tel que décrit par la SDRT Souss-Massa.',
      'Taliouine / Siroua'=> 'Cluster touristique Taliouine/Siroua, tel que décrit par la SDRT Souss-Massa.',
      'Tizi N’Test et sites associés'=> 'Cluster de Tizi N’Test et sites rattachés, tel que décrit par la SDRT Souss-Massa.'
    );
    foreach($zones as $name=>$description)if(!term_exists($name,'destination_zone'))wp_insert_term($name,'destination_zone',array('description'=>$description.' https://sdrtourisme-sm.ma/wp-content/uploads/2025/07/Rapport-dactivites-SDRT-2019-2022.pdf'));
}

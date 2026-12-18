<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Verified destination dataset for Taroudant Province.
 * Coordinates: Wikidata / OpenStreetMap. Facts: official tourism sources, HCP, Wikipedia.
 * Every record keeps its source URLs and verification level. Nothing here is invented.
 */
function td_tourism_zones(){
    return array(
        'Taroudant & plaine du Souss' => 'Cœur historique et plaine agricole du Souss autour de Taroudant.',
        'Oasis de Tiout & piémont' => 'Piémont nord-ouest entre la plaine et les premiers reliefs, autour de l’oasis de Tiout.',
        'Vallée de l’Aoulouz & Taliouine' => 'Axe est de la province : Aoulouz, Taliouine et son arrière-pays safranier.',
        'Haut Atlas & Toubkal' => 'Reliefs du Haut Atlas, commune de Toubkal, lac d’Ifni et col du Tizi n’Test.',
        'Anti-Atlas & Igiliz' => 'Montagnes de l’Anti-Atlas autour d’Igiliz, Toughmart et Azaghar N’Irs.',
        'Sud & Anti-Atlas' => 'Communes du sud de la province : Irherm, Sidi Mzal, Aït Abdellah.',
        'Ouest & Argana-Inzerki' => 'Plaine et collines de l’ouest : Argana, rucher d’Inzerki, Talmakante.',
    );
}

function td_destinations_dataset(){
    $hcp='https://www.hcp.ma/region-agadir/Caracteristiques-de-la-population-RGPH-2024-Province-Taroudannt_a202.html';
    $wikidata='https://www.wikidata.org/wiki/';
    $commons='https://commons.wikimedia.org/wiki/File:';
    $walls2016='https://upload.wikimedia.org/wikipedia/commons/thumb/b/b4/Taroudant_Walls_-_May_2016.jpg/1280px-Taroudant_Walls_-_May_2016.jpg';
    $walls1998='https://upload.wikimedia.org/wikipedia/commons/thumb/4/49/Taroudant1998.jpg/1280px-Taroudant1998.jpg';
    $wallsBanner='https://upload.wikimedia.org/wikipedia/commons/thumb/e/e7/Taroudant_banner_City_walls.jpg/1280px-Taroudant_banner_City_walls.jpg';
    $wallsEth1='https://upload.wikimedia.org/wikipedia/commons/thumb/6/69/ETH-BIB-Taroudant%2C_%C3%B6stliche_Stadtmauer-Dia_247-09115.tif/lossy-page1-1280px-ETH-BIB-Taroudant%2C_%C3%B6stliche_Stadtmauer-Dia_247-09115.tif.jpg';
    $wallsEth2='https://upload.wikimedia.org/wikipedia/commons/thumb/a/aa/ETH-BIB-Taroudant%2C_%C3%B6stliche_Stadtmauer_und_Atlas%2C_von_S%C3%BCden-Dia_247-09130.tif/lossy-page1-1280px-ETH-BIB-Taroudant%2C_%C3%B6stliche_Stadtmauer_und_Atlas%2C_von_S%C3%BCden-Dia_247-09130.tif.jpg';
    $wallsAr='https://upload.wikimedia.org/wikipedia/commons/thumb/0/07/%D8%B3%D9%88%D8%B1_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA_%D8%A7%D9%84%D8%B9%D8%B6%D9%8A%D9%85.jpg/1280px-%D8%B3%D9%88%D8%B1_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA_%D8%A7%D9%84%D8%B9%D8%B6%D9%8A%D9%85.jpg';
    $tioutOasis='https://upload.wikimedia.org/wikipedia/commons/thumb/8/85/Oasis_Tiout%2C_Taroudant_province%2C_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg/1280px-Oasis_Tiout%2C_Taroudant_province%2C_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg';
    $tioutKasbah='https://upload.wikimedia.org/wikipedia/commons/thumb/2/2d/Tiout%2C_Morocco_-_The_Kasbah.jpg/1280px-Tiout%2C_Morocco_-_The_Kasbah.jpg';
    $tioutKasbah2='https://upload.wikimedia.org/wikipedia/commons/thumb/8/8a/The_kasbah_in_Tiout_Morocco.jpg/1280px-The_kasbah_in_Tiout_Morocco.jpg';
    $tioutKasbahBelow='https://upload.wikimedia.org/wikipedia/commons/thumb/5/5d/Tiout%2C_Morocco_-_The_Kasbah_from_below.jpg/1280px-Tiout%2C_Morocco_-_The_Kasbah_from_below.jpg';
    $tioutView='https://upload.wikimedia.org/wikipedia/commons/thumb/0/05/Tiout%2C_Morocco_-_view_from_the_Restaurant_Kasbah.jpg/1280px-Tiout%2C_Morocco_-_view_from_the_Restaurant_Kasbah.jpg';
    $tioutEth='https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/ETH-BIB-Berberinnen_unter_Kasbah_Tiout-Dia_247-09140.tif/lossy-page1-1280px-ETH-BIB-Berberinnen_unter_Kasbah_Tiout-Dia_247-09140.tif.jpg';
    $safran='https://upload.wikimedia.org/wikipedia/commons/thumb/3/32/Crocus_sativus%2C_Taliouine%2C_Morocco_01.jpg/1280px-Crocus_sativus%2C_Taliouine%2C_Morocco_01.jpg';
    $kasbahTaliouine='https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/Taliouine_Kasbah_05.JPG/1280px-Taliouine_Kasbah_05.JPG';
    $lacIfni='https://upload.wikimedia.org/wikipedia/commons/thumb/e/e7/Lake_Ifni.jpg/1280px-Lake_Ifni.jpg';
    $inzerki='https://upload.wikimedia.org/wikipedia/commons/thumb/9/9d/Inzerki3.jpg/1280px-Inzerki3.jpg';
    $igiliz='https://upload.wikimedia.org/wikipedia/commons/f/fb/Igiliz.png';
    $bravo='https://upload.wikimedia.org/wikipedia/commons/thumb/7/76/Palais_Claudio_Bravo%2C_situado_en_Taroudant.jpg/1280px-Palais_Claudio_Bravo%2C_situado_en_Taroudant.jpg';
    $ouladTeima='https://upload.wikimedia.org/wikipedia/commons/f/fd/Ouled_teima.jpg';
    $ouladTeimaIta='https://upload.wikimedia.org/wikipedia/commons/thumb/4/47/ITA_Ouled_Teima.JPG/1280px-ITA_Ouled_Teima.JPG';
    $aoulouzWell='https://upload.wikimedia.org/wikipedia/commons/thumb/3/32/The_well_-_Aoulouz%2C_Morocco.jpg/1280px-The_well_-_Aoulouz%2C_Morocco.jpg';
    $arganaPhoto='https://upload.wikimedia.org/wikipedia/commons/thumb/3/38/ARGANA.jpg/1280px-ARGANA.jpg';
    $irhermPhoto='https://upload.wikimedia.org/wikipedia/commons/c/c2/0682-078-PA214001_Crop.jpg';
    $sirouaPhoto='https://upload.wikimedia.org/wikipedia/commons/thumb/0/0c/Massif_du_Siroua.JPG/1280px-Massif_du_Siroua.JPG';
    // Photos Wikimedia Commons ajoutées pour les destinations secondaires (licences libres vérifiées).
    $aitAbdallahA='https://upload.wikimedia.org/wikipedia/commons/thumb/3/39/A%C3%AFt_Abdallah_CF9A9849.jpg/1280px-A%C3%AFt_Abdallah_CF9A9849.jpg';
    $aitAbdallahB='https://upload.wikimedia.org/wikipedia/commons/thumb/f/fb/Ait_Abdallah_%28Landschaft%29.jpg/1280px-Ait_Abdallah_%28Landschaft%29.jpg';
    $aitIaazaMarket='https://upload.wikimedia.org/wikipedia/commons/thumb/2/2f/Ait_Iazza-Market.jpg/1280px-Ait_Iazza-Market.jpg';
    $aitIaazaRoad='https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/Ait_Iaaza_main_road.jpg/1280px-Ait_Iaaza_main_road.jpg';
    $arazaneCommune='https://upload.wikimedia.org/wikipedia/commons/thumb/8/87/Commune_Arazane.jpg/1280px-Commune_Arazane.jpg';
    $assadsA='https://upload.wikimedia.org/wikipedia/commons/c/cc/Assads.jpg';
    $assadsB='https://upload.wikimedia.org/wikipedia/commons/9/95/Assads1.jpg';
    $assadsC='https://upload.wikimedia.org/wikipedia/commons/thumb/a/a8/Assads2.jpg/1280px-Assads2.jpg';
    $imoulassCommune='https://upload.wikimedia.org/wikipedia/commons/thumb/3/3d/Commune_Imoulass_-_2021.jpg/1280px-Commune_Imoulass_-_2021.jpg';
    $imoulassAfs='https://upload.wikimedia.org/wikipedia/commons/thumb/b/bb/Douar_Afensou_-_Commune_Imoulass.jpg/1280px-Douar_Afensou_-_Commune_Imoulass.jpg';
    $imoulassCoop='https://upload.wikimedia.org/wikipedia/commons/thumb/3/33/Coop%C3%A9rative_Assaka_Arngan_-_Imoulass.jpg/1280px-Coop%C3%A9rative_Assaka_Arngan_-_Imoulass.jpg';
    $imoulassRoad='https://upload.wikimedia.org/wikipedia/commons/thumb/5/5a/RP1727.jpg/1280px-RP1727.jpg';
    $ouladBerhilPhoto='https://upload.wikimedia.org/wikipedia/commons/thumb/0/0e/Morocco%2C_Souss-Massa-Draa_Region%2C_Taroudant_Province%2C_Oulad_Berhil.JPG/1280px-Morocco%2C_Souss-Massa-Draa_Region%2C_Taroudant_Province%2C_Oulad_Berhil.JPG';
    $toubkalHikers='https://upload.wikimedia.org/wikipedia/commons/thumb/5/56/Jebel_Toubkal_and_a_group_of_hikers.jpg/1280px-Jebel_Toubkal_and_a_group_of_hikers.jpg';
    $toubkalPark='https://upload.wikimedia.org/wikipedia/commons/thumb/d/d9/Toubkal_National_Park_06.jpg/1280px-Toubkal_National_Park_06.jpg';
    $toubkalBlossom='https://upload.wikimedia.org/wikipedia/commons/thumb/9/96/Spring_blossom_Toubkal_National_Park.jpg/1280px-Spring_blossom_Toubkal_National_Park.jpg';
    $lakeIfniCommune='https://upload.wikimedia.org/wikipedia/commons/thumb/6/63/Lake_Ifni_in_the_Toubkal_commune%2C_High_Atlas%2C_Morocco.jpg/1280px-Lake_Ifni_in_the_Toubkal_commune%2C_High_Atlas%2C_Morocco.jpg';
    $tiziTestMain='https://upload.wikimedia.org/wikipedia/commons/thumb/a/ae/Tizi-n-Test_Marokko.jpg/1280px-Tizi-n-Test_Marokko.jpg';
    $tiziTestRoad='https://upload.wikimedia.org/wikipedia/commons/thumb/4/44/View_over_R_203_from_Tizi-n-Test.jpg/1280px-View_over_R_203_from_Tizi-n-Test.jpg';
    $tiziTestSnow='https://upload.wikimedia.org/wikipedia/commons/thumb/5/56/Snow_in_Tizi_N%27Test.jpg/1280px-Snow_in_Tizi_N%27Test.jpg';
    $tiziTestSouth='https://upload.wikimedia.org/wikipedia/commons/9/95/Tizi-n-Test_from_South.jpg';
    $tiziTestPano='https://upload.wikimedia.org/wikipedia/commons/thumb/5/57/TIZI_N%27TEST_-_panoramio.jpg/1280px-TIZI_N%27TEST_-_panoramio.jpg';
    $tafingoultCommune='https://upload.wikimedia.org/wikipedia/commons/thumb/d/d3/Si%C3%A8ge_communal_Tafingoult.jpg/1280px-Si%C3%A8ge_communal_Tafingoult.jpg';
    $tafraoutenCommune='https://upload.wikimedia.org/wikipedia/commons/thumb/5/51/Commune_Tafraouten_-_2021.jpg/1280px-Commune_Tafraouten_-_2021.jpg';
    $tafraoutenDouar='https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/Douar_Tamsoult_Commune_rurale_Tafraouten_-_2020.jpg/1280px-Douar_Tamsoult_Commune_rurale_Tafraouten_-_2020.jpg';
    $tamaloukteCommune='https://upload.wikimedia.org/wikipedia/commons/thumb/d/db/Commune_Tamaloukt_-_2021.jpg/1280px-Commune_Tamaloukt_-_2021.jpg';
    $tamaloukteHanouane='https://upload.wikimedia.org/wikipedia/commons/thumb/9/9f/Douar_Hanouane_-_Commune_Tamaloukt_-_Province_de_Taroudant.jpg/1280px-Douar_Hanouane_-_Commune_Tamaloukt_-_Province_de_Taroudant.jpg';
    $tamaloukteCollege='https://upload.wikimedia.org/wikipedia/commons/thumb/e/ef/Coll%C3%A8ge_Ennour_-_Tamaloukt_-_2021.jpg/1280px-Coll%C3%A8ge_Ennour_-_Tamaloukt_-_2021.jpg';
    $placeAssarag='https://upload.wikimedia.org/wikipedia/commons/thumb/7/7a/Place_Assarag_%2812-02-2021%29.jpg/1280px-Place_Assarag_%2812-02-2021%29.jpg';
    $bebZourgane='https://upload.wikimedia.org/wikipedia/commons/thumb/f/f8/Beb_zourgane.jpg/1280px-Beb_zourgane.jpg';
    $taroudantTower='https://upload.wikimedia.org/wikipedia/commons/thumb/6/63/One_of_the_towers_of_the_Taroudant_wall.jpg/1280px-One_of_the_towers_of_the_Taroudant_wall.jpg';
    $taroudantNight='https://upload.wikimedia.org/wikipedia/commons/thumb/8/84/Taroudant_old_wall_in_night.jpg/1280px-Taroudant_old_wall_in_night.jpg';
    $taroudantTannery='https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Taroudannt_Gerberei.JPG/1280px-Taroudannt_Gerberei.JPG';
    $crocusField='https://upload.wikimedia.org/wikipedia/commons/thumb/c/cc/Crocus_sativus%2C_Taliouine%2C_Morocco_02.jpg/1280px-Crocus_sativus%2C_Taliouine%2C_Morocco_02.jpg';
    $crocusHarvest='https://upload.wikimedia.org/wikipedia/commons/thumb/e/e7/R%C3%A9colte_de_Crocus_sativus%2C_Taliouine%2C_Morocco_03.jpg/1280px-R%C3%A9colte_de_Crocus_sativus%2C_Taliouine%2C_Morocco_03.jpg';

    $villagesNote='Les informations touristiques détaillées (hébergement, restauration, guides) ne sont pas documentées pour cette commune : préparez votre visite avec des sources locales et vérifiez les conditions d’accès.';

    return array(
        // ── Taroudant & plaine du Souss ─────────────────────────────────────
        array(
            'slug'=>'taroudant-medina','title'=>'Taroudant, la médina ocre',
            'name_ar'=>'تارودانت','name_en'=>'Taroudant Medina',
            'excerpt'=>'Cité historique du Souss, surnommée la « petite Marrakech », célèbre pour son enceinte de remparts de terre et ses souks.',
            'content'=>'<p>Taroudant est l’une des grandes villes historiques du Souss. Sa médina, entourée de remparts de terre, mêle ruelles commerçantes, place centrale animée et artisanat local. La ville est souvent surnommée la « petite Marrakech » en raison de son enceinte et de son atmosphère de cité caravanière.</p><p>Elle constitue le point de départ naturel pour explorer le reste de la province : oasis de Tiout au nord-ouest, vallée de l’Aoulouz et Taliouine à l’est, Haut Atlas et Anti-Atlas plus au sud.</p>',
            'category'=>'Patrimoine','zone'=>'Taroudant & plaine du Souss','commune'=>'Taroudannt',
            'lat'=>30.474758,'lng'=>-8.881217,'elevation'=>246,
            'source'=>'https://www.visitmorocco.com/fr/voyage/taroudant','coordinate_source'=>$wikidata.'Q58976303',
            'access'=>'Accès par la route depuis Agadir (N10) et Marrakech via le Tizi n’Test. La médina se parcourt à pied ; stationnement à l’extérieur de l’enceinte.',
            'best_season'=>'Toute l’année ; printemps et automne plus doux.',
            'activities'=>'Balade dans la médina, découverte des souks, artisanat, photographie des remparts.',
            'safety'=>'Respectez les habitants et les commerces ; demandez l’accord avant de photographier les personnes.',
            'highlights'=>"Enceinte de remparts de terre\nSouks et artisanat local\nPoint de départ idéal pour toute la province",
            'history'=>'Taroudant fut un centre important du Souss à l’époque saadienne (XVIe siècle), période à laquelle son enceinte de murailles est édifiée. Sa position entre la plaine du Souss et les cols du Haut Atlas en a fait une étape commerciale et politique majeure.',
            'culture'=>'Artisanat du cuir, de la poterie et des bijoux, produits du terroir (huile d’argan, miel, safran de Taliouine) et hospitalité amazighe.',
            'on_the_way'=>'Depuis Taroudant : oasis de Tiout, Arazane, Oulad Berhil, Aoulouz, puis Taliouine vers l’est.',
            'verification'=>'verified','featured'=>1,'offbeat'=>0,
            'image'=>$wallsBanner,'image_source'=>$commons.'Taroudant_banner_City_walls.jpg','photographer'=>'Bjørn Christian Tørrissen (dérivé par Inkey)','license'=>'CC BY-SA 3.0','period'=>'Contemporaine',
            'gallery'=>array(
                array('url'=>$wallsBanner,'source'=>$commons.'Taroudant_banner_City_walls.jpg','author'=>'Bjørn Christian Tørrissen (dérivé par Inkey)','license'=>'CC BY-SA 3.0','period'=>'Contemporaine','caption'=>'Remparts de Taroudant'),
                array('url'=>$walls1998,'source'=>$commons.'Taroudant1998.jpg','author'=>'Togodumnus','license'=>'CC BY-SA 3.0','period'=>'Historique · 1998','caption'=>'Porte de la ville, photographie datée de 1998'),
                array('url'=>$wallsEth1,'source'=>$commons.'ETH-BIB-Taroudant,_%C3%B6stliche_Stadtmauer-Dia_247-09115.tif','author'=>'Leo Wehrli','license'=>'CC BY-SA 4.0','period'=>'Historique','caption'=>'Muraille orientale, diapositive historique'),
                array('url'=>$wallsAr,'source'=>$commons.'%D8%B3%D9%88%D8%B1_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA_%D8%A7%D9%84%D8%B9%D8%B6%D9%8A%D9%85.jpg','author'=>'Fakir abdellah','license'=>'CC BY-SA 4.0','period'=>'Contemporaine','caption'=>'Les remparts de Taroudant'),
            ),
        ),
        array(
            'slug'=>'remparts-de-taroudant','title'=>'Remparts et portes de Taroudant',
            'name_ar'=>'أسوار تارودانت','name_en'=>'Taroudant Ramparts',
            'excerpt'=>'L’enceinte de murailles de terre qui ceinture la ville historique, l’un des monuments les plus emblématiques du Souss.',
            'content'=>'<p>Les remparts de Taroudant forment une enceinte complète autour de la médina, rythmée de tours et de portes monumentales. Ils constituent le symbole visuel de la ville et l’un des ensembles fortifiés les plus remarquables du Maroc.</p><p>Le contraste entre la terre ocre des murailles, les palmeraies et les sommets du Haut Atlas en arrière-plan explique l’attrait photographique du site, de jour comme au coucher du soleil.</p>',
            'category'=>'Patrimoine','zone'=>'Taroudant & plaine du Souss','commune'=>'Taroudannt',
            'lat'=>30.4713,'lng'=>-8.871387,'elevation'=>246,
            'source'=>'https://fr.wikipedia.org/wiki/Taroudant','coordinate_source'=>$wikidata.'Q58330257',
            'access'=>'Tour de l’enceinte accessible depuis les différentes portes de la ville ; circulation à pied ou en véhicule sur le boulevard extérieur.',
            'best_season'=>'Toute l’année ; lumière plus douce en fin de journée.',
            'activities'=>'Tour des remparts, photographie, visite des portes, promenade autour de la médina.',
            'safety'=>'Respectez les zones privées et les éventuelles restrictions locales.',
            'highlights'=>"Enceinte fortifiée de terre\nPortes monumentales\nVues sur la plaine et l’Atlas",
            'history'=>'L’enceinte est associée à l’essor de Taroudant à l’époque saadienne, au XVIe siècle. Elle protégeait la ville et marquait son rôle de carrefour entre le Souss, l’Atlas et le Sahara.',
            'culture'=>'Les remparts sont devenus l’identité visuelle de Taroudant et servent de cadre aux marchés et aux promenades des habitants.',
            'on_the_way'=>'À combiner avec la médina et le souk, à quelques minutes à pied.',
            'verification'=>'verified','featured'=>1,'offbeat'=>0,
            'image'=>$walls2016,'image_source'=>$commons.'Taroudant_Walls_-_May_2016.jpg','photographer'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2016',
            'gallery'=>array(
                array('url'=>$walls2016,'source'=>$commons.'Taroudant_Walls_-_May_2016.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2016','caption'=>'Remparts de Taroudant en mai 2016'),
                array('url'=>$wallsEth2,'source'=>$commons.'ETH-BIB-Taroudant,_%C3%B6stliche_Stadtmauer_und_Atlas,_von_S%C3%BCden-Dia_247-09130.tif','author'=>'Leo Wehrli','license'=>'CC BY-SA 4.0','period'=>'Historique','caption'=>'Muraille orientale et Atlas, vue depuis le sud (archive)'),
                array('url'=>$walls1998,'source'=>$commons.'Taroudant1998.jpg','author'=>'Togodumnus','license'=>'CC BY-SA 3.0','period'=>'Historique · 1998','caption'=>'Porte de la ville en 1998'),
                array('url'=>$wallsEth1,'source'=>$commons.'ETH-BIB-Taroudant,_%C3%B6stliche_Stadtmauer-Dia_247-09115.tif','author'=>'Leo Wehrli','license'=>'CC BY-SA 4.0','period'=>'Historique','caption'=>'Muraille orientale, archive couleur'),
                array('url'=>$taroudantTower,'source'=>$commons.'One_of_the_towers_of_the_Taroudant_wall.jpg','author'=>'JBPedia','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2026','caption'=>'Une tour de l’enceinte de Taroudant'),
                array('url'=>$taroudantNight,'source'=>$commons.'Taroudant_old_wall_in_night.jpg','author'=>'JBPedia','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2025','caption'=>'Les remparts à la tombée de la nuit'),
                array('url'=>$bebZourgane,'source'=>$commons.'Beb_zourgane.jpg','author'=>'JBPedia','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2026','caption'=>'Beb Zourgane, grande porte de la partie sud de la ville'),
            ),
        ),
        array(
            'slug'=>'palais-claudio-bravo','title'=>'Palais Claudio Bravo',
            'name_ar'=>'قصر كلاوديو برافو','name_en'=>'Claudio Bravo Palace',
            'excerpt'=>'Ancienne demeure du peintre chilien Claudio Bravo à Taroudant, devenue un lieu culturel ouvert aux visiteurs.',
            'content'=>'<p>Le palais Claudio Bravo est une maison d’artiste située à Taroudant, ayant appartenu au peintre chilien Claudio Bravo (1936–2011). Le lieu conserve l’atmosphère de son atelier et de ses collections, au cœur de la ville ocre.</p><p>Sa visite complète idéalement une découverte patrimoniale de Taroudant en montrant le lien entre la ville et les artistes qui s’y sont installés.</p>',
            'category'=>'Culture & art','zone'=>'Taroudant & plaine du Souss','commune'=>'Taroudannt',
            'lat'=>30.4715,'lng'=>-8.876,'elevation'=>246,
            'source'=>'https://fr.wikipedia.org/wiki/Palais_Claudio_Bravo','coordinate_source'=>'https://www.openstreetmap.org/?mlat=30.4715&mlon=-8.876#map=18/30.4715/-8.876',
            'access'=>'Situé dans la ville de Taroudant ; vérifiez les horaires d’ouverture sur place avant la visite.',
            'best_season'=>'Toute l’année.',
            'activities'=>'Visite culturelle, découverte de l’art et de l’architecture de la maison.',
            'safety'=>'Horaires et conditions de visite à confirmer localement.',
            'highlights'=>"Maison et atelier d’artiste\nCollection liée à Claudio Bravo\nPatrimoine culturel de Taroudant",
            'history'=>'Claudio Bravo, peintre figuratif chilien, a vécu et travaillé à Taroudant ; sa demeure témoigne de l’attrait de la ville pour les artistes au XXe siècle.',
            'culture'=>'Lieu de mémoire artistique, il relie l’histoire de Taroudant à la création contemporaine.',
            'on_the_way'=>'À quelques minutes de la médina et des remparts.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$bravo,'image_source'=>$commons.'Palais_Claudio_Bravo,_situado_en_Taroudant.jpg','photographer'=>'Cesar.mx22','license'=>'CC BY-SA 4.0','period'=>'Contemporaine',
            'gallery'=>array(
                array('url'=>$bravo,'source'=>$commons.'Palais_Claudio_Bravo,_situado_en_Taroudant.jpg','author'=>'Cesar.mx22','license'=>'CC BY-SA 4.0','period'=>'Contemporaine','caption'=>'Intérieur du palais Claudio Bravo à Taroudant'),
            ),
        ),
        array(
            'slug'=>'souk-de-taroudant','title'=>'Souk central de Taroudant',
            'name_ar'=>'السوق المركزي بتارودانت','name_en'=>'Taroudant Central Souk',
            'excerpt'=>'Marché animé de la médina : épices, produits du terroir, cuir, poterie et vie quotidienne du Souss.',
            'content'=>'<p>Le souk de Taroudant est le rendez-vous des habitants et des visiteurs : épices, huiles, miel, safran, vannerie, cuir et poterie s’y côtoient dans une ambiance commerçante typique du Souss.</p><p>Il permet de comprendre les produits du terroir de la province, de Taliouine à Inzerki, et de rencontrer les artisans locaux.</p>',
            'category'=>'Marchés & savoir-faire','zone'=>'Taroudant & plaine du Souss','commune'=>'Taroudannt',
            'lat'=>30.470,'lng'=>-8.8765,'elevation'=>246,
            'source'=>'https://www.visitmorocco.com/fr/voyage/taroudant','coordinate_source'=>'https://www.openstreetmap.org/?mlat=30.470&mlon=-8.8765#map=18/30.470/-8.8765',
            'access'=>'En plein cœur de la médina, à pied depuis la place centrale.',
            'best_season'=>'Toute l’année ; matinée plus calme.',
            'activities'=>'Achats de produits locaux, rencontres avec les artisans, découverte des épices.',
            'safety'=>'Négociez les prix avec courtoisie ; attention aux objets fragiles.',
            'highlights'=>"Épices et safran\nArtisanat du cuir et de la poterie\nAmbiance authentique de la médina",
            'history'=>'Le souk prolonge la tradition marchande de Taroudant, carrefour historique entre la plaine du Souss et les routes de l’Atlas.',
            'culture'=>'Marché vivant où se transmettent les savoir-faire locaux et les produits du terroir.',
            'on_the_way'=>'À combiner avec la médina et les remparts.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$placeAssarag,'image_source'=>$commons.'Place_Assarag_%2812-02-2021%29.jpg','photographer'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021',
            'gallery'=>array(
                array('url'=>$placeAssarag,'source'=>$commons.'Place_Assarag_%2812-02-2021%29.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021','caption'=>'Place Assarag, cœur commerçant de la médina, à quelques pas du souk central'),
                array('url'=>$taroudantTannery,'source'=>$commons.'Taroudannt_Gerberei.JPG','author'=>'Julian Nyča','license'=>'CC BY-SA 3.0','period'=>'Contemporaine · 2013','caption'=>'Tanneries de Taroudant, savoir-faire artisanal de la médina'),
            ),
        ),
        array(
            'slug'=>'ait-iaaza','title'=>'Aït Iaâza',
            'name_ar'=>'آيت يعزة','name_en'=>'Ait Iaaza',
            'excerpt'=>'Commune de la plaine du Souss entre Taroudant et Oulad Teïma, au cœur des cultures irriguées et des souks ruraux.',
            'content'=>'<p>Aït Iaâza est une commune de la plaine du Souss, sur l’axe routier reliant Taroudant à Oulad Teïma. Son territoire associe agriculture irriguée, villages et marchés ruraux.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Taroudant & plaine du Souss','commune'=>'Ait Iaaza',
            'lat'=>30.50626,'lng'=>-8.79313,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q2876490',
            'access'=>'Sur l’axe routier entre Taroudant et Oulad Teïma ; vérifiez les transports locaux sur place.',
            'best_season'=>'Toute l’année.',
            'activities'=>'Découverte des paysages agricoles du Souss, marchés locaux.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Plaine agricole du Souss\nVillages et marchés ruraux",
            'history'=>'Commune rurale du registre administratif HCP de la province de Taroudant.',
            'culture'=>'Agriculture irriguée et vie rurale du Souss.',
            'on_the_way'=>'Sur la route entre Taroudant et Oulad Teïma.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$aitIaazaMarket,'image_source'=>$commons.'Ait_Iazza-Market.jpg','photographer'=>'TwoWings','license'=>'CC BY 3.0','period'=>'Contemporaine · 2004',
            'gallery'=>array(
                array('url'=>$aitIaazaMarket,'source'=>$commons.'Ait_Iazza-Market.jpg','author'=>'TwoWings','license'=>'CC BY 3.0','period'=>'Contemporaine · 2004','caption'=>'Le marché d’Aït Iaâza'),
                array('url'=>$aitIaazaRoad,'source'=>$commons.'Ait_Iaaza_main_road.jpg','author'=>'Adville','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2025','caption'=>'Maisons le long de la route principale d’Aït Iaâza'),
            ),
        ),
        array(
            'slug'=>'oulad-teima','title'=>'Oulad Teïma',
            'name_ar'=>'أولاد تايمة','name_en'=>'Oulad Teima',
            'excerpt'=>'Ville dynamique de la plaine du Souss, connue pour son marché et son agriculture, entre Taroudant et Agadir.',
            'content'=>'<p>Oulad Teïma est l’une des principales villes de la plaine du Souss, sur l’axe Agadir–Taroudant. Elle constitue une étape pratique pour découvrir l’agriculture intensive du Souss et la vie urbaine locale.</p><p>La ville est réputée pour son marché et son animation commerciale, avec des liaisons routières vers Taroudant et Agadir.</p>',
            'category'=>'Villages & villes','zone'=>'Taroudant & plaine du Souss','commune'=>'Oulad Teima',
            'lat'=>30.4,'lng'=>-9.21,'elevation'=>'',
            'source'=>'https://fr.wikipedia.org/wiki/Oulad_Te%C3%AFma','coordinate_source'=>$wikidata.'Q785945',
            'access'=>'Sur la N10 entre Agadir et Taroudant ; transports interurbains fréquents.',
            'best_season'=>'Toute l’année.',
            'activities'=>'Marché local, découverte de la plaine agricole, étape pratique.',
            'safety'=>'Ville animée : respectez le code de la route et les règles locales.',
            'highlights'=>"Marché local animé\nCapitale agricole de la plaine\nÉtape sur l’axe Agadir–Taroudant",
            'history'=>'Oulad Teïma s’est développée comme centre urbain et agricole de la plaine du Souss au XXe siècle.',
            'culture'=>'Agriculture irriguée, marchés et vie quotidienne du Souss.',
            'on_the_way'=>'Sur la route entre Agadir et Taroudant.',
            'verification'=>'verified','featured'=>0,'offbeat'=>0,
            'image'=>$ouladTeima,'image_source'=>$commons.'Ouled_teima.jpg','photographer'=>'El ghali 2u','license'=>'CC BY-SA 4.0','period'=>'Contemporaine',
            'gallery'=>array(
                array('url'=>$ouladTeima,'source'=>$commons.'Ouled_teima.jpg','author'=>'El ghali 2u','license'=>'CC BY-SA 4.0','period'=>'Contemporaine','caption'=>'Avenue Mohammed V à Oulad Teïma'),
                array('url'=>$ouladTeimaIta,'source'=>$commons.'ITA_Ouled_Teima.JPG','author'=>'Raoul RIVES','license'=>'CC BY-SA 4.0','period'=>'Contemporaine','caption'=>'Institut de techniciens agricoles'),
            ),
        ),
        array(
            'slug'=>'assads','title'=>'Assads, village de potiers',
            'name_ar'=>'أصدص','name_en'=>'Assads Pottery Village',
            'excerpt'=>'Village réputé pour ses ateliers de poterie traditionnelle, au sud-ouest de Taroudant.',
            'content'=>'<p>Assads est un village de la commune du même nom, connu pour ses potiers et la fabrication de poteries en terre cuite. Les ateliers familiaux y perpétuent un savoir-faire artisanal transmis de génération en génération.</p><p>'.$villagesNote.'</p>',
            'category'=>'Culture & terroir','zone'=>'Ouest & Argana-Inzerki','commune'=>'Assads',
            'lat'=>30.210435,'lng'=>-8.881419,'elevation'=>'',
            'source'=>'https://fr.wikipedia.org/wiki/Assads','coordinate_source'=>$wikidata.'Q4808335',
            'access'=>'Depuis Taroudant par la route vers le sud-ouest ; vérifiez l’itinéraire et l’état de la route sur place.',
            'best_season'=>'Toute l’année.',
            'activities'=>'Découverte des ateliers de poterie, achat d’artisanat local.',
            'safety'=>'Respectez les ateliers et les propriétés privées ; demandez l’accord avant de photographier.',
            'highlights'=>"Poterie traditionnelle en terre cuite\nAteliers familiaux\nSavoir-faire artisanal",
            'history'=>'Assads est un village artisanal dont la réputation repose sur la poterie traditionnelle.',
            'culture'=>'Poterie, vie rurale et transmission des savoir-faire.',
            'on_the_way'=>'À combiner avec la route de Taroudant vers le sud.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$assadsA,'image_source'=>$commons.'Assads.jpg','photographer'=>'BlackDot','license'=>'Public domain','period'=>'Contemporaine · 2000',
            'gallery'=>array(
                array('url'=>$assadsA,'source'=>$commons.'Assads.jpg','author'=>'BlackDot','license'=>'Public domain','period'=>'Contemporaine · 2000','caption'=>'Village d’Assads dans l’Anti-Atlas'),
                array('url'=>$assadsC,'source'=>$commons.'Assads2.jpg','author'=>'BlackDot','license'=>'Public domain','period'=>'Contemporaine · 2000','caption'=>'Maisons et reliefs autour d’Assads'),
                array('url'=>$assadsB,'source'=>$commons.'Assads1.jpg','author'=>'BlackDot','license'=>'Public domain','period'=>'Contemporaine · 2000','caption'=>'Ruelles du village d’Assads'),
            ),
        ),

        // ── Oasis de Tiout & piémont ────────────────────────────────────────
        array(
            'slug'=>'oasis-de-tiout','title'=>'Oasis de Tiout',
            'name_ar'=>'واحة تيوت','name_en'=>'Tiout Oasis',
            'excerpt'=>'Palmeraie et jardins irrigués au pied de la kasbah de Tiout, à une trentaine de kilomètres de Taroudant.',
            'content'=>'<p>L’oasis de Tiout est une palmeraie et une zone agricole irriguée située dans la commune de Tiout, à l’ouest de Taroudant. Elle offre un contraste saisissant entre la plaine du Souss et le piémont aride.</p><p>La promenade dans la palmeraie permet de découvrir l’irrigation traditionnelle, les jardins et la vie rurale, avec la kasbah de Tiout en point de repère sur les hauteurs.</p>',
            'category'=>'Nature & oasis','zone'=>'Oasis de Tiout & piémont','commune'=>'Tiout',
            'lat'=>30.397054,'lng'=>-8.687525,'elevation'=>210,
            'source'=>'https://www.visitmorocco.com/en/travel/taroudant/nature','coordinate_source'=>$wikidata.'Q1582100',
            'access'=>'Depuis Taroudant par la route vers Tiout (environ 30 km selon les sources touristiques) ; vérifiez l’état de la route et l’accès à la palmeraie sur place.',
            'best_season'=>'Printemps et automne ; éviter les heures chaudes de l’été.',
            'activities'=>'Promenade dans la palmeraie, découverte des jardins, photographie, visite de la kasbah.',
            'safety'=>'Respectez les terrains privés et les cultures ; demandez l’accord des habitants avant toute photographie.',
            'highlights'=>"Palmeraie et jardins irrigués\nKasbah de Tiout sur les hauteurs\nLumière de fin de journée sur l’oasis",
            'history'=>'L’oasis de Tiout témoigne de l’agriculture irriguée traditionnelle du piémont taroudanti, organisée autour de la palmeraie et de la kasbah.',
            'culture'=>'Culture des palmiers, irrigation traditionnelle et vie villageoise.',
            'on_the_way'=>'Sur la route depuis Taroudant : arrêt à la kasbah de Tiout et panorama sur la palmeraie.',
            'verification'=>'verified','featured'=>1,'offbeat'=>0,
            'image'=>$tioutOasis,'image_source'=>$commons.'Oasis_Tiout,_Taroudant_province,_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg','photographer'=>'طالب الجنان','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2012',
            'gallery'=>array(
                array('url'=>$tioutOasis,'source'=>$commons.'Oasis_Tiout,_Taroudant_province,_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg','author'=>'طالب الجنان','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2012','caption'=>'Vue de la palmeraie de Tiout'),
                array('url'=>$tioutView,'source'=>$commons.'Tiout,_Morocco_-_view_from_the_Restaurant_Kasbah.jpg','author'=>'Patrik Kunec','license'=>'CC BY-SA 4.0','period'=>'Contemporaine','caption'=>'Vue sur l’oasis depuis la kasbah'),
                array('url'=>$tioutEth,'source'=>$commons.'ETH-BIB-Berberinnen_unter_Kasbah_Tiout-Dia_247-09140.tif','author'=>'Leo Wehrli','license'=>'CC BY-SA 4.0','period'=>'Historique','caption'=>'Archive historique : femmes berbères sous la kasbah de Tiout'),
            ),
        ),
        array(
            'slug'=>'kasbah-de-tiout','title'=>'Kasbah de Tiout',
            'name_ar'=>'قصبة تيوت','name_en'=>'Tiout Kasbah',
            'excerpt'=>'Forteresse de terre dominant la palmeraie de Tiout, point de vue classique sur l’oasis et le piémont.',
            'content'=>'<p>La kasbah de Tiout est une forteresse en terre perchée au-dessus du village et de la palmeraie. Elle offre l’un des points de vue les plus photographiés du piémont taroudanti.</p><p>Sa silhouette, ses murailles et son panorama sur les jardins en contrebas en font une étape incontournable lors d’une visite de l’oasis de Tiout.</p>',
            'category'=>'Patrimoine','zone'=>'Oasis de Tiout & piémont','commune'=>'Tiout',
            'lat'=>30.386,'lng'=>-8.694,'elevation'=>250,
            'source'=>'https://www.visitmorocco.com/en/travel/taroudant/nature','coordinate_source'=>'https://www.openstreetmap.org/?mlat=30.386&mlon=-8.694#map=16/30.386/-8.694',
            'access'=>'À pied depuis le village de Tiout ; sentier de montée à la kasbah, vérifiez l’état du chemin et les consignes locales.',
            'best_season'=>'Fin de journée pour la lumière ; printemps et automne.',
            'activities'=>'Randonnée courte, photographie, panorama sur l’oasis.',
            'safety'=>'Ne montez pas sur les structures fragiles ; restez sur les sentiers autorisés.',
            'highlights'=>"Kasbah de terre dominant l’oasis\nPanorama sur la palmeraie\nSite photogénique au coucher du soleil",
            'history'=>'La kasbah surveillait l’oasis et les routes du piémont ; elle constitue un élément majeur du patrimoine bâti de Tiout.',
            'culture'=>'Architecture de terre et mémoire villageoise de Tiout.',
            'on_the_way'=>'À combiner avec la promenade dans la palmeraie de Tiout.',
            'verification'=>'verified','featured'=>1,'offbeat'=>0,
            'image'=>$tioutKasbah,'image_source'=>$commons.'Tiout,_Morocco_-_The_Kasbah.jpg','photographer'=>'Patrik Kunec','license'=>'CC BY-SA 4.0','period'=>'Contemporaine',
            'gallery'=>array(
                array('url'=>$tioutKasbah,'source'=>$commons.'Tiout,_Morocco_-_The_Kasbah.jpg','author'=>'Patrik Kunec','license'=>'CC BY-SA 4.0','period'=>'Contemporaine','caption'=>'La kasbah de Tiout'),
                array('url'=>$tioutKasbah2,'source'=>$commons.'The_kasbah_in_Tiout_Morocco.jpg','author'=>'Adville','license'=>'CC BY-SA 4.0','period'=>'Contemporaine','caption'=>'Kasbah de Tiout, vue rapprochée'),
                array('url'=>$tioutKasbahBelow,'source'=>$commons.'Tiout,_Morocco_-_The_Kasbah_from_below.jpg','author'=>'Patrik Kunec','license'=>'CC BY-SA 4.0','period'=>'Contemporaine','caption'=>'La kasbah vue depuis le bas'),
                array('url'=>$tioutEth,'source'=>$commons.'ETH-BIB-Berberinnen_unter_Kasbah_Tiout-Dia_247-09140.tif','author'=>'Leo Wehrli','license'=>'CC BY-SA 4.0','period'=>'Historique','caption'=>'Archive historique : sous la kasbah de Tiout'),
            ),
        ),
        array(
            'slug'=>'arazane','title'=>'Arazane',
            'name_ar'=>'أرزان','name_en'=>'Arazane',
            'excerpt'=>'Commune du piémont entre Taroudant et Tiout, à découvrir pour ses paysages ruraux et son patrimoine villageois.',
            'content'=>'<p>Arazane est une commune rurale située au nord-ouest de Taroudant, sur les routes menant vers Tiout et le piémont. Le territoire associe villages, cultures irriguées et paysages de collines.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Oasis de Tiout & piémont','commune'=>'Arazane',
            'lat'=>30.50646,'lng'=>-8.615742,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q2859592',
            'access'=>'Depuis Taroudant par la route du piémont en direction de Tiout/Arazane ; vérifiez les conditions locales.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Découverte rurale, photographie de paysages, randonnée locale avec guide.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Paysages ruraux du piémont\nProximité de l’oasis de Tiout",
            'history'=>'Commune rurale du registre administratif HCP de la province de Taroudant.',
            'culture'=>'Vie villageoise et agriculture du piémont.',
            'on_the_way'=>'Sur la route entre Taroudant et Tiout.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$arazaneCommune,'image_source'=>$commons.'Commune_Arazane.jpg','photographer'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2022',
            'gallery'=>array(
                array('url'=>$arazaneCommune,'source'=>$commons.'Commune_Arazane.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2022','caption'=>'Siège de la commune rurale d’Arazane'),
            ),
        ),

        // ── Vallée de l’Aoulouz & Taliouine ─────────────────────────────────
        array(
            'slug'=>'aoulouz','title'=>'Aoulouz',
            'name_ar'=>'أولوز','name_en'=>'Aoulouz',
            'excerpt'=>'Ville et commune de l’est de la province, porte d’entrée de la vallée de l’Aoulouz et des routes vers Taliouine.',
            'content'=>'<p>Aoulouz est une ville de l’est de la province de Taroudant, située sur l’axe routier menant vers Taliouine et le Haut Atlas. Elle sert de point de repère pour explorer la vallée et ses aménagements hydrauliques.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & villes','zone'=>'Vallée de l’Aoulouz & Taliouine','commune'=>'Aoulouz',
            'lat'=>30.66376,'lng'=>-8.19221,'elevation'=>'',
            'source'=>'https://fr.wikipedia.org/wiki/Aoulouz','coordinate_source'=>$wikidata.'Q2858000',
            'access'=>'Sur l’axe routier Taroudant–Taliouine ; vérifiez les transports et horaires sur place.',
            'best_season'=>'Toute l’année ; printemps pour la vallée.',
            'activities'=>'Étape sur la route de Taliouine, découverte de la vallée, arrêt au barrage.',
            'safety'=>'Respectez les consignes locales autour des ouvrages hydrauliques.',
            'highlights'=>"Porte de la vallée de l’Aoulouz\nProximité du barrage\nÉtape vers Taliouine",
            'history'=>'Aoulouz est un centre historique de la vallée, sur l’ancienne route reliant le Souss à l’est et au Haut Atlas.',
            'culture'=>'Vie rurale de la vallée, marchés locaux.',
            'on_the_way'=>'Entre Taroudant et Taliouine : arrêt possible au barrage d’Aoulouz.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>0,
            'image'=>$aoulouzWell,'image_source'=>$commons.'The_well_-_Aoulouz,_Morocco.jpg','photographer'=>'Yusuf.marokkaner','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2015',
            'gallery'=>array(
                array('url'=>$aoulouzWell,'source'=>$commons.'The_well_-_Aoulouz,_Morocco.jpg','author'=>'Yusuf.marokkaner','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2015','caption'=>'Puits traditionnel à Aoulouz'),
            ),
        ),
        array(
            'slug'=>'barrage-aoulouz','title'=>'Barrage d’Aoulouz',
            'name_ar'=>'سد أولوز','name_en'=>'Aoulouz Dam',
            'excerpt'=>'Grande retenue d’eau de la vallée de l’Aoulouz, contraste saisissant entre l’eau et les reliefs arides.',
            'content'=>'<p>Le barrage d’Aoulouz est un ouvrage hydraulique majeur de la province de Taroudant. Sa retenue forme un plan d’eau qui contraste fortement avec les paysages arides de la vallée.</p><p>Le site constitue un arrêt panoramique intéressant sur la route entre Taroudant et Taliouine, à compléter par la découverte de la vallée.</p>',
            'category'=>'Nature & lacs','zone'=>'Vallée de l’Aoulouz & Taliouine','commune'=>'Aoulouz',
            'lat'=>30.706897,'lng'=>-8.116418,'elevation'=>700,
            'source'=>'https://fr.wikipedia.org/wiki/Barrage_Aoulouz','coordinate_source'=>$wikidata.'Q12215566',
            'access'=>'Depuis la route Taroudant–Taliouine, accès signalé vers le barrage ; respectez les interdictions d’accès à l’ouvrage.',
            'best_season'=>'Printemps ; éviter les fortes chaleurs.',
            'activities'=>'Point de vue panoramique, photographie, arrêt sur la route de Taliouine.',
            'safety'=>'Ne vous approchez pas des installations techniques ; baignade interdite et dangereuse.',
            'highlights'=>"Plan d’eau dans la vallée\nPoint de vue panoramique\nArrêt sur la route de Taliouine",
            'history'=>'Le barrage d’Aoulouz participe à l’aménagement hydraulique de la vallée de l’Aoulouz, dans le bassin du Souss.',
            'culture'=>'L’eau comme ressource vitale dans le Souss et l’Anti-Atlas.',
            'on_the_way'=>'Sur la route de Taroudant vers Taliouine, après Aoulouz.',
            'verification'=>'verified','featured'=>0,'offbeat'=>1,
            'image'=>'','image_source'=>'','photographer'=>'','license'=>'','period'=>'Contemporaine','gallery'=>array(),
        ),
        array(
            'slug'=>'taliouine','title'=>'Taliouine, capitale du safran',
            'name_ar'=>'تاليوين','name_en'=>'Taliouine Saffron Capital',
            'excerpt'=>'Centre reconnu de la culture du safran au Maroc, au cœur des paysages du Haut Atlas et de l’Anti-Atlas.',
            'content'=>'<p>Taliouine est réputée au Maroc et à l’international pour la culture du safran (Crocus sativus). Chaque automne, la récolte des fleurs et le travail des stigmates rythment la vie locale.</p><p>La ville est aussi une étape patrimoniale avec la kasbah du Glaoui, et une porte d’entrée vers le massif du Siroua et les villages de l’arrière-pays.</p>',
            'category'=>'Culture & terroir','zone'=>'Vallée de l’Aoulouz & Taliouine','commune'=>'Taliouine',
            'lat'=>30.532778,'lng'=>-7.925556,'elevation'=>1550,
            'source'=>'https://visitagadir.com/provinces/taroudannt-2/','coordinate_source'=>$wikidata.'Q1001873',
            'access'=>'Par la route depuis Taroudant via Aoulouz ; prévoyez l’itinéraire selon les conditions routières du moment.',
            'best_season'=>'Automne pour la floraison du safran ; printemps pour les paysages.',
            'activities'=>'Découverte du safran, rencontres avec les coopératives, visite de la kasbah, marché local.',
            'safety'=>'Pour les visites de coopératives et de fermes, confirmez les horaires et les périodes auprès d’organismes locaux.',
            'highlights'=>"Safran de Taliouine\nKasbah du Glaoui\nMarchés et paysages du Haut Atlas",
            'history'=>'Taliouine s’est imposée comme centre safranier du Maroc. La kasbah du Glaoui rappelle le rôle politique de la région au début du XXe siècle.',
            'culture'=>'Culture du safran, cueillette à l’aube, séchage et savoir-faire des coopératives.',
            'on_the_way'=>'Sur la route depuis Taroudant : Aoulouz, barrage d’Aoulouz, puis Taliouine.',
            'verification'=>'verified','featured'=>1,'offbeat'=>0,
            'image'=>$safran,'image_source'=>$commons.'Crocus_sativus,_Taliouine,_Morocco_01.jpg','photographer'=>'Francois Rodolphe INGOLD','license'=>'CC BY 4.0','period'=>'Contemporaine · 2019',
            'gallery'=>array(
                array('url'=>$safran,'source'=>$commons.'Crocus_sativus,_Taliouine,_Morocco_01.jpg','author'=>'Francois Rodolphe INGOLD','license'=>'CC BY 4.0','period'=>'Contemporaine · 2019','caption'=>'Fleur de Crocus sativus à Taliouine'),
                array('url'=>$kasbahTaliouine,'source'=>$commons.'Taliouine_Kasbah_05.JPG','author'=>'Julian Nyča','license'=>'CC BY-SA 3.0','period'=>'Contemporaine · 2013','caption'=>'Kasbah du Glaoui à Taliouine'),
                array('url'=>$crocusField,'source'=>$commons.'Crocus_sativus,_Taliouine,_Morocco_02.jpg','author'=>'Francois Rodolphe INGOLD','license'=>'CC BY 4.0','period'=>'Contemporaine · 2019','caption'=>'Champ de Crocus sativus à Taliouine'),
                array('url'=>$crocusHarvest,'source'=>$commons.'R%C3%A9colte_de_Crocus_sativus,_Taliouine,_Morocco_03.jpg','author'=>'Francois Rodolphe INGOLD','license'=>'CC BY 4.0','period'=>'Contemporaine · 2019','caption'=>'Récolte du safran à Taliouine'),
            ),
        ),
        array(
            'slug'=>'kasbah-du-glaoui','title'=>'Kasbah du Glaoui · Taliouine',
            'name_ar'=>'قصبة الكلاوي','name_en'=>'Glaoui Kasbah Taliouine',
            'excerpt'=>'Kasbah historique du XXe siècle à Taliouine, ancien siège de pouvoir régional, aujourd’hui en ruine.',
            'content'=>'<p>La kasbah du Glaoui se dresse à Taliouine, sur l’axe Taroudant–Ouarzazate. Elle servait de siège au pouvoir de la famille Glaoui dans la région jusqu’au milieu du XXe siècle.</p><p>Le monument est aujourd’hui en état de ruine. Les sources touristiques régionales déconseillent l’accès à l’intérieur en raison d’un risque d’éboulement : observez-le depuis les espaces autorisés.</p>',
            'category'=>'Patrimoine','zone'=>'Vallée de l’Aoulouz & Taliouine','commune'=>'Taliouine',
            'lat'=>30.523734,'lng'=>-7.906439,'elevation'=>1550,
            'source'=>'https://explore-agadirsoussmassa.com/fr/kasbah-glaoui-taliouine/','coordinate_source'=>$wikidata.'Q113275020',
            'access'=>'À Taliouine ; accès extérieur uniquement. Vérifiez les restrictions locales avant le déplacement.',
            'best_season'=>'Toute l’année ; lumière douce en fin de journée.',
            'activities'=>'Observation extérieure, photographie patrimoniale.',
            'safety'=>'Accès intérieur déconseillé en raison d’un risque d’éboulement ; respectez les barrières et consignes.',
            'highlights'=>"Architecture de kasbah\nMémoire du pouvoir des Glaoui\nPanorama sur Taliouine",
            'history'=>'La kasbah aurait été le siège du pouvoir des Glaoui sur la région jusqu’en 1956 selon la source touristique régionale.',
            'culture'=>'Témoignage de l’architecture de terre et de l’histoire politique du Souss et du Haut Atlas.',
            'on_the_way'=>'À combiner avec le centre de Taliouine et le safran.',
            'verification'=>'verified','featured'=>1,'offbeat'=>0,
            'image'=>$kasbahTaliouine,'image_source'=>$commons.'Taliouine_Kasbah_05.JPG','photographer'=>'Julian Nyča','license'=>'CC BY-SA 3.0','period'=>'Contemporaine · 2013',
            'gallery'=>array(
                array('url'=>$kasbahTaliouine,'source'=>$commons.'Taliouine_Kasbah_05.JPG','author'=>'Julian Nyča','license'=>'CC BY-SA 3.0','period'=>'Contemporaine · 2013','caption'=>'Vue extérieure de la kasbah du Glaoui'),
            ),
        ),
        array(
            'slug'=>'jbel-siroua','title'=>'Jbel Siroua',
            'name_ar'=>'جبل سيروا','name_en'=>'Mount Siroua',
            'excerpt'=>'Massif montagneux entre Haut Atlas et Anti-Atlas, culminant à plus de 3 300 m, au-dessus des terres du safran.',
            'content'=>'<p>Le Jbel Siroua (ou Sirwa) est un massif montagneux situé entre le Haut Atlas et l’Anti-Atlas, dont le sommet atteint environ 3 304 m. Ses paysages volcaniques et ses villages de montagne dominent la région de Taliouine.</p><p>Le massif est aussi un territoire de transhumance et de cultures de montagne, en lien avec la renommée safranière de Taliouine. Les itinéraires de randonnée doivent être préparés avec des guides locaux et les conditions d’accès vérifiées.</p>',
            'category'=>'Montagnes','zone'=>'Vallée de l’Aoulouz & Taliouine','commune'=>'Askaouen',
            'lat'=>30.70405,'lng'=>-7.62226,'elevation'=>3304,
            'source'=>'https://fr.wikipedia.org/wiki/Djebel_Sirwa','coordinate_source'=>$wikidata.'Q3163385',
            'access'=>'Accès montagneux depuis Taliouine et les villages du piémont ; itinéraires à confirmer auprès de guides locaux.',
            'best_season'=>'Été et début d’automne pour la haute montagne ; éviter l’hiver.',
            'activities'=>'Randonnée, trekking, découverte des villages de montagne.',
            'safety'=>'Montagne : conditions météo changeantes, prévoir un guide local et une bonne préparation.',
            'highlights'=>"Sommet à 3 304 m\nPaysages volcaniques et villages de montagne\nTerroir du safran",
            'history'=>'Le massif du Siroua constitue un repère géographique majeur entre le Souss, le Haut Atlas et le Drâa.',
            'culture'=>'Transhumance, cultures de montagne et lien avec Taliouine.',
            'on_the_way'=>'Depuis Taliouine, routes vers les villages du piémont du Siroua.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$sirouaPhoto,'image_source'=>$commons.'Massif_du_Siroua.JPG','photographer'=>'Fabrice Cadou','license'=>'CC BY-SA 3.0','period'=>'Contemporaine · 2007',
            'gallery'=>array(
                array('url'=>$sirouaPhoto,'source'=>$commons.'Massif_du_Siroua.JPG','author'=>'Fabrice Cadou','license'=>'CC BY-SA 3.0','period'=>'Contemporaine · 2007','caption'=>'Massif du Siroua'),
            ),
        ),
        array(
            'slug'=>'tisrasse','title'=>'Tisrasse',
            'name_ar'=>'تيسراس','name_en'=>'Tisrasse',
            'excerpt'=>'Commune rurale de l’est de la province, sur les reliefs qui dominent la vallée de l’Aoulouz.',
            'content'=>'<p>Tisrasse est une commune rurale de l’est de la province de Taroudant, au-dessus de la vallée de l’Aoulouz. Le territoire est marqué par les reliefs, les villages et les cultures en terrasses.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Vallée de l’Aoulouz & Taliouine','commune'=>'Tisrasse',
            'lat'=>30.729722,'lng'=>-8.087778,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q7809623',
            'access'=>'Depuis la route de Taliouine, routes de montagne vers Tisrasse ; vérifiez les conditions locales.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Paysages de montagne, randonnée avec guide local.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Reliefs au-dessus de la vallée\nVillages de montagne",
            'history'=>'Commune rurale du registre administratif HCP de la province de Taroudant.',
            'culture'=>'Vie rurale et agriculture de montagne.',
            'on_the_way'=>'À proximité de la route Taroudant–Taliouine.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>'','image_source'=>'','photographer'=>'','license'=>'','period'=>'Contemporaine','gallery'=>array(),
        ),
        array(
            'slug'=>'zagmouzen','title'=>'Zagmouzen',
            'name_ar'=>'زڭموزن','name_en'=>'Zagmouzen',
            'excerpt'=>'Commune rurale de l’arrière-pays de Taliouine, au cœur des paysages du Safran et du Siroua.',
            'content'=>'<p>Zagmouzen est une commune rurale située à l’est de Taliouine, dans l’arrière-pays safranier. Elle associe villages, terres agricoles et paysages de montagne.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Vallée de l’Aoulouz & Taliouine','commune'=>'Zagmouzen',
            'lat'=>30.568889,'lng'=>-7.855556,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q8064399',
            'access'=>'Depuis Taliouine par les routes locales ; vérifiez l’état des pistes et les conditions d’accès.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Découverte rurale, paysages, rencontres locales.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Arrière-pays de Taliouine\nPaysages ruraux et montagneux",
            'history'=>'Commune rurale du registre administratif HCP de la province de Taroudant.',
            'culture'=>'Agriculture et vie villageoise.',
            'on_the_way'=>'À l’est de Taliouine.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>'','image_source'=>'','photographer'=>'','license'=>'','period'=>'Contemporaine','gallery'=>array(),
        ),
        array(
            'slug'=>'tassousfi','title'=>'Tassousfi',
            'name_ar'=>'تسوسفي','name_en'=>'Tassousfi',
            'excerpt'=>'Commune rurale de l’est de la province, entre Taliouine et les reliefs du Siroua.',
            'content'=>'<p>Tassousfi est une commune rurale de l’est de la province de Taroudant, dans la zone de Taliouine. Elle offre des paysages agricoles et montagneux caractéristiques de l’arrière-pays.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Vallée de l’Aoulouz & Taliouine','commune'=>'Tassoussfi',
            'lat'=>30.488056,'lng'=>-7.871111,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q7687659',
            'access'=>'Depuis Taliouine par les routes locales ; vérifiez les conditions d’accès sur place.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Découverte rurale, paysages.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Villages et paysages de l’arrière-pays de Taliouine",
            'history'=>'Commune rurale du registre administratif HCP de la province de Taroudant.',
            'culture'=>'Vie rurale et agriculture.',
            'on_the_way'=>'À proximité de Taliouine.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>'','image_source'=>'','photographer'=>'','license'=>'','period'=>'Contemporaine','gallery'=>array(),
        ),

        array(
            'slug'=>'oulad-berhil','title'=>'Oulad Berhil',
            'name_ar'=>'أولاد برحيل','name_en'=>'Oulad Berhil',
            'excerpt'=>'Ville de la vallée du Souss sur l’axe Taroudant–Taliouine, étape traditionnelle vers le pays du safran et l’Anti-Atlas.',
            'content'=>'<p>Oulad Berhil est une ville du Souss-Massa située sur l’axe routier entre Taroudant et Taliouine, dans la région historique des Menabha. Elle constitue une étape pratique pour les voyageurs qui remontent la vallée vers Aoulouz et le pays du safran.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & villes','zone'=>'Vallée de l’Aoulouz & Taliouine','commune'=>'Oulad Berhil',
            'lat'=>30.65,'lng'=>-8.48,'elevation'=>'',
            'source'=>'https://fr.wikipedia.org/wiki/Oulad_Berhil','coordinate_source'=>$wikidata.'Q3358157',
            'access'=>'Sur l’axe routier Taroudant–Taliouine ; transports locaux et état de la route à vérifier sur place.',
            'best_season'=>'Toute l’année ; printemps et automne plus doux.',
            'activities'=>'Étape sur la route de Taliouine, découverte de la vallée du Souss, marchés locaux.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Étape sur l’axe Taroudant–Taliouine\\nVallée du Souss et piémont de l’Atlas",
            'history'=>'Oulad Berhil est une ville du pays des Menabha, sur la route historique reliant le Souss à l’est de la province.',
            'culture'=>'Vie rurale et marchande du Souss, lien avec les villages de la vallée.',
            'on_the_way'=>'Entre Taroudant et Aoulouz : étape naturelle avant Taliouine.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>0,
            'image'=>$ouladBerhilPhoto,'image_source'=>$commons.'Morocco,_Souss-Massa-Draa_Region,_Taroudant_Province,_Oulad_Berhil.JPG','photographer'=>'Vincent van Zeijst','license'=>'CC BY-SA 3.0','period'=>'Contemporaine · 2013',
            'gallery'=>array(
                array('url'=>$ouladBerhilPhoto,'source'=>$commons.'Morocco,_Souss-Massa-Draa_Region,_Taroudant_Province,_Oulad_Berhil.JPG','author'=>'Vincent van Zeijst','license'=>'CC BY-SA 3.0','period'=>'Contemporaine · 2013','caption'=>'Rue principale d’Oulad Berhil'),
            ),
        ),

        // ── Haut Atlas & Toubkal ────────────────────────────────────────────
        array(
            'slug'=>'lac-ifni','title'=>'Lac d’Ifni · Haut Atlas',
            'name_ar'=>'بحيرة إفني','name_en'=>'Lake Ifni',
            'excerpt'=>'Lac de haute montagne dans la commune de Toubkal, au cœur du parc national du Toubkal, à environ 2 295 m d’altitude.',
            'content'=>'<p>Le lac d’Ifni est un lac de montagne situé dans la commune de Toubkal, au cœur du Haut Atlas et du parc national du Toubkal. La Société de Développement Régional du Tourisme indique une altitude d’environ 2 295 m.</p><p>Site naturel protégé, il se découvre dans le cadre d’une randonnée accompagnée. Vérifiez les règles du parc, les conditions météo et l’accessibilité auprès d’un guide local avant de partir.</p>',
            'category'=>'Nature & lacs','zone'=>'Haut Atlas & Toubkal','commune'=>'Toubkal',
            'lat'=>31.0314,'lng'=>-7.88194,'elevation'=>2295,
            'source'=>'https://sdrtourisme-sm.ma/programmes/developpement-tourisme-rural/amenagement-touristique-lac-ifni/','coordinate_source'=>$wikidata.'Q3215341',
            'access'=>'Approche montagnarde depuis la vallée de l’Assif n’Isfoul / Imlil–Toubkal ; itinéraire à confirmer auprès d’un guide local et des autorités du parc.',
            'best_season'=>'Été (juin à septembre) pour les conditions de haute montagne.',
            'activities'=>'Randonnée, trekking, photographie de paysage, bivouac encadré selon réglementation du parc.',
            'safety'=>'Haute montagne : ne partez jamais seul sans guide ; vérifiez météo, équipement et consignes du parc national.',
            'highlights'=>"Lac d’altitude (≈ 2 295 m)\nParc national du Toubkal\nRandonnée de haute montagne",
            'history'=>'Le lac d’Ifni est un site naturel du Haut Atlas, intégré au parc national du Toubkal, premier parc national du Maroc (créé en 1942).',
            'culture'=>'Territoire amazigh de montagne, pastoralisme et villages du Haut Atlas.',
            'on_the_way'=>'Depuis Taroudant : vallée de l’Aoulouz, Tizi n’Test ou accès par la région d’Imlil/Asni ; vérifiez l’itinéraire calculé et les conditions locales.',
            'verification'=>'verified','featured'=>1,'offbeat'=>1,
            'image'=>$lacIfni,'image_source'=>$commons.'Lake_Ifni.jpg','photographer'=>'Anass ERRIHANI','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2015',
            'gallery'=>array(
                array('url'=>$lacIfni,'source'=>$commons.'Lake_Ifni.jpg','author'=>'Anass ERRIHANI','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2015','caption'=>'Lac d’Ifni dans le Haut Atlas'),
            ),
        ),
        array(
            'slug'=>'parc-national-toubkal','title'=>'Parc national du Toubkal',
            'name_ar'=>'المنتزه الوطني لتوبقال','name_en'=>'Toubkal National Park',
            'excerpt'=>'Premier parc national du Maroc (1942), protecteur des écosystèmes de haute montagne du Haut Atlas.',
            'content'=>'<p>Le parc national du Toubkal est le plus ancien parc national du Maroc, créé en 1942. Il protège un vaste territoire de haute montagne du Haut Atlas, partagé entre plusieurs provinces dont celle de Taroudant (commune de Toubkal).</p><p>Le parc englobe des sommets, des vallées, des lacs et des villages amazighs. Sa fréquentation doit respecter les règles de protection de la nature et les consignes locales.</p>',
            'category'=>'Parcs & réserves','zone'=>'Haut Atlas & Toubkal','commune'=>'Toubkal',
            'lat'=>31.0833,'lng'=>-7.8333,'elevation'=>4167,
            'source'=>'https://fr.wikipedia.org/wiki/Parc_national_de_Toubkal','coordinate_source'=>$wikidata.'Q1969097',
            'access'=>'Accès par les vallées du Haut Atlas (Imlil, Asni, Tizi n’Test) ; plusieurs portes d’entrée selon l’itinéraire.',
            'best_season'=>'Été pour la randonnée ; hiver pour l’alpinisme encadré.',
            'activities'=>'Randonnée, trekking, alpinisme, observation des paysages.',
            'safety'=>'Respectez la réglementation du parc ; guide et équipement obligatoires en haute montagne.',
            'highlights'=>"Premier parc national du Maroc (1942)\nSommets, lacs et vallées du Haut Atlas\nVillages amazighs",
            'history'=>'Créé en 1942, le parc national du Toubkal est le premier parc national du Maroc.',
            'culture'=>'Territoire de communautés amazighes de montagne.',
            'on_the_way'=>'À proximité du lac d’Ifni et du col du Tizi n’Test.',
            'verification'=>'verified','featured'=>0,'offbeat'=>0,
            'image'=>$toubkalHikers,'image_source'=>$commons.'Jebel_Toubkal_and_a_group_of_hikers.jpg','photographer'=>'Kurinurm','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2022',
            'gallery'=>array(
                array('url'=>$toubkalHikers,'source'=>$commons.'Jebel_Toubkal_and_a_group_of_hikers.jpg','author'=>'Kurinurm','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2022','caption'=>'Randonneurs dans le massif du Toubkal (parc national du Toubkal)'),
                array('url'=>$toubkalPark,'source'=>$commons.'Toubkal_National_Park_06.jpg','author'=>'Erokhin','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2017','caption'=>'Paysage du parc national du Toubkal'),
                array('url'=>$toubkalBlossom,'source'=>$commons.'Spring_blossom_Toubkal_National_Park.jpg','author'=>'Toni Wöhrl','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2011','caption'=>'Floraison printanière au pied du Jbel Toubkal'),
            ),
        ),
        array(
            'slug'=>'commune-de-toubkal','title'=>'Toubkal (commune)',
            'name_ar'=>'توبقال','name_en'=>'Toubkal Commune',
            'excerpt'=>'Commune rurale de haute montagne de la province de Taroudant, sur les contreforts du Haut Atlas.',
            'content'=>'<p>La commune de Toubkal est une commune rurale de montagne de la province de Taroudant, située dans le Haut Atlas. Elle abrite des villages amazighs, des vallées et une partie du parc national du Toubkal.</p><p>'.$villagesNote.'</p>',
            'category'=>'Montagnes','zone'=>'Haut Atlas & Toubkal','commune'=>'Toubkal',
            'lat'=>30.9925,'lng'=>-7.816667,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q7828533',
            'access'=>'Routes de montagne depuis la vallée de l’Aoulouz et le Tizi n’Test ; conditions à vérifier localement.',
            'best_season'=>'Été ; hiver difficile.',
            'activities'=>'Randonnée, découverte des villages de montagne.',
            'safety'=>'Montagne : vérifiez météo et routes avant de partir ; guide recommandé.',
            'highlights'=>"Villages de haute montagne\nAccès au parc national du Toubkal",
            'history'=>'Commune rurale du Haut Atlas, inscrite au registre administratif HCP.',
            'culture'=>'Culture amazighe de montagne.',
            'on_the_way'=>'Sur les routes du Haut Atlas vers le lac d’Ifni.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$lakeIfniCommune,'image_source'=>$commons.'Lake_Ifni_in_the_Toubkal_commune,_High_Atlas,_Morocco.jpg','photographer'=>'Mounir Neddi','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2022',
            'gallery'=>array(
                array('url'=>$lakeIfniCommune,'source'=>$commons.'Lake_Ifni_in_the_Toubkal_commune,_High_Atlas,_Morocco.jpg','author'=>'Mounir Neddi','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2022','caption'=>'Le lac d’Ifni dans la commune de Toubkal, Haut Atlas'),
            ),
        ),
        array(
            'slug'=>'tizi-ntest','title'=>'Col du Tizi n’Test',
            'name_ar'=>'تيزي نتيست','name_en'=>'Tizi n’Test Pass',
            'excerpt'=>'Col mythique du Haut Atlas (environ 2 092 m) reliant la vallée du Souss à la plaine de Marrakech.',
            'content'=>'<p>Le Tizi n’Test est un col de montagne du Haut Atlas, célèbre pour sa route sinueuse qui relie la vallée du Souss (Taroudant) à la région de Marrakech via Asni. Le col culmine à environ 2 092 m.</p><p>Les paysages y sont spectaculaires : gorges, villages accrochés aux pentes et vues sur les sommets. La route peut être fermée ou difficile en hiver ; vérifiez les conditions avant de vous engager.</p>',
            'category'=>'Montagnes','zone'=>'Haut Atlas & Toubkal','commune'=>'Tizi N\'Test',
            'lat'=>30.844444,'lng'=>-8.39,'elevation'=>2092,
            'source'=>'https://fr.wikipedia.org/wiki/Tizi_n%27Test','coordinate_source'=>$wikidata.'Q7810524',
            'access'=>'Route de montagne depuis Taroudant vers Asni/Marrakech ; vérifiez l’état de la route et la météo avant le départ.',
            'best_season'=>'Printemps, été et automne ; hiver souvent difficile.',
            'activities'=>'Road trip panoramique, photographie, arrêts dans les villages de montagne.',
            'safety'=>'Route étroite et sinueuse ; conduite prudente, éviter la nuit et les intempéries.',
            'highlights'=>"Col à environ 2 092 m\nRoute panoramique du Haut Atlas\nVillages et gorges spectaculaires",
            'history'=>'Le Tizi n’Test est un passage historique entre le Souss et Marrakech, emprunté depuis des siècles par les caravanes et les voyageurs.',
            'culture'=>'Villages amazighs du versant sud du Haut Atlas.',
            'on_the_way'=>'Sur la route entre Taroudant et Asni : villages, points de vue et gorges.',
            'verification'=>'verified','featured'=>1,'offbeat'=>0,
            'image'=>$tiziTestMain,'image_source'=>$commons.'Tizi-n-Test_Marokko.jpg','photographer'=>'Alexander Leisser','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2008',
            'gallery'=>array(
                array('url'=>$tiziTestMain,'source'=>$commons.'Tizi-n-Test_Marokko.jpg','author'=>'Alexander Leisser','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2008','caption'=>'Vue vers le sud depuis le col du Tizi n’Test'),
                array('url'=>$tiziTestRoad,'source'=>$commons.'View_over_R_203_from_Tizi-n-Test.jpg','author'=>'Alexander Leisser','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2008','caption'=>'La route R 203 vers Oulad Berhil vue du Tizi n’Test'),
                array('url'=>$tiziTestPano,'source'=>$commons.'TIZI_N%27TEST_-_panoramio.jpg','author'=>'Angela Stefanoni','license'=>'CC BY 3.0','period'=>'Contemporaine · 2012','caption'=>'Panorama du Tizi n’Test'),
                array('url'=>$tiziTestSnow,'source'=>$commons.'Snow_in_Tizi_N%27Test.jpg','author'=>'Hamzamathiw','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2022','caption'=>'Neige au Tizi n’Test en janvier 2022'),
                array('url'=>$tiziTestSouth,'source'=>$commons.'Tizi-n-Test_from_South.jpg','author'=>'Michaela Göd','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2002','caption'=>'Le versant sud du col, en vélo sur la R 203'),
            ),
        ),
        array(
            'slug'=>'ouneine','title'=>'Ouneine',
            'name_ar'=>'أونين','name_en'=>'Ouneine',
            'excerpt'=>'Village et commune de montagne du Haut Atlas, dans la vallée de l’oued Ouneine.',
            'content'=>'<p>Ouneine est une commune rurale de montagne située au nord-est de la province de Taroudant, dans le Haut Atlas. Le village s’étire dans une vallée encadrée de reliefs.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Haut Atlas & Toubkal','commune'=>'Ouneine',
            'lat'=>30.86761,'lng'=>-8.185659,'elevation'=>'',
            'source'=>'https://fr.wikipedia.org/wiki/Ouneine','coordinate_source'=>$wikidata.'Q7110519',
            'access'=>'Routes de montagne depuis la vallée de l’Aoulouz / Taliouine ; vérifiez l’état des routes sur place.',
            'best_season'=>'Printemps et été.',
            'activities'=>'Randonnée, découverte des villages de montagne.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Vallée de montagne du Haut Atlas\nVillages et terrasses agricoles",
            'history'=>'Commune rurale du Haut Atlas inscrite au registre administratif HCP.',
            'culture'=>'Culture amazighe de montagne.',
            'on_the_way'=>'Dans la vallée au-dessus de la route de Taliouine.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>'','image_source'=>'','photographer'=>'','license'=>'','period'=>'Contemporaine','gallery'=>array(),
        ),
        array(
            'slug'=>'tafingoult','title'=>'Tafingoult',
            'name_ar'=>'تافينگولت','name_en'=>'Tafingoult',
            'excerpt'=>'Commune rurale de montagne du Haut Atlas, sur les pentes dominant la vallée de l’oued.',
            'content'=>'<p>Tafingoult est une commune rurale de montagne de la province de Taroudant, située dans le Haut Atlas. Le territoire comprend des villages, des terrasses cultivées et des paysages de relief.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Haut Atlas & Toubkal','commune'=>'Tafingoult',
            'lat'=>30.766667,'lng'=>-8.383333,'elevation'=>'',
            'source'=>'https://fr.wikipedia.org/wiki/Tafingoult','coordinate_source'=>$wikidata.'Q7674979',
            'access'=>'Routes de montagne depuis la vallée de l’Aoulouz / Ouneine ; vérifiez les conditions locales.',
            'best_season'=>'Printemps et été.',
            'activities'=>'Randonnée, découverte des villages.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Villages et terrasses du Haut Atlas",
            'history'=>'Commune rurale du Haut Atlas inscrite au registre administratif HCP.',
            'culture'=>'Vie montagnarde amazighe.',
            'on_the_way'=>'À proximité de la vallée d’Ouneine.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$tafingoultCommune,'image_source'=>$commons.'Si%C3%A8ge_communal_Tafingoult.jpg','photographer'=>'Hamza Izourane','license'=>'CC BY 4.0','period'=>'Contemporaine · 2022',
            'gallery'=>array(
                array('url'=>$tafingoultCommune,'source'=>$commons.'Si%C3%A8ge_communal_Tafingoult.jpg','author'=>'Hamza Izourane','license'=>'CC BY 4.0','period'=>'Contemporaine · 2022','caption'=>'Siège de la commune rurale de Tafingoult'),
            ),
        ),

        // ── Anti-Atlas & Igiliz ─────────────────────────────────────────────
        array(
            'slug'=>'igiliz','title'=>'Site archéologique d’Igiliz',
            'name_ar'=>'إكيليز','name_en'=>'Igiliz Archaeological Site',
            'excerpt'=>'Site de montagne de l’Anti-Atlas associé aux origines du mouvement almohade au XIIe siècle.',
            'content'=>'<p>Le site archéologique d’Igiliz est situé dans les montagnes de l’Anti-Atlas, dans la commune de Toughmart. La Société de Développement Régional du Tourisme Souss-Massa le présente comme un lieu majeur lié aux débuts du mouvement almohade au XIIe siècle, associé à Ibn Tumart.</p><p>Les fouilles ont mis au jour un ensemble de fortifications et de vestiges médiévaux. Le site est fragile : restez sur les passages autorisés et ne déplacez aucun objet.</p>',
            'category'=>'Archéologie & histoire','zone'=>'Anti-Atlas & Igiliz','commune'=>'Toughmart',
            'lat'=>30.399804,'lng'=>-8.368946,'elevation'=>1354,
            'source'=>'https://sdrtourisme-sm.ma/programmes/developpement-tourisme-rural/site-archeologique-igiliz/','coordinate_source'=>'https://www.openstreetmap.org/?mlat=30.399804&mlon=-8.368946#map=16/30.399804/-8.368946',
            'access'=>'Accès montagneux à confirmer sur place auprès des autorités ou d’un guide local ; suivez la signalétique et les consignes de protection.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Découverte archéologique, randonnée, photographie.',
            'safety'=>'Site protégé : ne déplacez pas les vestiges, restez sur les sentiers autorisés.',
            'highlights'=>"Site médiéval lié aux Almohades\nFortifications et vestiges archéologiques\nPanorama de montagne",
            'history'=>'Igiliz est associé aux débuts du mouvement almohade au XIIe siècle et à la figure d’Ibn Tumart. Les fouilles archéologiques y documentent un établissement fortifié de montagne.',
            'culture'=>'Mémoire historique et patrimoine archéologique de l’Anti-Atlas.',
            'on_the_way'=>'Depuis Taroudant, route vers Toughmart et les villages de l’Anti-Atlas.',
            'verification'=>'verified','featured'=>1,'offbeat'=>1,
            'image'=>$igiliz,'image_source'=>$commons.'Igiliz.png','photographer'=>'J.-P. Van Staëvel','license'=>'CC BY-SA 4.0','period'=>'Contemporaine',
            'gallery'=>array(
                array('url'=>$igiliz,'source'=>$commons.'Igiliz.png','author'=>'J.-P. Van Staëvel','license'=>'CC BY-SA 4.0','period'=>'Contemporaine','caption'=>'Vestiges du site d’Igiliz'),
            ),
        ),
        array(
            'slug'=>'toughmart','title'=>'Toughmart',
            'name_ar'=>'توغمرت','name_en'=>'Toughmart',
            'excerpt'=>'Commune rurale de l’Anti-Atlas, porte d’accès au site archéologique d’Igiliz.',
            'content'=>'<p>Toughmart est une commune rurale de l’Anti-Atlas, dans la province de Taroudant. Elle constitue le territoire d’accès au site archéologique d’Igiliz et offre des paysages de montagne et de villages.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Anti-Atlas & Igiliz','commune'=>'Toughmart',
            'lat'=>30.393611,'lng'=>-8.354722,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q7828832',
            'access'=>'Route depuis Taroudant vers l’est/sud-est ; accès montagneux, vérifiez les conditions locales.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Accès au site d’Igiliz, randonnée, paysages de l’Anti-Atlas.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Porte d’accès au site d’Igiliz\nVillages de l’Anti-Atlas",
            'history'=>'Commune rurale du registre administratif HCP.',
            'culture'=>'Vie rurale amazighe de l’Anti-Atlas.',
            'on_the_way'=>'Sur la route vers le site archéologique d’Igiliz.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>'','image_source'=>'','photographer'=>'','license'=>'','period'=>'Contemporaine','gallery'=>array(),
        ),
        array(
            'slug'=>'azaghar-nirs','title'=>'Azaghar N’Irs',
            'name_ar'=>'أزغار نيرس','name_en'=>'Azaghar N’Irs',
            'excerpt'=>'Vallée et commune rurale de l’Anti-Atlas, entre montagnes et villages traditionnels.',
            'content'=>'<p>Azaghar N’Irs est une commune rurale de l’Anti-Atlas, dans le sud-est de la province de Taroudant. La vallée offre des paysages de montagne, des villages et des cultures locales.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Anti-Atlas & Igiliz','commune'=>'Azaghar N\'Irs',
            'lat'=>30.304312,'lng'=>-8.24742,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q4832115',
            'access'=>'Routes de montagne depuis la région de Toughmart ; vérifiez les conditions d’accès.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Découverte rurale, randonnée avec guide local.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Vallée de l’Anti-Atlas\nVillages et paysages de montagne",
            'history'=>'Commune rurale du registre administratif HCP.',
            'culture'=>'Vie rurale amazighe.',
            'on_the_way'=>'À proximité d’Igiliz et de Toughmart.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>'','image_source'=>'','photographer'=>'','license'=>'','period'=>'Contemporaine','gallery'=>array(),
        ),
        array(
            'slug'=>'imi-ntayart','title'=>'Imi n’Tayart',
            'name_ar'=>'إمي نتيارت','name_en'=>'Imi n’Tayart',
            'excerpt'=>'Commune rurale de l’Anti-Atlas, au sud-est de Taroudant, dans un paysage de reliefs et de villages.',
            'content'=>'<p>Imi n’Tayart est une commune rurale de la province de Taroudant, située dans l’Anti-Atlas. Le territoire associe villages, reliefs et cultures locales.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Anti-Atlas & Igiliz','commune'=>'Imi N\'Tayart',
            'lat'=>30.328621,'lng'=>-8.392635,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q6003982',
            'access'=>'Routes locales depuis la région de Toughmart / Igiliz ; vérifiez les conditions d’accès.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Découverte rurale, paysages.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Villages de l’Anti-Atlas\nPaysages de reliefs",
            'history'=>'Commune rurale du registre administratif HCP.',
            'culture'=>'Vie rurale amazighe.',
            'on_the_way'=>'À proximité du site d’Igiliz.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>'','image_source'=>'','photographer'=>'','license'=>'','period'=>'Contemporaine','gallery'=>array(),
        ),

        // ── Sud & Anti-Atlas ────────────────────────────────────────────────
        array(
            'slug'=>'irherm','title'=>'Irherm',
            'name_ar'=>'إغرم','name_en'=>'Irherm',
            'excerpt'=>'Ville de l’Anti-Atlas au sud de la province, connue pour son marché et son artisanat.',
            'content'=>'<p>Irherm est une ville de l’Anti-Atlas située au sud de la province de Taroudant. Elle est un centre local pour les villages environnants, avec son marché et ses activités artisanales.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & villes','zone'=>'Sud & Anti-Atlas','commune'=>'Irherm',
            'lat'=>30.09301,'lng'=>-8.49098,'elevation'=>'',
            'source'=>'https://fr.wikipedia.org/wiki/Irherm','coordinate_source'=>$wikidata.'Q3154347',
            'access'=>'Route depuis Taroudant vers le sud (région d’Irherm) ; vérifiez les transports et conditions locales.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Marché local, artisanat, découverte de l’Anti-Atlas.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Marché de l’Anti-Atlas\nArtisanat local",
            'history'=>'Irherm est un centre historique de l’Anti-Atlas, lié au commerce et à l’artisanat de la région.',
            'culture'=>'Artisanat et traditions amazighes de l’Anti-Atlas.',
            'on_the_way'=>'Sur la route du sud depuis Taroudant.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>0,
            'image'=>$irhermPhoto,'image_source'=>$commons.'0682-078-PA214001_Crop.jpg','photographer'=>'MarokkoErfahren','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2015',
            'gallery'=>array(
                array('url'=>$irhermPhoto,'source'=>$commons.'0682-078-PA214001_Crop.jpg','author'=>'MarokkoErfahren','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2015','caption'=>'Irherm (Igherm), Anti-Atlas'),
            ),
        ),
        array(
            'slug'=>'sidi-mzal','title'=>'Sidi Mzal',
            'name_ar'=>'سيدي امزال','name_en'=>'Sidi Mzal',
            'excerpt'=>'Commune rurale du sud de la province, dans les paysages de l’Anti-Atlas.',
            'content'=>'<p>Sidi Mzal est une commune rurale du sud de la province de Taroudant, dans l’Anti-Atlas. Elle offre des paysages de montagne et de villages traditionnels.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Sud & Anti-Atlas','commune'=>'Sidi Mzal',
            'lat'=>29.80024,'lng'=>-8.88921,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q7508799',
            'access'=>'Routes du sud de la province ; vérifiez les conditions locales et les moyens de transport.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Découverte rurale, randonnée avec guide local.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Paysages de l’Anti-Atlas\nVillages traditionnels",
            'history'=>'Commune rurale du registre administratif HCP.',
            'culture'=>'Vie rurale amazighe.',
            'on_the_way'=>'Au sud de la province, au-delà d’Irherm.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>'','image_source'=>'','photographer'=>'','license'=>'','period'=>'Contemporaine','gallery'=>array(),
        ),
        array(
            'slug'=>'ait-abdallah','title'=>'Aït Abdallah',
            'name_ar'=>'آيت عبد الله','name_en'=>'Ait Abdallah',
            'excerpt'=>'Commune rurale du sud de la province de Taroudant, dans l’Anti-Atlas.',
            'content'=>'<p>Aït Abdallah est une commune rurale du sud de la province de Taroudant, dans les montagnes de l’Anti-Atlas. Le territoire est marqué par les villages et les paysages de relief.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Sud & Anti-Atlas','commune'=>'Ait Abdallah',
            'lat'=>29.81382,'lng'=>-8.76863,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q4699230',
            'access'=>'Routes de montagne du sud ; vérifiez les conditions locales.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Découverte rurale, randonnée.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Villages de l’Anti-Atlas\nPaysages de montagne",
            'history'=>'Commune rurale du registre administratif HCP.',
            'culture'=>'Vie rurale amazighe.',
            'on_the_way'=>'Au sud de la province, près de Sidi Mzal.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$aitAbdallahA,'image_source'=>$commons.'A%C3%AFt_Abdallah_CF9A9849.jpg','photographer'=>'Christian Pirkl','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2014',
            'gallery'=>array(
                array('url'=>$aitAbdallahA,'source'=>$commons.'A%C3%AFt_Abdallah_CF9A9849.jpg','author'=>'Christian Pirkl','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2014','caption'=>'Aït Abdallah dans les montagnes de l’Anti-Atlas, province de Taroudant'),
                array('url'=>$aitAbdallahB,'source'=>$commons.'Ait_Abdallah_%28Landschaft%29.jpg','author'=>'Arnold Betten','license'=>'Public domain','period'=>'Contemporaine · 2011','caption'=>'Paysage autour d’Aït Abdallah'),
            ),
        ),

        // ── Ouest & Argana-Inzerki ──────────────────────────────────────────
        array(
            'slug'=>'rucher-inzerki','title'=>'Rucher collectif d’Inzerki',
            'name_ar'=>'مشتة إنزركي','name_en'=>'Inzerki Collective Apiary',
            'excerpt'=>'Patrimoine apicole collectif de l’Anti-Atlas, dans la commune d’Argana, l’un des plus grands ruchers traditionnels au monde.',
            'content'=>'<p>Le rucher d’Inzerki est un ensemble traditionnel de ruches collectives situé dans la commune d’Argana, province de Taroudant. Les ressources touristiques régionales le décrivent comme l’un des plus grands ruchers collectifs traditionnels au monde, associé au miel et aux savoir-faire locaux.</p><p>La date de fondation et les récits historiques nécessitent des sources dédiées avant d’être affirmés. Respectez les ruches et les propriétés privées.</p>',
            'category'=>'Culture & terroir','zone'=>'Ouest & Argana-Inzerki','commune'=>'Argana',
            'lat'=>30.797869,'lng'=>-9.192405,'elevation'=>'',
            'source'=>'https://sdrtourisme-sm.ma/programmes/developpement-tourisme-rural/amenagement-rucher-inzerki/','coordinate_source'=>'https://explore-agadirsoussmassa.com/fr/rucher-inzerki-miel/',
            'access'=>'Accès régional indiqué depuis Agadir par la N8 puis la P1001 ; vérifiez l’état de la route et les conditions locales avant le départ.',
            'best_season'=>'Printemps pour la floraison et l’activité des ruches.',
            'activities'=>'Découverte du patrimoine apicole, rencontre avec les apiculteurs, achat de miel local.',
            'safety'=>'Respectez les ruches et les propriétaires ; ne vous approchez pas sans autorisation.',
            'highlights'=>"Patrimoine apicole collectif\nRuches traditionnelles en terre\nMiel et savoir-faire locaux",
            'history'=>'Le rucher d’Inzerki est un ensemble de ruches collectives traditionnelles de l’Anti-Atlas ; sa fondation exacte reste à documenter par des sources dédiées.',
            'culture'=>'Apiculture traditionnelle et vie communautaire.',
            'on_the_way'=>'Depuis Taroudant, route vers Argana et Inzerki.',
            'verification'=>'verified','featured'=>1,'offbeat'=>1,
            'image'=>$inzerki,'image_source'=>$commons.'Inzerki3.jpg','photographer'=>'Argana92','license'=>'CC0 1.0','period'=>'Contemporaine · 2010',
            'gallery'=>array(
                array('url'=>$inzerki,'source'=>$commons.'Inzerki3.jpg','author'=>'Argana92','license'=>'CC0 1.0','period'=>'Contemporaine · 2010','caption'=>'Rucher collectif d’Inzerki'),
            ),
        ),
        array(
            'slug'=>'argana','title'=>'Argana',
            'name_ar'=>'أرگانة','name_en'=>'Argana',
            'excerpt'=>'Ville et commune de l’ouest de la province, point d’accès au rucher d’Inzerki et aux reliefs de l’Anti-Atlas.',
            'content'=>'<p>Argana est une ville de l’ouest de la province de Taroudant, sur l’axe routier reliant Taroudant à Agadir. Elle sert de point de repère pour découvrir le rucher d’Inzerki et les villages environnants.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & villes','zone'=>'Ouest & Argana-Inzerki','commune'=>'Argana',
            'lat'=>30.780384,'lng'=>-9.123665,'elevation'=>'',
            'source'=>'https://fr.wikipedia.org/wiki/Argana','coordinate_source'=>$wikidata.'Q2860899',
            'access'=>'Sur l’axe routier Taroudant–Agadir ; transports locaux à vérifier sur place.',
            'best_season'=>'Toute l’année.',
            'activities'=>'Étape vers Inzerki, découverte de l’arrière-pays.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Porte d’accès au rucher d’Inzerki\nPaysages de l’ouest de la province",
            'history'=>'Argana est un centre local de l’ouest taroudanti, sur la route d’Agadir.',
            'culture'=>'Vie rurale et arganeraie du Souss.',
            'on_the_way'=>'Sur la route entre Taroudant et Agadir, avant Inzerki.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$arganaPhoto,'image_source'=>$commons.'ARGANA.jpg','photographer'=>'Salwa Jamal Eddine BOUZENDAGA','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2013',
            'gallery'=>array(
                array('url'=>$arganaPhoto,'source'=>$commons.'ARGANA.jpg','author'=>'Salwa Jamal Eddine BOUZENDAGA','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2013','caption'=>'Argana — illustration issue de l’article Wikipédia de la commune'),
            ),
        ),
        array(
            'slug'=>'tamaloukte','title'=>'Tamaloukte',
            'name_ar'=>'تملوكت','name_en'=>'Tamaloukte',
            'excerpt'=>'Commune rurale de l’ouest de la province, dans un paysage de collines et de villages.',
            'content'=>'<p>Tamaloukte est une commune rurale de l’ouest de la province de Taroudant. Le territoire associe collines, villages et cultures locales.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Ouest & Argana-Inzerki','commune'=>'Tamaloukte',
            'lat'=>30.614688,'lng'=>-8.827659,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q7680596',
            'access'=>'Routes locales depuis l’axe Taroudant–Agadir ; vérifiez les conditions d’accès.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Découverte rurale, paysages.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Collines et villages de l’ouest\nPaysages ruraux",
            'history'=>'Commune rurale du registre administratif HCP.',
            'culture'=>'Vie rurale amazighe.',
            'on_the_way'=>'À l’ouest de Taroudant.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$tamaloukteCommune,'image_source'=>$commons.'Commune_Tamaloukt_-_2021.jpg','photographer'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021',
            'gallery'=>array(
                array('url'=>$tamaloukteCommune,'source'=>$commons.'Commune_Tamaloukt_-_2021.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021','caption'=>'Siège de la commune de Tamaloukte'),
                array('url'=>$tamaloukteHanouane,'source'=>$commons.'Douar_Hanouane_-_Commune_Tamaloukt_-_Province_de_Taroudant.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021','caption'=>'Douar Hanouane, commune de Tamaloukte'),
                array('url'=>$tamaloukteCollege,'source'=>$commons.'Coll%C3%A8ge_Ennour_-_Tamaloukt_-_2021.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021','caption'=>'Collège Ennour à Tamaloukte'),
            ),
        ),
        array(
            'slug'=>'tafraouten','title'=>'Tafraouten',
            'name_ar'=>'تافراوتن','name_en'=>'Tafraouten',
            'excerpt'=>'Commune rurale de l’ouest de la province, entre la plaine du Souss et les premiers reliefs.',
            'content'=>'<p>Tafraouten est une commune rurale de l’ouest de la province de Taroudant. Elle associe villages, terres agricoles et paysages de collines.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Ouest & Argana-Inzerki','commune'=>'Tafraouten',
            'lat'=>30.705029,'lng'=>-8.882564,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q7674989',
            'access'=>'Routes locales depuis Taroudant ; vérifiez les conditions d’accès.',
            'best_season'=>'Printemps et automne.',
            'activities'=>'Découverte rurale, paysages.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Villages et collines de l’ouest",
            'history'=>'Commune rurale du registre administratif HCP.',
            'culture'=>'Vie rurale amazighe.',
            'on_the_way'=>'À l’ouest de Taroudant.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$tafraoutenCommune,'image_source'=>$commons.'Commune_Tafraouten_-_2021.jpg','photographer'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021',
            'gallery'=>array(
                array('url'=>$tafraoutenCommune,'source'=>$commons.'Commune_Tafraouten_-_2021.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021','caption'=>'Siège de la commune de Tafraouten'),
                array('url'=>$tafraoutenDouar,'source'=>$commons.'Douar_Tamsoult_Commune_rurale_Tafraouten_-_2020.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2020','caption'=>'Douar Tamsoult, commune rurale de Tafraouten'),
            ),
        ),
        array(
            'slug'=>'imoulass','title'=>'Imoulass',
            'name_ar'=>'إيمولاس','name_en'=>'Imoulass',
            'excerpt'=>'Commune rurale de montagne de l’ouest de la province, dans les reliefs du Haut Atlas occidental.',
            'content'=>'<p>Imoulass est une commune rurale de montagne de la province de Taroudant, dans les reliefs du Haut Atlas occidental. Le territoire comprend villages, vallées et terrasses cultivées.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Ouest & Argana-Inzerki','commune'=>'Imoulass',
            'lat'=>30.743611,'lng'=>-8.763333,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q12182733',
            'access'=>'Routes de montagne depuis la région de Taroudant/Argana ; vérifiez les conditions locales.',
            'best_season'=>'Printemps et été.',
            'activities'=>'Randonnée, découverte des villages de montagne.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Villages de montagne\nPaysages du Haut Atlas occidental",
            'history'=>'Commune rurale du registre administratif HCP.',
            'culture'=>'Vie rurale amazighe.',
            'on_the_way'=>'À l’ouest de Taroudant, vers les reliefs.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>$imoulassCommune,'image_source'=>$commons.'Commune_Imoulass_-_2021.jpg','photographer'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021',
            'gallery'=>array(
                array('url'=>$imoulassCommune,'source'=>$commons.'Commune_Imoulass_-_2021.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021','caption'=>'Siège de la commune d’Imoulass'),
                array('url'=>$imoulassAfs,'source'=>$commons.'Douar_Afensou_-_Commune_Imoulass.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021','caption'=>'Douar Afensou, commune d’Imoulass'),
                array('url'=>$imoulassCoop,'source'=>$commons.'Coop%C3%A9rative_Assaka_Arngan_-_Imoulass.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021','caption'=>'Produits de la coopérative Assaka Argan à Imoulass'),
                array('url'=>$imoulassRoad,'source'=>$commons.'RP1727.jpg','author'=>'Hamza Izourane','license'=>'CC BY-SA 4.0','period'=>'Contemporaine · 2021','caption'=>'Route provinciale RP1727 reliant Imoulass à Taroudant'),
            ),
        ),
        array(
            'slug'=>'talmakante','title'=>'Talmakante',
            'name_ar'=>'تلمكانت','name_en'=>'Talmakante',
            'excerpt'=>'Commune rurale de montagne du nord-ouest de la province, dans les reliefs du Haut Atlas.',
            'content'=>'<p>Talmakante est une commune rurale de montagne située au nord-ouest de la province de Taroudant. Elle offre des paysages de reliefs, de vallées et de villages.</p><p>'.$villagesNote.'</p>',
            'category'=>'Villages & vallées','zone'=>'Ouest & Argana-Inzerki','commune'=>'Talmakante',
            'lat'=>30.850693,'lng'=>-8.933906,'elevation'=>'',
            'source'=>$hcp,'coordinate_source'=>$wikidata.'Q7680244',
            'access'=>'Routes de montagne depuis la région d’Argana ; vérifiez les conditions locales.',
            'best_season'=>'Printemps et été.',
            'activities'=>'Randonnée, découverte des villages de montagne.',
            'safety'=>''.$villagesNote,
            'highlights'=>"Villages et vallées de montagne\nPaysages du Haut Atlas",
            'history'=>'Commune rurale du registre administratif HCP.',
            'culture'=>'Vie rurale amazighe.',
            'on_the_way'=>'Au nord-ouest de la province, au-dessus d’Argana.',
            'verification'=>'secondary','featured'=>0,'offbeat'=>1,
            'image'=>'','image_source'=>'','photographer'=>'','license'=>'','period'=>'Contemporaine','gallery'=>array(),
        ),
    );
}

/** Create the geographic zone terms used by the editorial classification. */
function td_seed_tourism_zones(){
    foreach(td_tourism_zones() as $name=>$description){
        if(!term_exists($name,'destination_zone')){
            wp_insert_term($name,'destination_zone',array('description'=>$description));
        }
    }
}
function td_hcp_source_url(){
    return 'https://www.hcp.ma/region-agadir/Caracteristiques-de-la-population-RGPH-2024-Province-Taroudannt_a202.html';
}

/** Import / update the 38 sourced destinations. Idempotent by slug. */
function td_seed_destinations(){
    td_seed_tourism_zones();
    $routes_file=get_template_directory().'/inc/data/routes.json';
    $routes=array();
    if(file_exists($routes_file)){
        $decoded=json_decode(file_get_contents($routes_file),true);
        if(is_array($decoded))$routes=$decoded;
    }
    $count=0;
    foreach(td_destinations_dataset() as $d){
        $existing=get_page_by_path($d['slug'],OBJECT,'destination');
        $postarr=array(
            'post_type'=>'destination','post_status'=>'publish','post_name'=>$d['slug'],
            'post_title'=>$d['title'],'post_excerpt'=>$d['excerpt'],'post_content'=>$d['content'],
        );
        if($existing){$postarr['ID']=$existing->ID;$id=wp_update_post($postarr,true);}
        else{$id=wp_insert_post($postarr,true);}
        if(is_wp_error($id)||!$id)continue;
        // Taxonomies
        foreach(array('destination_category'=>$d['category'],'destination_zone'=>$d['zone'],'destination_commune'=>$d['commune']) as $tax=>$term_name){
            if(!$term_name)continue;
            $term=term_exists($term_name,$tax);
            if(!$term&&$tax!=='destination_commune')$term=wp_insert_term($term_name,$tax);
            if($term&&!is_wp_error($term)){
                wp_set_object_terms($id,array((int)(is_array($term)?$term['term_id']:$term)),$tax,false);
            }
        }
        // Core meta
        $meta=array(
            'td_name_ar'=>$d['name_ar'],'td_name_fr'=>$d['title'],'td_name_en'=>$d['name_en'],
            'td_location_label'=>$d['commune'],'td_source_url'=>$d['source'],'td_coordinate_source_url'=>$d['coordinate_source'],
            'td_verified_on'=>'2026-12-15','td_access_note'=>$d['access'],'td_best_season'=>$d['best_season'],
            'td_activities'=>$d['activities'],'td_safety'=>$d['safety'],'td_highlights'=>$d['highlights'],
            'td_history'=>$d['history'],'td_culture'=>$d['culture'],'td_on_the_way'=>$d['on_the_way'],
            'td_remote_image_url'=>$d['image'],'td_image_source_url'=>$d['image_source'],
            'td_photographer'=>$d['photographer'],'td_license'=>$d['license'],'td_image_period'=>$d['period'],
            'td_verification_level'=>$d['verification'],'td_featured'=>!empty($d['featured'])?'1':'','td_offbeat'=>!empty($d['offbeat'])?'1':'',
            'td_gallery_json'=>!empty($d['gallery'])?wp_json_encode($d['gallery'],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE):'',
        );
        if($d['elevation']!=='')$meta['td_elevation_m']=$d['elevation'];
        foreach($meta as $k=>$v)update_post_meta($id,$k,$v);
        update_post_meta($id,'td_latitude',td_sanitize_coordinate($d['lat']));
        update_post_meta($id,'td_longitude',td_sanitize_coordinate($d['lng']));
        // Real routing metadata
        if(isset($routes[$d['slug']])&&empty($routes[$d['slug']]['error'])){
            $r=$routes[$d['slug']];
            update_post_meta($id,'td_route_distance_km',(string)$r['distance_km']);
            update_post_meta($id,'td_route_duration_min',(int)$r['duration_min']);
            update_post_meta($id,'td_route_via',sanitize_text_field($r['via']));
            update_post_meta($id,'td_route_geometry',wp_json_encode($r['geometry'],JSON_UNESCAPED_SLASHES));
        }
        $count++;
    }
    return $count;
}

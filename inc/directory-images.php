<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Free-licensed Wikimedia Commons illustrations used by the directory.
 * They illustrate the town or landscape around the record — never the
 * establishment itself — and every card/detail page says so explicitly.
 */
function td_directory_images() {
    $commons = 'https://commons.wikimedia.org/wiki/File:';
    $wd = 'https://upload.wikimedia.org/wikipedia/commons/';
    return array(
        'walls' => array(
            'url' => $wd . 'thumb/b/b4/Taroudant_Walls_-_May_2016.jpg/1280px-Taroudant_Walls_-_May_2016.jpg',
            'source' => $commons . 'Taroudant_Walls_-_May_2016.jpg',
            'author' => 'Hamza Izourane', 'license' => 'CC BY-SA 4.0', 'period' => 'Contemporaine · 2016',
        ),
        'night' => array(
            'url' => $wd . 'thumb/8/84/Taroudant_old_wall_in_night.jpg/1280px-Taroudant_old_wall_in_night.jpg',
            'source' => $commons . 'Taroudant_old_wall_in_night.jpg',
            'author' => 'JBPedia', 'license' => 'CC BY-SA 4.0', 'period' => 'Contemporaine · 2025',
        ),
        'assarag' => array(
            'url' => $wd . 'thumb/7/7a/Place_Assarag_%2812-02-2021%29.jpg/1280px-Place_Assarag_%2812-02-2021%29.jpg',
            'source' => $commons . 'Place_Assarag_(12-02-2021).jpg',
            'author' => 'Hamza Izourane', 'license' => 'CC BY-SA 4.0', 'period' => 'Contemporaine · 2021',
        ),
        'tiout' => array(
            'url' => $wd . 'thumb/8/85/Oasis_Tiout%2C_Taroudant_province%2C_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg/1280px-Oasis_Tiout%2C_Taroudant_province%2C_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg',
            'source' => $commons . 'Oasis_Tiout,_Taroudant_province,_Morocco_-_منظرن_في_منطقة_تيوت_نواحي_تارودانت.jpg',
            'author' => 'طالب الجنان', 'license' => 'CC BY-SA 4.0', 'period' => 'Contemporaine',
        ),
        'tiout_kasbah' => array(
            'url' => $wd . 'thumb/2/2d/Tiout%2C_Morocco_-_The_Kasbah.jpg/1280px-Tiout%2C_Morocco_-_The_Kasbah.jpg',
            'source' => $commons . 'Tiout,_Morocco_-_The_Kasbah.jpg',
            'author' => 'Wikimedia Commons contributor', 'license' => 'CC BY-SA 4.0', 'period' => 'Contemporaine',
        ),
        'crocus' => array(
            'url' => $wd . 'thumb/3/32/Crocus_sativus%2C_Taliouine%2C_Morocco_01.jpg/1280px-Crocus_sativus%2C_Taliouine%2C_Morocco_01.jpg',
            'source' => $commons . 'Crocus_sativus,_Taliouine,_Morocco_01.jpg',
            'author' => 'François-Rodolphe Ingold', 'license' => 'CC BY 4.0', 'period' => 'Contemporaine',
        ),
        'kasbah_taliouine' => array(
            'url' => $wd . 'thumb/5/59/Taliouine_Kasbah_05.JPG/1280px-Taliouine_Kasbah_05.JPG',
            'source' => $commons . 'Taliouine_Kasbah_05.JPG',
            'author' => 'Julian Nyča', 'license' => 'CC BY-SA 3.0', 'period' => 'Contemporaine',
        ),
        'lac_ifni' => array(
            'url' => $wd . 'thumb/e/e7/Lake_Ifni.jpg/1280px-Lake_Ifni.jpg',
            'source' => $commons . 'Lake_Ifni.jpg',
            'author' => 'Anass ERRIHANI', 'license' => 'CC BY-SA 4.0', 'period' => 'Contemporaine',
        ),
        'siroua' => array(
            'url' => $wd . 'thumb/0/0c/Massif_du_Siroua.JPG/1280px-Massif_du_Siroua.JPG',
            'source' => $commons . 'Massif_du_Siroua.JPG',
            'author' => 'Fabrice Cadou', 'license' => 'CC BY-SA 3.0', 'period' => 'Contemporaine',
        ),
        'tizi' => array(
            'url' => $wd . 'thumb/a/ae/Tizi-n-Test_Marokko.jpg/1280px-Tizi-n-Test_Marokko.jpg',
            'source' => $commons . 'Tizi-n-Test_Marokko.jpg',
            'author' => 'Alexander Leisser', 'license' => 'CC BY-SA 4.0', 'period' => 'Contemporaine',
        ),
        'argana' => array(
            'url' => $wd . 'thumb/3/38/ARGANA.jpg/1280px-ARGANA.jpg',
            'source' => $commons . 'ARGANA.jpg',
            'author' => 'Salwa Jamal Eddine BOUZENDAGA', 'license' => 'CC BY-SA 4.0', 'period' => 'Contemporaine',
        ),
        'inzerki' => array(
            'url' => $wd . 'thumb/9/9d/Inzerki3.jpg/1280px-Inzerki3.jpg',
            'source' => $commons . 'Inzerki3.jpg',
            'author' => 'Argana92', 'license' => 'CC0 1.0', 'period' => 'Contemporaine',
        ),
        'oulad_berhil' => array(
            'url' => $wd . 'thumb/0/0e/Morocco%2C_Souss-Massa-Draa_Region%2C_Taroudant_Province%2C_Oulad_Berhil.JPG/1280px-Morocco%2C_Souss-Massa-Draa_Region%2C_Taroudant_Province%2C_Oulad_Berhil.JPG',
            'source' => $commons . 'Morocco,_Souss-Massa-Draa_Region,_Taroudant_Province,_Oulad_Berhil.JPG',
            'author' => 'Vincent van Zeijst', 'license' => 'CC BY-SA 3.0', 'period' => 'Contemporaine',
        ),
        'aoulouz' => array(
            'url' => $wd . 'thumb/3/32/The_well_-_Aoulouz%2C_Morocco.jpg/1280px-The_well_-_Aoulouz%2C_Morocco.jpg',
            'source' => $commons . 'The_well_-_Aoulouz,_Morocco.jpg',
            'author' => 'Yusuf.marokkaner', 'license' => 'CC BY-SA 4.0', 'period' => 'Contemporaine',
        ),
        'toubkal' => array(
            'url' => $wd . 'thumb/5/56/Jebel_Toubkal_and_a_group_of_hikers.jpg/1280px-Jebel_Toubkal_and_a_group_of_hikers.jpg',
            'source' => $commons . 'Jebel_Toubkal_and_a_group_of_hikers.jpg',
            'author' => 'Kurinurm', 'license' => 'CC BY-SA 4.0', 'period' => 'Contemporaine',
        ),
        'assads' => array(
            'url' => $wd . 'c/cc/Assads.jpg',
            'source' => $commons . 'Assads.jpg',
            'author' => 'BlackDot', 'license' => 'Public domain', 'period' => 'Contemporaine',
        ),
        'ait_abdallah' => array(
            'url' => $wd . 'thumb/3/39/A%C3%AFt_Abdallah_CF9A9849.jpg/1280px-A%C3%AFt_Abdallah_CF9A9849.jpg',
            'source' => $commons . 'Aït_Abdallah_CF9A9849.jpg',
            'author' => 'Christian Pirkl', 'license' => 'CC BY-SA 4.0', 'period' => 'Contemporaine',
        ),
    );
}

function td_directory_image($key) {
    $images = td_directory_images();
    return isset($images[$key]) ? $images[$key] : null;
}

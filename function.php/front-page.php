<?php get_header();
$hero_custom = get_theme_mod('td_hero_image');
$hero = $hero_custom ?: 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b4/Taroudant_Walls_-_May_2016.jpg/1920px-Taroudant_Walls_-_May_2016.jpg';
$dest_count = (int) wp_count_posts('destination')->publish;
$stay_count = (int) wp_count_posts('td_stay')->publish;
$activity_count = (int) wp_count_posts('td_activity')->publish;
$map_item_count = $dest_count + $stay_count + $activity_count;
$zones_count = count(get_terms(array('taxonomy' => 'destination_zone', 'hide_empty' => true, 'fields' => 'ids')));
?>
<main id="main-content">
<section class="hero hero-photo" style="--hero-image:url('<?php echo esc_url($hero); ?>')">
  <div class="wrap hero-content">
    <div class="eyebrow"><?php esc_html_e('Souss-Massa · Province de Taroudant · Maroc', 'taroudant-discovery'); ?></div>
    <h1><?php esc_html_e('Taroudant, au-delà des remparts.', 'taroudant-discovery'); ?></h1>
    <p class="hero-lede"><?php esc_html_e('Des montagnes de l’Atlas aux oasis, un voyage au cœur de la culture amazighe, des vallées fertiles et des histoires locales.', 'taroudant-discovery'); ?></p>
    <div class="hero-actions">
      <a class="button button-lg" href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Explorer la province', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
      <a class="button button-lg button-light" href="<?php echo esc_url(td_map_url()); ?>"><?php esc_html_e('Ouvrir la carte', 'taroudant-discovery'); ?></a>
    </div>
    <form class="searchbar" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
      <label class="screen-reader-text" for="td-search"><?php esc_html_e('Rechercher dans le guide', 'taroudant-discovery'); ?></label>
      <input id="td-search" type="search" name="s" placeholder="<?php esc_attr_e('Rechercher une ville, une oasis, une tradition…', 'taroudant-discovery'); ?>">
      <button class="button" type="submit"><?php esc_html_e('Rechercher', 'taroudant-discovery'); ?></button>
    </form>
    <div class="hero-chips">
      <span><?php esc_html_e('À découvrir :', 'taroudant-discovery'); ?></span>
      <?php
      $chips = array(
          'taroudant-medina' => __('Médina de Taroudant', 'taroudant-discovery'),
          'oasis-de-tiout' => __('Oasis de Tiout', 'taroudant-discovery'),
          'taliouine' => __('Taliouine & safran', 'taroudant-discovery'),
          'tizi-ntest' => __('Tizi n’Test', 'taroudant-discovery'),
          'ait-iaaza' => __('Aït Iaâza', 'taroudant-discovery'),
      );
      foreach ($chips as $slug => $label) {
          $chip_post = get_page_by_path($slug, OBJECT, 'destination');
          if ($chip_post) printf('<a href="%s">%s</a>', esc_url(get_permalink($chip_post)), esc_html($label));
      }
      ?>
    </div>
    <div class="hero-credit">
      <?php if ($hero_custom) : ?><?php esc_html_e('Photographie de couverture · réglable dans Apparence → Personnaliser', 'taroudant-discovery'); ?><?php else : ?><a href="https://commons.wikimedia.org/wiki/File:Taroudant_Walls_-_May_2016.jpg" target="_blank" rel="noopener"><?php esc_html_e('Photo : Hamza Izourane · CC BY-SA 4.0', 'taroudant-discovery'); ?></a><?php endif; ?>
    </div>
  </div>
</section>

<section class="section intro-editorial">
  <div class="wrap split">
    <div>
      <div class="eyebrow"><?php esc_html_e('Une province de contrastes', 'taroudant-discovery'); ?></div>
      <h2><?php esc_html_e('Un territoire, mille découvertes.', 'taroudant-discovery'); ?></h2>
      <p><?php esc_html_e('Commencez dans la médina ocre de Taroudant, suivez les vallées vers l’Anti-Atlas, découvrez les oasis et poursuivez jusqu’à Taliouine, où le safran marque l’identité locale. Ce guide rassemble lieux, culture et conseils pratiques autour d’une carte interactive.', 'taroudant-discovery'); ?></p>
      <p><?php esc_html_e('Chaque fiche indique ses sources, sa zone géographique, son niveau de vérification et les crédits de ses photographies : aucune information n’est inventée.', 'taroudant-discovery'); ?></p>
      <a class="text-link" href="<?php echo esc_url(td_about_url()); ?>"><?php esc_html_e('À propos du guide', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
    </div>
    <figure class="editorial-photo">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/85/Oasis_Tiout%2C_Taroudant_province%2C_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg/1280px-Oasis_Tiout%2C_Taroudant_province%2C_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg" alt="<?php esc_attr_e('Palmeraie et oasis de Tioute, dans la province de Taroudant', 'taroudant-discovery'); ?>" loading="lazy">
      <figcaption><span><?php esc_html_e('Oasis de Tioute · Photo : طالب الجنان · CC BY-SA 4.0', 'taroudant-discovery'); ?></span><a href="https://commons.wikimedia.org/wiki/File:Oasis_Tiout,_Taroudant_province,_Morocco_-_%D9%85%D9%86%D8%B8%D8%B1%D9%86_%D9%81%D9%8A_%D9%85%D9%86%D8%B7%D9%82%D8%A9_%D8%AA%D9%8A%D9%88%D8%AA_%D9%86%D9%88%D8%A7%D8%AD%D9%8A_%D8%AA%D8%A7%D8%B1%D9%88%D8%AF%D8%A7%D9%86%D8%AA.jpg" target="_blank" rel="noopener"><?php esc_html_e('Source de l’image', 'taroudant-discovery'); ?> ↗</a></figcaption>
    </figure>
  </div>
</section>

<section class="territory-stats" aria-label="<?php esc_attr_e('La province en chiffres', 'taroudant-discovery'); ?>">
  <div class="wrap territory-inner">
    <div class="territory-stat">
      <strong data-count="16500">16 500</strong>
      <span>km²</span>
      <p><?php esc_html_e('superficie de la province', 'taroudant-discovery'); ?></p>
    </div>
    <div class="territory-stat">
      <strong data-count="89">89</strong>
      <span><?php esc_html_e('communes', 'taroudant-discovery'); ?></span>
      <p><?php esc_html_e('8 urbaines · 81 rurales (HCP)', 'taroudant-discovery'); ?></p>
    </div>
    <div class="territory-stat">
      <strong data-count="<?php echo esc_attr($dest_count); ?>"><?php echo esc_html($dest_count); ?></strong>
      <span><?php esc_html_e('destinations', 'taroudant-discovery'); ?></span>
      <p><?php echo esc_html(sprintf(_n('réparties dans %d zone', 'réparties dans %d zones', $zones_count, 'taroudant-discovery'), $zones_count)); ?></p>
    </div>
    <div class="territory-copy">
      <h2><?php esc_html_e('Toute une province à explorer', 'taroudant-discovery'); ?></h2>
      <p><?php esc_html_e('De la vallée du Souss au Haut Atlas, le territoire réunit villes, villages, cols, lacs et oasis. Parcourez le registre vérifié des communes et suivez le guide au fil des récits locaux.', 'taroudant-discovery'); ?></p>
      <a href="<?php echo esc_url(td_communes_url()); ?>"><?php esc_html_e('Parcourir les 89 communes', 'taroudant-discovery'); ?> →</a>
    </div>
  </div>
  <div class="wrap territory-source"><a href="https://www.hcp.ma/region-agadir/docs/docs/Annuaire%20%20statistique%20regional%20%20Souss%20Massa%202024.pdf#page=18" target="_blank" rel="noopener"><?php esc_html_e('Source : Haut-Commissariat au Plan · Profil de la province de Taroudant', 'taroudant-discovery'); ?> ↗</a></div>
</section>

<section class="section section-alt">
  <div class="wrap">
    <div class="section-head">
      <div>
        <div class="eyebrow"><?php esc_html_e('Explorer par zone', 'taroudant-discovery'); ?></div>
        <h2><?php esc_html_e('Les grands visages de la province', 'taroudant-discovery'); ?></h2>
        <p class="section-intro"><?php esc_html_e('Chaque destination est classée selon sa position géographique réelle et son appartenance administrative vérifiée.', 'taroudant-discovery'); ?></p>
      </div>
      <a class="text-link" href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Toutes les destinations', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
    </div>
    <?php echo wp_kses_post(td_zone_cards()); ?>
  </div>
</section>

<section class="section" id="destinations">
  <div class="wrap">
    <div class="section-head">
      <div>
        <div class="eyebrow"><?php esc_html_e('Choisir sa prochaine étape', 'taroudant-discovery'); ?></div>
        <h2><?php esc_html_e('Lieux qui racontent une histoire', 'taroudant-discovery'); ?></h2>
        <p class="section-intro"><?php esc_html_e('Découvrez d’abord les sites emblématiques, puis utilisez la carte interactive pour explorer les autres coins de la province.', 'taroudant-discovery'); ?></p>
      </div>
      <a class="text-link" href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Toutes les destinations', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
    </div>
    <?php echo td_category_pills(); ?>
    <div class="destination-grid">
      <?php
      $featured = new WP_Query(array('post_type' => 'destination', 'post_status' => 'publish', 'posts_per_page' => 6, 'meta_key' => 'td_featured', 'meta_value' => '1', 'no_found_rows' => true));
      if ($featured->have_posts()) :
          while ($featured->have_posts()) : $featured->the_post(); td_destination_card(); endwhile;
          wp_reset_postdata();
      else :
          $fallback = new WP_Query(array('post_type' => 'destination', 'post_status' => 'publish', 'posts_per_page' => 6, 'no_found_rows' => true));
          if ($fallback->have_posts()) : while ($fallback->have_posts()) : $fallback->the_post(); td_destination_card(); endwhile; wp_reset_postdata();
          else : ?><div class="empty-state"><?php esc_html_e('Lancez Outils → Taroudant setup pour ajouter les premières destinations sourcées.', 'taroudant-discovery'); ?></div><?php endif;
      endif;
      ?>
    </div>
  </div>
</section>

<section class="section section-alt" id="hebergements">
  <div class="wrap">
    <div class="section-head">
      <div>
        <div class="eyebrow"><?php esc_html_e('Où dormir', 'taroudant-discovery'); ?></div>
        <h2><?php esc_html_e('Des adresses pour chaque étape', 'taroudant-discovery'); ?></h2>
        <p class="section-intro"><?php esc_html_e('Hôtels, riads, maisons d’hôtes, gîtes et campings référencés dans la province. Les contacts affichés proviennent de sources publiques vérifiables.', 'taroudant-discovery'); ?></p>
      </div>
      <a class="text-link" href="<?php echo esc_url(td_stays_url()); ?>"><?php echo esc_html(sprintf(_n('%d hébergement référencé', '%d hébergements référencés', $stay_count, 'taroudant-discovery'), $stay_count)); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
    </div>
    <?php echo wp_kses_post(td_directory_pills('stay')); ?>
    <div class="destination-grid directory-grid">
      <?php
      $stays = new WP_Query(array('post_type' => 'td_stay', 'post_status' => 'publish', 'posts_per_page' => 3, 'orderby' => 'title', 'order' => 'ASC', 'no_found_rows' => true));
      if ($stays->have_posts()) : while ($stays->have_posts()) : $stays->the_post(); td_stay_card(); endwhile; wp_reset_postdata();
      else : ?><div class="empty-state"><?php esc_html_e('Aucun hébergement publié pour le moment.', 'taroudant-discovery'); ?></div><?php endif; ?>
    </div>
  </div>
</section>

<section class="section" id="activites">
  <div class="wrap">
    <div class="section-head">
      <div>
        <div class="eyebrow"><?php esc_html_e('Que faire', 'taroudant-discovery'); ?></div>
        <h2><?php esc_html_e('Activités et expériences locales', 'taroudant-discovery'); ?></h2>
        <p class="section-intro"><?php esc_html_e('Nature, aventure, patrimoine, gastronomie et savoir-faire : chaque fiche précise si l’activité se pratique en autonomie ou avec un prestataire identifié.', 'taroudant-discovery'); ?></p>
      </div>
      <a class="text-link" href="<?php echo esc_url(td_activities_url()); ?>"><?php echo esc_html(sprintf(_n('%d activité référencée', '%d activités référencées', $activity_count, 'taroudant-discovery'), $activity_count)); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
    </div>
    <?php echo wp_kses_post(td_directory_pills('activity')); ?>
    <div class="destination-grid directory-grid">
      <?php
      $activities = new WP_Query(array('post_type' => 'td_activity', 'post_status' => 'publish', 'posts_per_page' => 3, 'orderby' => 'title', 'order' => 'ASC', 'no_found_rows' => true));
      if ($activities->have_posts()) : while ($activities->have_posts()) : $activities->the_post(); td_activity_card(); endwhile; wp_reset_postdata();
      else : ?><div class="empty-state"><?php esc_html_e('Aucune activité publiée pour le moment.', 'taroudant-discovery'); ?></div><?php endif; ?>
    </div>
  </div>
</section>

<section class="section section-alt home-map-section">
  <div class="wrap">
    <div class="home-map-card" data-reveal>
      <div class="home-map-panel">
        <div class="eyebrow"><?php esc_html_e('Carte interactive', 'taroudant-discovery'); ?></div>
        <h2><?php esc_html_e('La province sous vos yeux', 'taroudant-discovery'); ?></h2>
        <p><?php esc_html_e('Une seule carte réunit destinations, hébergements et activités. Filtrez par type ou par catégorie, zoomez, changez de fond de carte et ouvrez chaque fiche en un clic.', 'taroudant-discovery'); ?></p>
        <ul class="home-map-points">
          <li><?php echo esc_html(sprintf(_n('%d lieu géolocalisé', '%d lieux géolocalisés', $map_item_count, 'taroudant-discovery'), $map_item_count)); ?></li>
          <li><?php esc_html_e('Destinations, hébergements et activités sur la même carte', 'taroudant-discovery'); ?></li>
          <li><?php esc_html_e('Fonds Plan OpenStreetMap, Satellite Esri et Relief OpenTopoMap', 'taroudant-discovery'); ?></li>
        </ul>
        <div class="home-map-actions">
          <a class="button" href="<?php echo esc_url(td_map_url()); ?>"><?php esc_html_e('Ouvrir la carte complète', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
          <a class="button button-light" href="<?php echo esc_url(td_stays_url()); ?>"><?php esc_html_e('Voir les hébergements', 'taroudant-discovery'); ?></a>
        </div>
      </div>
      <div class="home-map td-map" data-home-map role="application" aria-label="<?php esc_attr_e('Carte interactive des lieux publiés dans la province de Taroudant', 'taroudant-discovery'); ?>"></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <div>
        <div class="eyebrow"><?php esc_html_e('Hors des sentiers battus', 'taroudant-discovery'); ?></div>
        <h2><?php esc_html_e('Des lieux discrets à découvrir', 'taroudant-discovery'); ?></h2>
        <p class="section-intro"><?php esc_html_e('Villages de montagne, vallées et communes rurales : la province se découvre aussi loin des circuits classiques.', 'taroudant-discovery'); ?></p>
      </div>
      <a class="text-link" href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Explorer plus loin', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
    </div>
    <div class="destination-grid">
      <?php
      $offbeat = new WP_Query(array('post_type' => 'destination', 'post_status' => 'publish', 'posts_per_page' => 3, 'meta_key' => 'td_offbeat', 'meta_value' => '1', 'orderby' => 'rand', 'no_found_rows' => true));
      if ($offbeat->have_posts()) : while ($offbeat->have_posts()) : $offbeat->the_post(); td_destination_card(); endwhile; wp_reset_postdata(); endif;
      ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap">
    <div class="section-head">
      <div>
        <div class="eyebrow"><?php esc_html_e('Mémoire visuelle', 'taroudant-discovery'); ?></div>
        <h2><?php esc_html_e('La province en images', 'taroudant-discovery'); ?></h2>
        <p class="section-intro"><?php esc_html_e('Photographies libres et archivées, chacune avec son auteur, sa date, sa source et sa licence.', 'taroudant-discovery'); ?></p>
      </div>
      <a class="text-link" href="<?php echo esc_url(td_photo_archive_url()); ?>"><?php esc_html_e('Ouvrir la photothèque', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
    </div>
    <div class="photo-strip">
      <?php
      $photos = new WP_Query(array('post_type' => 'td_photo', 'post_status' => 'publish', 'posts_per_page' => 8, 'no_found_rows' => true, 'meta_key' => 'td_remote_image_url'));
      if ($photos->have_posts()) :
          while ($photos->have_posts()) : $photos->the_post();
              $pimg = td_image_or_placeholder('medium_large');
              $period = get_post_meta(get_the_ID(), 'td_image_period', true);
              $photog = get_post_meta(get_the_ID(), 'td_photographer', true);
              if (!$pimg) continue;
              ?>
      <a class="photo-tile" href="<?php the_permalink(); ?>">
        <img src="<?php echo esc_url($pimg); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
        <?php if ($period) : ?><span class="photo-tile-period"><?php echo esc_html($period); ?></span><?php endif; ?>
        <span class="photo-tile-cap"><?php the_title(); ?><?php if ($photog) : ?><small>© <?php echo esc_html($photog); ?></small><?php endif; ?></span>
      </a>
      <?php endwhile; wp_reset_postdata(); endif; ?>
    </div>
  </div>
</section>

<section class="saffron-feature">
  <div class="saffron-image">
    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/32/Crocus_sativus%2C_Taliouine%2C_Morocco_01.jpg/1280px-Crocus_sativus%2C_Taliouine%2C_Morocco_01.jpg" alt="<?php esc_attr_e('Fleur de Crocus sativus photographiée à Taliouine', 'taroudant-discovery'); ?>" loading="lazy">
  </div>
  <div class="saffron-copy">
    <div class="eyebrow"><?php esc_html_e('Culture · terroir · saisonnalité', 'taroudant-discovery'); ?></div>
    <h2><?php esc_html_e('Taliouine, là où le safran raconte une histoire', 'taroudant-discovery'); ?></h2>
    <p><?php esc_html_e('Rencontrez les producteurs, découvrez la récolte de la fleur et vérifiez les visites confirmées localement avant de partir. Les périodes de récolte et les événements varient ; ce guide ne publie les dates qu’après confirmation.', 'taroudant-discovery'); ?></p>
    <p class="photo-credit"><?php esc_html_e('Photo : Francois Rodolphe INGOLD · CC BY 4.0', 'taroudant-discovery'); ?> · <a href="https://commons.wikimedia.org/wiki/File:Crocus_sativus,_Taliouine,_Morocco_01.jpg" target="_blank" rel="noopener"><?php esc_html_e('Source de l’image', 'taroudant-discovery'); ?> ↗</a></p>
    <?php $taliouine = get_page_by_path('taliouine', OBJECT, 'destination'); $taliouine_url = $taliouine ? get_permalink($taliouine) : get_post_type_archive_link('destination'); ?>
    <a class="button" href="<?php echo esc_url($taliouine_url); ?>"><?php esc_html_e('Découvrir Taliouine', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <div>
        <div class="eyebrow"><?php esc_html_e('Hier et aujourd’hui', 'taroudant-discovery'); ?></div>
        <h2><?php esc_html_e('Un patrimoine vivant', 'taroudant-discovery'); ?></h2>
        <p class="section-intro"><?php esc_html_e('Comparez deux regards documentés sur les remparts de Taroudant. Les dates et crédits restent attachés à chaque photographie.', 'taroudant-discovery'); ?></p>
      </div>
      <a class="text-link" href="<?php echo esc_url(td_photo_archive_url()); ?>"><?php esc_html_e('Ouvrir la photothèque', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
    </div>
    <div class="comparison-grid">
      <figure>
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/49/Taroudant1998.jpg/960px-Taroudant1998.jpg" alt="<?php esc_attr_e('Porte de la ville de Taroudant, photographie datée de 1998', 'taroudant-discovery'); ?>" loading="lazy">
        <figcaption><strong><?php esc_html_e('Taroudant · 1998', 'taroudant-discovery'); ?></strong><span><?php esc_html_e('Photo : Togodumnus · CC BY-SA 3.0', 'taroudant-discovery'); ?></span><a href="https://commons.wikimedia.org/wiki/File:Taroudant1998.jpg" target="_blank" rel="noopener"><?php esc_html_e('Source et licence', 'taroudant-discovery'); ?> ↗</a></figcaption>
      </figure>
      <figure>
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b4/Taroudant_Walls_-_May_2016.jpg/960px-Taroudant_Walls_-_May_2016.jpg" alt="<?php esc_attr_e('Remparts de Taroudant, photographiés en mai 2016', 'taroudant-discovery'); ?>" loading="lazy">
        <figcaption><strong><?php esc_html_e('Les remparts · 2016', 'taroudant-discovery'); ?></strong><span><?php esc_html_e('Photo : Hamza Izourane · CC BY-SA 4.0', 'taroudant-discovery'); ?></span><a href="https://commons.wikimedia.org/wiki/File:Taroudant_Walls_-_May_2016.jpg" target="_blank" rel="noopener"><?php esc_html_e('Source et licence', 'taroudant-discovery'); ?> ↗</a></figcaption>
      </figure>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap">
    <div class="section-head">
      <div>
        <div class="eyebrow"><?php esc_html_e('Plus qu’une destination', 'taroudant-discovery'); ?></div>
        <h2><?php esc_html_e('Découvrir l’esprit du Souss', 'taroudant-discovery'); ?></h2>
      </div>
    </div>
    <div class="feature-list">
      <article class="feature">
        <span class="feature-index">01</span>
        <h3><?php esc_html_e('Culture amazighe', 'taroudant-discovery'); ?></h3>
        <p><?php esc_html_e('Langue, musique, artisanat et hospitalité : des récits partagés avec respect et attribution claire.', 'taroudant-discovery'); ?></p>
      </article>
      <article class="feature">
        <span class="feature-index">02</span>
        <h3><?php esc_html_e('Paysages de l’Atlas', 'taroudant-discovery'); ?></h3>
        <p><?php esc_html_e('Routes de montagne et décors ruraux, avec des conseils pratiques vérifiés avant publication.', 'taroudant-discovery'); ?></p>
      </article>
      <article class="feature">
        <span class="feature-index">03</span>
        <h3><?php esc_html_e('Vie des oasis', 'taroudant-discovery'); ?></h3>
        <p><?php esc_html_e('Agriculture, palmeraies et patrimoine de l’eau à travers les voix et le travail des communautés locales.', 'taroudant-discovery'); ?></p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap suggest-cta">
    <div>
      <div class="eyebrow"><?php esc_html_e('Savoir local', 'taroudant-discovery'); ?></div>
      <h2><?php esc_html_e('Vous connaissez un lieu à faire connaître ?', 'taroudant-discovery'); ?></h2>
      <p><?php esc_html_e('Partagez une destination et ses sources. Chaque proposition est relue par un administrateur avant publication : rien n’est publié automatiquement.', 'taroudant-discovery'); ?></p>
      <div class="hero-actions">
        <a class="button button-lg" href="<?php echo esc_url(td_suggest_url()); ?>"><?php esc_html_e('Proposer une destination', 'taroudant-discovery'); ?> <span class="btn-arrow" aria-hidden="true">→</span></a>
        <a class="button button-lg button-light" href="<?php echo esc_url(td_about_url()); ?>"><?php esc_html_e('Notre méthode', 'taroudant-discovery'); ?></a>
      </div>
    </div>
    <div class="steps-grid">
      <article class="step-card">
        <span class="step-num">01</span>
        <h3><?php esc_html_e('Proposer', 'taroudant-discovery'); ?></h3>
        <p><?php esc_html_e('Décrivez le lieu, sa commune et joignez les sources ou photos libres dont vous disposez.', 'taroudant-discovery'); ?></p>
      </article>
      <article class="step-card">
        <span class="step-num">02</span>
        <h3><?php esc_html_e('Vérifier', 'taroudant-discovery'); ?></h3>
        <p><?php esc_html_e('L’équipe recoupe la localisation, l’orthographe, les faits et les licences avant toute mise en ligne.', 'taroudant-discovery'); ?></p>
      </article>
      <article class="step-card">
        <span class="step-num">03</span>
        <h3><?php esc_html_e('Publier', 'taroudant-discovery'); ?></h3>
        <p><?php esc_html_e('Une fois approuvée, la fiche rejoint la carte, l’annuaire des communes et la photothèque.', 'taroudant-discovery'); ?></p>
      </article>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>

<?php get_header(); while (have_posts()) : the_post();
$id = get_the_ID();
$details = td_activity_details($id);
$coords = td_coords($id);
$img = td_image_or_placeholder('large');
$cat = td_primary_term_name($id, 'activity_category');
$cat_slug = td_primary_term_slug($id, 'activity_category');
$zone = td_primary_term_name($id, 'activity_zone');
$commune = td_primary_term_name($id, 'activity_commune');
$locality = get_post_meta($id, 'td_location_label', true);
$level = td_verification_level($id);
$requirements = td_split_list($details['requirements']);
$best_season = get_post_meta($id, 'td_best_season', true);
$access = get_post_meta($id, 'td_access_transport', true);
$source = get_post_meta($id, 'td_source_url', true);
$coord_src = get_post_meta($id, 'td_coordinate_source_url', true);
$directions = $coords ? td_gmaps_directions_url($coords[0], $coords[1]) : td_record_maps_url($id, $locality);
$mode_labels = array(
    'independent' => __('À faire en autonomie', 'taroudant-discovery'),
    'provider' => __('Avec un prestataire identifié', 'taroudant-discovery'),
    'mixed' => __('Autonomie ou prestataire local', 'taroudant-discovery'),
);
$mode_label = $mode_labels[$details['mode']] ?? $mode_labels['independent'];
?>
<main id="main-content">
  <header class="destination-hero<?php echo $img ? ' has-image' : ''; ?>"<?php if ($img) : ?> style="--dest-image:url('<?php echo esc_url($img); ?>')"<?php endif; ?>>
    <div class="wrap destination-hero-copy">
      <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Fil d’Ariane', 'taroudant-discovery'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <a href="<?php echo esc_url(td_activities_url()); ?>"><?php esc_html_e('Activités', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <span aria-current="page"><?php the_title(); ?></span>
      </nav>
      <div class="eyebrow"><?php echo esc_html($cat ?: __('Activité', 'taroudant-discovery')); ?><?php if ($commune) : ?> · <?php echo esc_html($commune); ?><?php endif; ?></div>
      <h1><?php the_title(); ?></h1>
      <p class="lede"><?php echo esc_html(get_the_excerpt()); ?></p>
      <div class="tag-row">
        <?php if ($cat) : ?><a class="tag" href="<?php echo esc_url(get_term_link($cat_slug, 'activity_category')); ?>"><?php echo esc_html($cat); ?></a><?php endif; ?>
        <?php if ($zone) : ?><a class="tag" href="<?php echo esc_url(get_term_link(td_primary_term_slug($id, 'activity_zone'), 'activity_zone')); ?>"><?php echo esc_html($zone); ?></a><?php endif; ?>
        <span class="tag"><?php echo esc_html($mode_label); ?></span>
        <?php echo wp_kses_post(td_verification_badge($id)); ?>
      </div>
      <div class="hero-actions">
        <?php if ($directions) : ?><a class="button" href="<?php echo esc_url($directions); ?>" target="_blank" rel="noopener"><?php esc_html_e('Itinéraire Google Maps', 'taroudant-discovery'); ?> ↗</a><?php endif; ?>
        <?php if ($coords) : ?><a class="button button-light" href="#localisation"><?php esc_html_e('Voir sur la carte', 'taroudant-discovery'); ?></a><?php endif; ?>
        <a class="button button-light" href="<?php echo esc_url(td_activities_url()); ?>"><?php esc_html_e('Toutes les activités', 'taroudant-discovery'); ?></a>
      </div>
      <?php if ($img) : ?><p class="hero-credit"><?php echo esc_html(get_post_meta($id, 'td_image_disclaimer', true) ?: __('Photo d’illustration.', 'taroudant-discovery')); ?><?php echo get_post_meta($id, 'td_photographer', true) ? ' · ' . wp_kses_post(td_credit_inner(get_post_meta($id, 'td_photographer', true), get_post_meta($id, 'td_license', true), get_post_meta($id, 'td_image_source_url', true))) : ''; ?></p><?php endif; ?>
    </div>
  </header>

  <div class="section">
    <div class="wrap content-layout">
      <article class="content-main">
        <div class="destination-story"><?php the_content(); ?></div>

        <?php if (!empty($details['provider']) || $requirements) : ?>
        <section class="dest-block">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Organisation', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Comment vivre cette activité', 'taroudant-discovery'); ?></h2></div>
          <dl class="destination-facts">
            <dt><?php esc_html_e('Modalité', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($mode_label); ?></dd>
            <?php if ($details['duration']) : ?><dt><?php esc_html_e('Durée indicative', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($details['duration']); ?></dd><?php endif; ?>
            <?php if ($details['provider']) : ?><dt><?php esc_html_e('Prestataire identifié', 'taroudant-discovery'); ?></dt><dd><?php if ($details['provider_url']) : ?><a href="<?php echo esc_url($details['provider_url']); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html($details['provider']); ?> ↗</a><?php else : ?><?php echo esc_html($details['provider']); ?><?php endif; ?></dd><?php endif; ?>
            <?php if ($best_season) : ?><dt><?php esc_html_e('Meilleure saison', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($best_season); ?></dd><?php endif; ?>
            <?php echo wp_kses_post(td_directory_fact_rows($id, 'activity')); ?>
          </dl>
          <?php if ($requirements) : ?>
          <div class="block-head" style="margin-top:24px"><div class="eyebrow"><?php esc_html_e('À prévoir', 'taroudant-discovery'); ?></div><h3><?php esc_html_e('Équipement et conditions', 'taroudant-discovery'); ?></h3></div>
          <ul class="highlight-list"><?php foreach ($requirements as $requirement) : ?><li><?php echo esc_html($requirement); ?></li><?php endforeach; ?></ul>
          <?php endif; ?>
          <?php if ($details['provider_url'] || $details['provider']) : ?><p class="coordinate-note"><?php esc_html_e('Aucun prix, horaire ni garantie de sécurité n’est publié par ce guide : confirmez directement avec le prestataire.', 'taroudant-discovery'); ?></p><?php endif; ?>
        </section>
        <?php endif; ?>

        <?php if ($access) : ?><aside class="access-callout"><strong><?php esc_html_e('Accès et transport', 'taroudant-discovery'); ?></strong><p><?php echo esc_html($access); ?></p></aside><?php endif; ?>

        <?php if ($coords) : ?>
        <section class="dest-block dest-map-block" id="localisation">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Localisation', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Point de départ', 'taroudant-discovery'); ?></h2></div>
          <div class="detail-map-shell">
            <div class="detail-map td-map" data-single-lat="<?php echo esc_attr($coords[0]); ?>" data-single-lng="<?php echo esc_attr($coords[1]); ?>" data-single-title="<?php echo esc_attr(get_the_title()); ?>" data-single-category="<?php echo esc_attr($cat_slug); ?>" data-single-type="activity"></div>
          </div>
          <p class="coordinate-note"><?php echo esc_html($coords[0] . ', ' . $coords[1]); ?><?php if ($coord_src) : ?> · <a href="<?php echo esc_url($coord_src); ?>" target="_blank" rel="nofollow noopener"><?php esc_html_e('Source des coordonnées', 'taroudant-discovery'); ?> ↗</a><?php endif; ?> · <?php esc_html_e('Repère indicatif : le point de départ réel peut être ailleurs, renseignez-vous sur place.', 'taroudant-discovery'); ?></p>
        </section>
        <?php endif; ?>

        <section class="dest-block dest-sources">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Transparence', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Sources et vérification', 'taroudant-discovery'); ?></h2></div>
          <ul class="source-list">
            <?php if ($source) : ?><li><?php esc_html_e('Source principale', 'taroudant-discovery'); ?> : <a href="<?php echo esc_url($source); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html(wp_parse_url($source, PHP_URL_HOST)); ?> ↗</a></li><?php endif; ?>
            <?php if ($coord_src) : ?><li><?php esc_html_e('Coordonnées', 'taroudant-discovery'); ?> : <a href="<?php echo esc_url($coord_src); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html(wp_parse_url($coord_src, PHP_URL_HOST)); ?> ↗</a></li><?php endif; ?>
            <li><?php echo wp_kses_post(td_verification_badge($id)); ?> — <?php esc_html_e('Vérifié le', 'taroudant-discovery'); ?> <?php echo esc_html(get_post_meta($id, 'td_verified_on', true)); ?></li>
          </ul>
          <p class="coordinate-note"><?php esc_html_e('Cette fiche décrit une activité, pas une offre commerciale : les conditions réelles dépendent de la saison, de la météo et des prestataires locaux.', 'taroudant-discovery'); ?></p>
        </section>
      </article>

      <aside class="destination-sidebar">
        <div class="sidebar-sticky">
          <div class="sidebar-card booking-card">
            <div class="eyebrow"><?php esc_html_e('Passer à l’action', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Préparer cette activité', 'taroudant-discovery'); ?></h2>
            <?php if ($directions) : ?><p><a class="button button-sm" href="<?php echo esc_url($directions); ?>" target="_blank" rel="noopener"><?php echo td_icon('route'); ?> <?php esc_html_e('Itinéraire', 'taroudant-discovery'); ?> ↗</a></p><?php endif; ?>
            <?php if ($details['provider_url']) : ?><p><a class="button button-sm button-light" href="<?php echo esc_url($details['provider_url']); ?>" target="_blank" rel="nofollow noopener"><?php echo td_icon('globe'); ?> <?php esc_html_e('Site du prestataire', 'taroudant-discovery'); ?> ↗</a></p><?php endif; ?>
            <p class="coordinate-note"><?php esc_html_e('Le guide ne vend ni ne réserve cette activité. Contactez un prestataire local ou l’office de tourisme pour les conditions en cours.', 'taroudant-discovery'); ?></p>
          </div>

          <?php $stays_nearby = td_nearby_directory_list($id, 'stay', 3, 90); if ($stays_nearby) : ?>
          <div class="sidebar-card">
            <div class="eyebrow"><?php esc_html_e('Où dormir', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Hébergements proches', 'taroudant-discovery'); ?></h2>
            <?php echo wp_kses_post($stays_nearby); ?>
            <a class="text-link" href="<?php echo esc_url(td_stays_url()); ?>"><?php esc_html_e('Tous les hébergements', 'taroudant-discovery'); ?> →</a>
          </div>
          <?php endif; ?>

          <?php $destinations = td_related_destinations($id, 4); if ($destinations) : ?>
          <div class="sidebar-card">
            <div class="eyebrow"><?php esc_html_e('À combiner', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Destinations liées', 'taroudant-discovery'); ?></h2>
            <ul class="nearby-list">
              <?php foreach ($destinations as $destination_id) : $thumb = td_image_for($destination_id, 'thumbnail'); ?>
              <li><a class="nearby-item" href="<?php echo esc_url(get_permalink($destination_id)); ?>">
                <?php if ($thumb) : ?><img class="nearby-thumb" src="<?php echo esc_url($thumb); ?>" alt="" loading="lazy"><?php else : ?><span class="nearby-thumb placeholder" aria-hidden="true"><?php echo esc_html(mb_substr(get_the_title($destination_id), 0, 1)); ?></span><?php endif; ?>
                <span class="nearby-copy"><strong><?php echo esc_html(get_the_title($destination_id)); ?></strong><small><?php echo esc_html(td_primary_term_name($destination_id, 'destination_zone')); ?></small></span></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endif; ?>

          <div class="sidebar-card">
            <div class="eyebrow"><?php esc_html_e('Une activité à ajouter ?', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Proposer une activité', 'taroudant-discovery'); ?></h2>
            <p><?php esc_html_e('Vous organisez une visite, une randonnée ou un atelier dans la province ? Proposez la fiche : elle sera vérifiée avant publication.', 'taroudant-discovery'); ?></p>
            <a class="button button-sm" href="<?php echo esc_url(td_suggest_url()); ?>"><?php esc_html_e('Proposer un lieu', 'taroudant-discovery'); ?></a>
          </div>
        </div>
      </aside>
    </div>
  </div>
</main>
<?php endwhile; get_footer(); ?>

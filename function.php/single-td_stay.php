<?php get_header(); while (have_posts()) : the_post();
$id = get_the_ID();
$permalink = get_permalink();
$details = td_stay_details($id);
$coords = td_coords($id);
$img = td_image_or_placeholder('large');
$cat = td_primary_term_name($id, 'stay_category');
$cat_slug = td_primary_term_slug($id, 'stay_category');
$zone = td_primary_term_name($id, 'stay_zone');
$commune = td_primary_term_name($id, 'stay_commune');
$locality = get_post_meta($id, 'td_location_label', true);
$level = td_verification_level($id);
$services = td_split_list($details['services']);
$disclaimer = get_post_meta($id, 'td_image_disclaimer', true);
$source = get_post_meta($id, 'td_source_url', true);
$coord_src = get_post_meta($id, 'td_coordinate_source_url', true);
$directions = $coords ? td_gmaps_directions_url($coords[0], $coords[1]) : td_record_maps_url($id, $locality);
?>
<main id="main-content">
  <header class="destination-hero<?php echo $img ? ' has-image' : ''; ?>"<?php if ($img) : ?> style="--dest-image:url('<?php echo esc_url($img); ?>')"<?php endif; ?>>
    <div class="wrap destination-hero-copy">
      <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Fil d’Ariane', 'taroudant-discovery'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <a href="<?php echo esc_url(td_stays_url()); ?>"><?php esc_html_e('Hébergements', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <span aria-current="page"><?php the_title(); ?></span>
      </nav>
      <div class="eyebrow"><?php echo esc_html($cat ?: __('Hébergement', 'taroudant-discovery')); ?><?php if ($commune) : ?> · <?php echo esc_html($commune); ?><?php endif; ?></div>
      <h1><?php the_title(); ?></h1>
      <p class="lede"><?php echo esc_html(get_the_excerpt()); ?></p>
      <div class="tag-row">
        <?php if ($cat) : ?><a class="tag" href="<?php echo esc_url(get_term_link($cat_slug, 'stay_category')); ?>"><?php echo esc_html($cat); ?></a><?php endif; ?>
        <?php if ($zone) : ?><a class="tag" href="<?php echo esc_url(get_term_link(td_primary_term_slug($id, 'stay_zone'), 'stay_zone')); ?>"><?php echo esc_html($zone); ?></a><?php endif; ?>
        <?php echo wp_kses_post(td_verification_badge($id)); ?>
      </div>
      <div class="hero-actions">
        <?php if ($directions) : ?><a class="button" href="<?php echo esc_url($directions); ?>" target="_blank" rel="noopener"><?php esc_html_e('Itinéraire Google Maps', 'taroudant-discovery'); ?> ↗</a><?php endif; ?>
        <?php if ($coords) : ?><a class="button button-light" href="#localisation"><?php esc_html_e('Voir sur la carte', 'taroudant-discovery'); ?></a><?php endif; ?>
        <a class="button button-light" href="<?php echo esc_url(td_stays_url()); ?>"><?php esc_html_e('Tous les hébergements', 'taroudant-discovery'); ?></a>
      </div>
      <?php if ($img && $disclaimer) : ?><p class="hero-credit"><?php echo esc_html($disclaimer); ?><?php echo get_post_meta($id, 'td_photographer', true) ? ' · ' . wp_kses_post(td_credit_inner(get_post_meta($id, 'td_photographer', true), get_post_meta($id, 'td_license', true), get_post_meta($id, 'td_image_source_url', true))) : ''; ?></p><?php endif; ?>
    </div>
  </header>

  <div class="section">
    <div class="wrap content-layout">
      <article class="content-main">
        <div class="destination-story"><?php the_content(); ?></div>

        <?php if ($services) : ?>
        <section class="dest-block">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Sur place', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Services annoncés', 'taroudant-discovery'); ?></h2></div>
          <ul class="highlight-list"><?php foreach ($services as $service) : ?><li><?php echo esc_html($service); ?></li><?php endforeach; ?></ul>
          <p class="coordinate-note"><?php esc_html_e('Liste issue des informations publiées par l’établissement ou son annuaire ; à confirmer à la réservation.', 'taroudant-discovery'); ?></p>
        </section>
        <?php endif; ?>

        <section class="dest-block practical-info">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Préparer le séjour', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Informations pratiques', 'taroudant-discovery'); ?></h2></div>
          <dl class="destination-facts">
            <?php if ($details['address']) : ?><dt><?php esc_html_e('Adresse', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($details['address']); ?></dd><?php endif; ?>
            <?php if ($locality) : ?><dt><?php esc_html_e('Lieu-dit', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($locality); ?></dd><?php endif; ?>
            <?php echo wp_kses_post(td_directory_fact_rows($id, 'stay')); ?>
            <?php if ($details['phone']) : ?><dt><?php esc_html_e('Téléphone', 'taroudant-discovery'); ?></dt><dd><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $details['phone'])); ?>"><?php echo esc_html($details['phone']); ?></a></dd><?php endif; ?>
            <?php if ($details['email']) : ?><dt><?php esc_html_e('E-mail', 'taroudant-discovery'); ?></dt><dd><a href="mailto:<?php echo esc_attr($details['email']); ?>"><?php echo esc_html($details['email']); ?></a></dd><?php endif; ?>
            <?php if ($details['website']) : ?><dt><?php esc_html_e('Site officiel', 'taroudant-discovery'); ?></dt><dd><a href="<?php echo esc_url($details['website']); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html(wp_parse_url($details['website'], PHP_URL_HOST)); ?> ↗</a></dd><?php endif; ?>
            <?php if ($details['price_note']) : ?><dt><?php esc_html_e('Tarifs', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($details['price_note']); ?></dd><?php endif; ?>
            <?php if ($details['checkin']) : ?><dt><?php esc_html_e('Arrivée', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($details['checkin']); ?></dd><?php endif; ?>
            <?php if ($details['accessibility']) : ?><dt><?php esc_html_e('Accessibilité', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($details['accessibility']); ?></dd><?php endif; ?>
          </dl>
          <?php if (!$details['phone'] && !$details['website'] && !$details['email']) : ?><p class="coordinate-note"><?php esc_html_e('Aucun contact public n’a pu être vérifié pour cette adresse. Utilisez la recherche Google Maps ci-dessous ou demandez sur place.', 'taroudant-discovery'); ?></p><?php endif; ?>
        </section>

        <?php if ($coords) : ?>
        <section class="dest-block dest-map-block" id="localisation">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Localisation', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Sur la carte', 'taroudant-discovery'); ?></h2></div>
          <div class="detail-map-shell">
            <div class="detail-map td-map" data-single-lat="<?php echo esc_attr($coords[0]); ?>" data-single-lng="<?php echo esc_attr($coords[1]); ?>" data-single-title="<?php echo esc_attr(get_the_title()); ?>" data-single-category="<?php echo esc_attr($cat_slug); ?>" data-single-type="stay"></div>
          </div>
          <p class="coordinate-note"><?php echo esc_html($coords[0] . ', ' . $coords[1]); ?><?php if ($coord_src) : ?> · <a href="<?php echo esc_url($coord_src); ?>" target="_blank" rel="nofollow noopener"><?php esc_html_e('Source des coordonnées', 'taroudant-discovery'); ?> ↗</a><?php endif; ?> · <?php esc_html_e('Position issue de sources ouvertes ; vérifiez l’entrée exacte sur place.', 'taroudant-discovery'); ?></p>
        </section>
        <?php endif; ?>

        <?php if ($source || $coord_src) : ?>
        <section class="dest-block dest-sources">
          <div class="block-head"><div class="eyebrow"><?php esc_html_e('Transparence', 'taroudant-discovery'); ?></div><h2><?php esc_html_e('Sources et vérification', 'taroudant-discovery'); ?></h2></div>
          <ul class="source-list">
            <?php if ($source) : ?><li><?php esc_html_e('Source principale', 'taroudant-discovery'); ?> : <a href="<?php echo esc_url($source); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html(wp_parse_url($source, PHP_URL_HOST)); ?> ↗</a></li><?php endif; ?>
            <?php if ($coord_src) : ?><li><?php esc_html_e('Coordonnées', 'taroudant-discovery'); ?> : <a href="<?php echo esc_url($coord_src); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html(wp_parse_url($coord_src, PHP_URL_HOST)); ?> ↗</a></li><?php endif; ?>
            <li><?php echo wp_kses_post(td_verification_badge($id)); ?> — <?php esc_html_e('Vérifié le', 'taroudant-discovery'); ?> <?php echo esc_html(get_post_meta($id, 'td_verified_on', true)); ?></li>
          </ul>
        </section>
        <?php endif; ?>
      </article>

      <aside class="destination-sidebar">
        <div class="sidebar-sticky">
          <div class="sidebar-card booking-card">
            <div class="eyebrow"><?php esc_html_e('Préparer la visite', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Contacter l’établissement', 'taroudant-discovery'); ?></h2>
            <?php if ($details['phone']) : ?><p><a class="button button-sm" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $details['phone'])); ?>"><?php echo td_icon('phone'); ?> <?php echo esc_html($details['phone']); ?></a></p><?php endif; ?>
            <?php if ($details['website']) : ?><p><a class="button button-sm button-light" href="<?php echo esc_url($details['website']); ?>" target="_blank" rel="nofollow noopener"><?php echo td_icon('globe'); ?> <?php esc_html_e('Site officiel', 'taroudant-discovery'); ?> ↗</a></p><?php endif; ?>
            <?php if ($directions) : ?><p><a class="text-link" href="<?php echo esc_url($directions); ?>" target="_blank" rel="noopener"><?php esc_html_e('Ouvrir l’itinéraire Google Maps', 'taroudant-discovery'); ?> ↗</a></p><?php endif; ?>
            <p class="coordinate-note"><?php esc_html_e('Aucun tarif, disponibilité ou classement n’est garanti par ce guide. Vérifiez directement auprès de l’établissement.', 'taroudant-discovery'); ?></p>
          </div>

          <?php $activities_nearby = td_nearby_directory_list($id, 'activity', 3, 90); if ($activities_nearby) : ?>
          <div class="sidebar-card">
            <div class="eyebrow"><?php esc_html_e('À proximité', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Activités autour', 'taroudant-discovery'); ?></h2>
            <?php echo wp_kses_post($activities_nearby); ?>
            <a class="text-link" href="<?php echo esc_url(td_activities_url()); ?>"><?php esc_html_e('Toutes les activités', 'taroudant-discovery'); ?> →</a>
          </div>
          <?php endif; ?>

          <?php $destinations = td_related_destinations($id, 4); if ($destinations) : ?>
          <div class="sidebar-card">
            <div class="eyebrow"><?php esc_html_e('À combiner', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Destinations proches', 'taroudant-discovery'); ?></h2>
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
            <div class="eyebrow"><?php esc_html_e('Une adresse à ajouter ?', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Proposer un hébergement', 'taroudant-discovery'); ?></h2>
            <p><?php esc_html_e('Vous gérez cet établissement ou vous connaissez une adresse absente de l’annuaire ? Signalez-la, la rédaction vérifiera les informations avant publication.', 'taroudant-discovery'); ?></p>
            <a class="button button-sm" href="<?php echo esc_url(td_suggest_url()); ?>"><?php esc_html_e('Proposer un lieu', 'taroudant-discovery'); ?></a>
          </div>
        </div>
      </aside>
    </div>
  </div>
</main>
<?php endwhile; get_footer(); ?>

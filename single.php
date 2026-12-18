<?php get_header(); while (have_posts()) : the_post();
$id = get_the_ID();
$type = get_post_type();
$obj = get_post_type_object($type);
$img = td_image_or_placeholder('large');
$lat = get_post_meta($id, 'td_latitude', true);
$lng = get_post_meta($id, 'td_longitude', true);
$loc = get_post_meta($id, 'td_location_label', true);
$src = get_post_meta($id, 'td_source_url', true);
$event_date = get_post_meta($id, 'td_event_date', true);
$booking = get_post_meta($id, 'td_booking_url', true);
$contact = get_post_meta($id, 'td_contact_public', true);
$access = get_post_meta($id, 'td_access_note', true);
$facts = array(
    __('Commune / lieu', 'taroudant-discovery') => $loc,
    __('Date confirmée', 'taroudant-discovery') => $event_date,
    __('Contact public vérifié', 'taroudant-discovery') => $contact,
);
?>
<main id="main-content">
  <header class="page-hero<?php echo $img ? ' has-image' : ''; ?>">
    <div class="wrap archive-intro">
      <div class="eyebrow"><?php echo esc_html($obj ? $obj->labels->singular_name : ''); ?><?php echo $loc ? ' · ' . esc_html($loc) : ''; ?></div>
      <h1 class="page-title"><?php the_title(); ?></h1>
      <?php if (has_excerpt()) : ?><p><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
    </div>
  </header>
  <div class="section">
    <div class="wrap content-layout">
      <article class="content-main">
        <?php if ($img) : ?><figure class="page-featured"><img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"></figure><?php echo wp_kses_post(td_media_credit($id)); endif; ?>
        <?php the_content(); ?>
        <?php $has_facts = array_filter($facts); if ($has_facts) : ?>
          <section class="dest-block practical-info">
            <h2><?php esc_html_e('Informations pratiques', 'taroudant-discovery'); ?></h2>
            <dl class="destination-facts">
              <?php foreach ($facts as $label => $value) : if (!$value) continue; ?>
                <dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html($value); ?></dd>
              <?php endforeach; ?>
            </dl>
          </section>
        <?php endif; ?>
        <?php if ($access) : ?><aside class="access-callout"><strong><?php esc_html_e('Accès et conseils', 'taroudant-discovery'); ?></strong><p><?php echo esc_html($access); ?></p></aside><?php endif; ?>
        <div class="hero-actions">
          <?php if ($booking) : ?><a class="button" href="<?php echo esc_url($booking); ?>" target="_blank" rel="noopener nofollow"><?php esc_html_e('Information / réservation officielle', 'taroudant-discovery'); ?> ↗</a><?php endif; ?>
          <?php if ($lat !== '' && $lng !== '' && $loc !== '') : ?><a class="button button-light" href="<?php echo esc_url('https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($lat . ',' . $lng)); ?>" target="_blank" rel="noopener"><?php esc_html_e('Ouvrir l’itinéraire', 'taroudant-discovery'); ?> ↗</a><?php endif; ?>
        </div>
        <?php if ($src) : ?><p class="coordinate-note"><?php esc_html_e('Source des informations', 'taroudant-discovery'); ?> : <a href="<?php echo esc_url($src); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html(parse_url($src, PHP_URL_HOST)); ?> ↗</a></p><?php endif; ?>
      </article>
      <aside class="destination-sidebar">
        <div class="sidebar-card">
          <div class="eyebrow"><?php esc_html_e('Explorer', 'taroudant-discovery'); ?></div>
          <h2><?php esc_html_e('Continuer la découverte', 'taroudant-discovery'); ?></h2>
          <p><a href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Toutes les destinations', 'taroudant-discovery'); ?> →</a></p>
          <p><a href="<?php echo esc_url(td_map_url()); ?>"><?php esc_html_e('Carte interactive de la province', 'taroudant-discovery'); ?> →</a></p>
          <p><a href="<?php echo esc_url(td_suggest_url()); ?>"><?php esc_html_e('Proposer une correction', 'taroudant-discovery'); ?> →</a></p>
        </div>
      </aside>
    </div>
  </div>
</main>
<?php endwhile; get_footer(); ?>

<?php get_header(); $term = get_queried_object(); ?>
<main id="main-content">
  <header class="page-hero">
    <div class="wrap archive-intro">
      <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Fil d’Ariane', 'taroudant-discovery'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <a href="<?php echo esc_url(td_communes_url()); ?>"><?php esc_html_e('Communes et villages', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <span aria-current="page"><?php single_term_title(); ?></span>
      </nav>
      <div class="eyebrow"><?php esc_html_e('Commune administrative · Province de Taroudant', 'taroudant-discovery'); ?></div>
      <h1 class="page-title"><?php single_term_title(); ?></h1>
      <?php if (!empty($term->description)) : ?><p><?php echo esc_html(wp_strip_all_tags($term->description)); ?></p><?php endif; ?>
      <div class="hero-actions">
        <a class="button button-light" href="https://www.hcp.ma/region-agadir/Caracteristiques-de-la-population-RGPH-2024-Province-Taroudannt_a202.html" target="_blank" rel="noopener"><?php esc_html_e('Source : registre HCP 2024', 'taroudant-discovery'); ?> ↗</a>
        <a class="button button-light" href="<?php echo esc_url(td_communes_url()); ?>"><?php esc_html_e('Toutes les communes', 'taroudant-discovery'); ?></a>
      </div>
    </div>
  </header>
  <section class="section">
    <div class="wrap">
      <div class="section-head">
        <div>
          <div class="eyebrow"><?php esc_html_e('Sur place', 'taroudant-discovery'); ?></div>
          <h2><?php esc_html_e('Lieux à découvrir', 'taroudant-discovery'); ?></h2>
        </div>
      </div>
      <?php if (have_posts()) : ?>
        <p class="archive-count"><?php echo esc_html(sprintf(_n('%d destination publiée dans cette commune', '%d destinations publiées dans cette commune', (int) $wp_query->found_posts, 'taroudant-discovery'), (int) $wp_query->found_posts)); ?></p>
        <div class="destination-grid"><?php while (have_posts()) : the_post(); td_destination_card(); endwhile; ?></div>
        <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => __('← Précédent', 'taroudant-discovery'), 'next_text' => __('Suivant →', 'taroudant-discovery'))); ?>
      <?php else : ?>
        <div class="empty-state">
          <p><?php esc_html_e('Cette commune figure au registre administratif vérifié. Les lieux, itinéraires et photographies y apparaîtront après vérification éditoriale de leurs sources.', 'taroudant-discovery'); ?></p>
          <p><a class="button button-light" href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Voir toutes les destinations', 'taroudant-discovery'); ?></a> <a class="button" href="<?php echo esc_url(td_map_url()); ?>"><?php esc_html_e('Explorer la carte', 'taroudant-discovery'); ?></a></p>
        </div>
      <?php endif; ?>
      <p style="margin-top:32px"><a class="text-link" href="<?php echo esc_url(td_communes_url()); ?>">← <?php esc_html_e('Toutes les communes et villages', 'taroudant-discovery'); ?></a></p>
    </div>
  </section>
</main>
<?php get_footer(); ?>

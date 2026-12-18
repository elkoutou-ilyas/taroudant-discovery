<?php get_header(); ?>
<main id="main-content">
  <header class="page-hero">
    <div class="wrap archive-intro">
      <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Fil d’Ariane', 'taroudant-discovery'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <span aria-current="page"><?php esc_html_e('Photothèque', 'taroudant-discovery'); ?></span>
      </nav>
      <div class="eyebrow"><?php esc_html_e('Mémoire visuelle', 'taroudant-discovery'); ?></div>
      <h1 class="page-title"><?php esc_html_e('Photothèque', 'taroudant-discovery'); ?></h1>
      <p><?php esc_html_e('Images historiques et contemporaines de la province, avec crédit d’auteur, date, source et licence pour chaque fiche.', 'taroudant-discovery'); ?></p>
      <?php $total = (int) $wp_query->found_posts; if ($total) : ?><p><span class="chip"><?php echo esc_html(sprintf(_n('%d photographie référencée', '%d photographies référencées', $total, 'taroudant-discovery'), $total)); ?></span></p><?php endif; ?>
    </div>
  </header>
  <section class="section">
    <div class="wrap">
      <div class="gallery-controls">
        <label><span class="screen-reader-text"><?php esc_html_e('Rechercher une photographie', 'taroudant-discovery'); ?></span><input id="td-gallery-search" type="search" placeholder="<?php esc_attr_e('Rechercher un lieu, une photo…', 'taroudant-discovery'); ?>"></label>
        <select id="td-gallery-period" aria-label="<?php esc_attr_e('Période', 'taroudant-discovery'); ?>">
          <option value=""><?php esc_html_e('Toutes les périodes', 'taroudant-discovery'); ?></option>
          <option value="historique"><?php esc_html_e('Historique', 'taroudant-discovery'); ?></option>
          <option value="contemporaine"><?php esc_html_e('Contemporaine', 'taroudant-discovery'); ?></option>
        </select>
      </div>
      <div class="photo-grid" id="td-photo-grid">
        <?php if (have_posts()) : while (have_posts()) : the_post(); $image = td_image_or_placeholder('large'); $period = get_post_meta(get_the_ID(), 'td_image_period', true); $photog = get_post_meta(get_the_ID(), 'td_photographer', true); ?>
          <article class="photo-card" data-period="<?php echo esc_attr(strtolower($period)); ?>" data-search="<?php echo esc_attr(strtolower(get_the_title() . ' ' . get_the_excerpt() . ' ' . $period . ' ' . $photog)); ?>">
            <a class="photo-card-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php if ($image) : ?><img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy"><?php else : ?><span class="card-placeholder"><span><?php echo esc_html(get_the_title()); ?></span></span><?php endif; ?></a>
            <div class="photo-card-body">
              <?php if ($period) : ?><small><?php echo esc_html($period); ?></small><?php endif; ?>
              <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <p><?php echo esc_html(get_the_excerpt()); ?></p>
              <?php echo wp_kses_post(td_media_credit(get_the_ID())); ?>
              <a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Voir la photographie et sa source', 'taroudant-discovery'); ?> →</a>
            </div>
          </article>
        <?php endwhile; else : ?>
          <div class="empty-state"><?php esc_html_e('Aucune photographie publiée pour le moment.', 'taroudant-discovery'); ?></div>
        <?php endif; ?>
      </div>
      <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => __('← Précédent', 'taroudant-discovery'), 'next_text' => __('Suivant →', 'taroudant-discovery'))); ?>
      <p class="coordinate-note"><?php esc_html_e('Les photographies proviennent de Wikimedia Commons et sont reproduites sous leur licence d’origine (CC BY, CC BY-SA, CC0, domaine public). Consultez la fiche de chaque image pour les conditions de réutilisation.', 'taroudant-discovery'); ?></p>
    </div>
  </section>
</main>
<?php get_footer(); ?>

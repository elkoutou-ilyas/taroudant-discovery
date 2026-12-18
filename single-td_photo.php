<?php get_header(); while (have_posts()) : the_post(); $image = td_image_or_placeholder('large'); $id = get_the_ID(); $period = get_post_meta($id, 'td_image_period', true); $source = get_post_meta($id, 'td_image_source_url', true); ?>
<main id="main-content">
  <header class="page-hero compact">
    <div class="wrap archive-intro">
      <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Fil d’Ariane', 'taroudant-discovery'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <a href="<?php echo esc_url(td_photo_archive_url()); ?>"><?php esc_html_e('Photothèque', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <span aria-current="page"><?php the_title(); ?></span>
      </nav>
      <?php if ($period) : ?><div class="eyebrow"><?php echo esc_html($period); ?></div><?php endif; ?>
      <h1 class="page-title"><?php the_title(); ?></h1>
    </div>
  </header>
  <section class="section">
    <div class="wrap photo-record">
      <figure>
        <?php if ($image) : ?><a href="<?php echo esc_url($image); ?>" data-lightbox data-caption="<?php echo esc_attr(get_the_title()); ?>" style="display:block;cursor:zoom-in"><img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>"></a><?php else : ?><div class="card-placeholder" style="aspect-ratio:4/3"><span><?php echo esc_html(get_the_title()); ?></span></div><?php endif; ?>
        <figcaption><?php echo wp_kses_post(td_media_credit($id)); ?></figcaption>
      </figure>
      <div class="content-main">
        <div class="destination-story"><?php the_content(); ?></div>
        <dl class="photo-facts">
          <dt><?php esc_html_e('Auteur / crédit', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html(get_post_meta($id, 'td_photographer', true) ?: '—'); ?></dd>
          <dt><?php esc_html_e('Période de l’image', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html($period ?: '—'); ?></dd>
          <dt><?php esc_html_e('Licence de réutilisation', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html(get_post_meta($id, 'td_license', true) ?: '—'); ?></dd>
          <dt><?php esc_html_e('Vérifié le', 'taroudant-discovery'); ?></dt><dd><?php echo esc_html(get_post_meta($id, 'td_verified_on', true) ?: '—'); ?></dd>
        </dl>
        <?php if ($source) : ?>
          <p><a class="button" href="<?php echo esc_url($source); ?>" target="_blank" rel="noopener nofollow"><?php esc_html_e('Ouvrir la source d’origine', 'taroudant-discovery'); ?> ↗</a></p>
        <?php endif; ?>
        <p style="margin-top:22px"><a class="text-link" href="<?php echo esc_url(td_photo_archive_url()); ?>">← <?php esc_html_e('Retour à la photothèque', 'taroudant-discovery'); ?></a></p>
      </div>
    </div>
  </section>
</main>
<?php endwhile; get_footer(); ?>

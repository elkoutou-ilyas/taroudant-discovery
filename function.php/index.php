<?php get_header(); ?>
<main id="main-content">
  <header class="page-hero">
    <div class="wrap archive-intro">
      <div class="eyebrow"><?php bloginfo('name'); ?></div>
      <h1 class="page-title"><?php echo is_home() ? esc_html__('Actualités et récits', 'taroudant-discovery') : wp_kses_post(get_the_archive_title()); ?></h1>
    </div>
  </header>
  <section class="section">
    <div class="wrap">
      <?php if (have_posts()) : ?>
        <div class="destination-grid">
          <?php while (have_posts()) : the_post(); $img = td_image_or_placeholder('medium_large'); ?>
            <article class="destination-card">
              <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>"><?php if ($img) : ?><img class="card-image" src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy"><?php else : ?><div class="card-image card-placeholder"><span><?php echo esc_html(get_the_title()); ?></span></div><?php endif; ?></a>
              <div class="card-body">
                <div class="card-meta"><?php echo esc_html(get_the_date()); ?></div>
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(wp_strip_all_tags(get_the_content()), 24)); ?></p>
                <a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Lire la suite', 'taroudant-discovery'); ?> →</a>
              </div>
            </article>
          <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => __('← Précédent', 'taroudant-discovery'), 'next_text' => __('Suivant →', 'taroudant-discovery'))); ?>
      <?php else : ?>
        <div class="empty-state"><?php esc_html_e('Aucun contenu n’a encore été publié ici.', 'taroudant-discovery'); ?></div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>

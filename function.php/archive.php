<?php get_header();
$is_dest_ctx = is_post_type_archive('destination') || is_tax('destination_zone') || is_tax('destination_category');
$current_cat = is_tax('destination_category') ? get_queried_object()->slug : (isset($_GET['category']) ? sanitize_title(wp_unslash($_GET['category'])) : '');
$term = get_queried_object();
$term_desc = ($term && isset($term->description) && $term->description !== '') ? wp_strip_all_tags($term->description) : '';
?>
<main id="main-content">
  <header class="page-hero">
    <div class="wrap archive-intro">
      <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Fil d’Ariane', 'taroudant-discovery'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <?php if ($is_dest_ctx) : ?><a href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Destinations', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span><?php endif; ?>
        <span aria-current="page"><?php echo wp_kses_post(get_the_archive_title()); ?></span>
      </nav>
      <div class="eyebrow"><?php echo $is_dest_ctx ? esc_html__('Explorer la province', 'taroudant-discovery') : esc_html__('Archives', 'taroudant-discovery'); ?></div>
      <h1 class="page-title"><?php echo wp_kses_post(get_the_archive_title()); ?></h1>
      <?php if ($term_desc) : ?><p><?php echo esc_html($term_desc); ?></p><?php else : the_archive_description('<div class="section-intro">', '</div>'); endif; ?>
    </div>
  </header>
  <section class="section">
    <div class="wrap">
      <?php if ($is_dest_ctx) : echo wp_kses_post(td_category_pills($current_cat)); endif; ?>
      <?php if (have_posts()) : ?>
        <p class="archive-count"><?php echo esc_html(sprintf(_n('%d destination publiée', '%d destinations publiées', (int) $wp_query->found_posts, 'taroudant-discovery'), (int) $wp_query->found_posts)); ?></p>
        <div class="destination-grid">
          <?php while (have_posts()) : the_post();
            if ($is_dest_ctx) { td_destination_card(); continue; }
            if (get_post_type() === 'td_stay') { td_stay_card(); continue; }
            if (get_post_type() === 'td_activity') { td_activity_card(); continue; }
            $img = td_image_or_placeholder('medium_large');
          ?>
            <article class="destination-card">
              <div class="card-media">
                <a class="card-media-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                  <?php if ($img) : ?><img class="card-image" src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy"><?php else : ?><span class="card-image card-placeholder"><span><?php echo esc_html(wp_trim_words(get_the_title(), 3, '')); ?></span></span><?php endif; ?>
                </a>
              </div>
              <div class="card-body">
                <div class="card-meta"><?php echo esc_html(get_the_date()); ?></div>
                <h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p class="card-excerpt"><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(wp_strip_all_tags(get_the_content()), 26)); ?></p>
                <div class="card-footer"><span class="card-more" aria-hidden="true"><?php esc_html_e('Lire la suite', 'taroudant-discovery'); ?> →</span></div>
              </div>
            </article>
          <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => __('← Précédent', 'taroudant-discovery'), 'next_text' => __('Suivant →', 'taroudant-discovery'))); ?>
      <?php else : ?>
        <div class="empty-state"><?php esc_html_e('Aucun contenu publié dans cette archive pour le moment.', 'taroudant-discovery'); ?></div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>

<?php get_header(); ?>
<main id="main-content">
  <header class="page-hero">
    <div class="wrap archive-intro">
      <div class="eyebrow"><?php esc_html_e('Recherche dans le guide', 'taroudant-discovery'); ?></div>
      <h1 class="page-title"><?php printf(esc_html__('Résultats pour « %s »', 'taroudant-discovery'), esc_html(get_search_query())); ?></h1>
      <form class="filter-row" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
        <label class="screen-reader-text" for="td-search-results"><?php esc_html_e('Rechercher', 'taroudant-discovery'); ?></label>
        <input id="td-search-results" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>">
        <button class="button" type="submit"><?php esc_html_e('Rechercher', 'taroudant-discovery'); ?></button>
      </form>
    </div>
  </header>
  <section class="section">
    <div class="wrap">
      <?php if (have_posts()) : ?>
        <p class="archive-count"><?php echo esc_html(sprintf(_n('%d résultat trouvé', '%d résultats trouvés', (int) $wp_query->found_posts, 'taroudant-discovery'), (int) $wp_query->found_posts)); ?></p>
        <div class="destination-grid">
          <?php while (have_posts()) : the_post();
            $type = get_post_type();
            if ($type === 'destination') { td_destination_card(); continue; }
            if ($type === 'td_stay') { td_stay_card(); continue; }
            if ($type === 'td_activity') { td_activity_card(); continue; }
            $obj = get_post_type_object($type);
            $img = td_image_or_placeholder('medium_large');
          ?>
            <article class="destination-card">
              <div class="card-media">
                <a class="card-media-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php if ($img) : ?><img class="card-image" src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy"><?php else : ?><span class="card-image card-placeholder"><span><?php echo esc_html(wp_trim_words(get_the_title(), 3, '')); ?></span></span><?php endif; ?></a>
              </div>
              <div class="card-body">
                <div class="card-meta"><?php echo esc_html($obj ? $obj->labels->singular_name : ''); ?></div>
                <h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p class="card-excerpt"><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(wp_strip_all_tags(get_the_content()), 26)); ?></p>
                <div class="card-footer"><span class="card-more" aria-hidden="true"><?php esc_html_e('Découvrir', 'taroudant-discovery'); ?> →</span></div>
              </div>
            </article>
          <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => __('← Précédent', 'taroudant-discovery'), 'next_text' => __('Suivant →', 'taroudant-discovery'))); ?>
      <?php else : ?>
        <div class="empty-state">
          <p><?php esc_html_e('Aucun résultat ne correspond à cette recherche. Essayez un autre lieu, une zone ou une catégorie.', 'taroudant-discovery'); ?></p>
          <p><a class="button" href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Parcourir les destinations', 'taroudant-discovery'); ?></a> <a class="button button-light" href="<?php echo esc_url(td_map_url()); ?>"><?php esc_html_e('Ouvrir la carte', 'taroudant-discovery'); ?></a></p>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>

<?php get_header();
$is_tax = is_tax(array('activity_category', 'activity_zone', 'activity_commune'));
$term = get_queried_object();
$current_cat = is_tax('activity_category') ? $term->slug : (isset($_GET['category']) ? sanitize_title(wp_unslash($_GET['category'])) : '');
$term_desc = ($term && isset($term->description)) ? wp_strip_all_tags($term->description) : '';
?>
<main id="main-content">
  <header class="page-hero">
    <div class="wrap archive-intro">
      <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Fil d’Ariane', 'taroudant-discovery'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <a href="<?php echo esc_url(td_activities_url()); ?>"><?php esc_html_e('Activités', 'taroudant-discovery'); ?></a><span class="sep" aria-hidden="true">/</span>
        <span aria-current="page"><?php echo $is_tax ? esc_html($term->name) : esc_html__('Toutes les activités', 'taroudant-discovery'); ?></span>
      </nav>
      <div class="eyebrow"><?php esc_html_e('Nature, patrimoine et savoir-faire', 'taroudant-discovery'); ?></div>
      <h1 class="page-title"><?php echo $is_tax ? esc_html($term->name) : esc_html__('Activités', 'taroudant-discovery'); ?></h1>
      <p><?php echo $term_desc ? esc_html($term_desc) : esc_html__('Balades, treks, patrimoine, gastronomie et rencontres locales. Les fiches distinguent les activités réalisables en autonomie de celles proposées par un prestataire identifié, sans prix ni horaire inventé.', 'taroudant-discovery'); ?></p>
      <div class="hero-actions">
        <a class="button" href="<?php echo esc_url(td_map_url()); ?>"><?php esc_html_e('Voir sur la carte', 'taroudant-discovery'); ?></a>
        <a class="button button-light" href="<?php echo esc_url(td_stays_url()); ?>"><?php esc_html_e('Hébergements', 'taroudant-discovery'); ?></a>
      </div>
    </div>
  </header>
  <section class="section">
    <div class="wrap">
      <?php echo wp_kses_post(td_directory_pills('activity', $current_cat)); ?>
      <?php echo wp_kses_post(td_directory_filters('activity')); ?>
      <?php if (have_posts()) : ?>
        <p class="archive-count"><?php echo esc_html(sprintf(_n('%d activité référencée', '%d activités référencées', (int) $wp_query->found_posts, 'taroudant-discovery'), (int) $wp_query->found_posts)); ?><?php echo ($current_cat || isset($_GET['zone']) || isset($_GET['s'])) ? esc_html__(' avec les filtres actifs', 'taroudant-discovery') : ''; ?></p>
        <div class="destination-grid directory-grid">
          <?php while (have_posts()) : the_post(); td_activity_card(); endwhile; ?>
        </div>
        <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => __('← Précédent', 'taroudant-discovery'), 'next_text' => __('Suivant →', 'taroudant-discovery'))); ?>
      <?php else : ?>
        <div class="empty-state">
          <p><?php esc_html_e('Aucune activité ne correspond à cette recherche. Essayez une autre catégorie, une autre zone ou effacez les filtres.', 'taroudant-discovery'); ?></p>
          <p><a class="button button-sm" href="<?php echo esc_url(td_activities_url()); ?>"><?php esc_html_e('Voir toutes les activités', 'taroudant-discovery'); ?></a></p>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>

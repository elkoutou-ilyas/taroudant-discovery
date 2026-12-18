<?php get_header(); ?>
<main id="main-content">
  <?php while (have_posts()) : the_post(); ?>
    <header class="page-hero">
      <div class="wrap archive-intro">
        <div class="eyebrow"><?php bloginfo('name'); ?></div>
        <h1 class="page-title"><?php the_title(); ?></h1>
      </div>
    </header>
    <div class="section">
      <div class="wrap content-layout">
        <article class="content-main">
          <?php if (has_post_thumbnail()) : ?><figure class="page-featured"><?php the_post_thumbnail('large'); ?></figure><?php endif; ?>
          <?php the_content(); wp_link_pages(); ?>
        </article>
        <aside class="destination-sidebar">
          <div class="sidebar-card">
            <div class="eyebrow"><?php esc_html_e('Explorer', 'taroudant-discovery'); ?></div>
            <h2><?php esc_html_e('Continuer la découverte', 'taroudant-discovery'); ?></h2>
            <p><a href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Toutes les destinations', 'taroudant-discovery'); ?> →</a></p>
            <p><a href="<?php echo esc_url(td_map_url()); ?>"><?php esc_html_e('Carte interactive de la province', 'taroudant-discovery'); ?> →</a></p>
            <p><a href="<?php echo esc_url(td_communes_url()); ?>"><?php esc_html_e('Annuaire des 89 communes', 'taroudant-discovery'); ?> →</a></p>
            <p><a href="<?php echo esc_url(td_photo_archive_url()); ?>"><?php esc_html_e('Photothèque historique et contemporaine', 'taroudant-discovery'); ?> →</a></p>
          </div>
          <div class="sidebar-card source-reminder">
            <strong><?php esc_html_e('Une information à corriger ?', 'taroudant-discovery'); ?></strong>
            <p><?php esc_html_e('Chaque fiche indique ses sources. Signalez-nous une erreur ou proposez un lieu documenté.', 'taroudant-discovery'); ?></p>
            <p><a href="<?php echo esc_url(td_suggest_url()); ?>"><?php esc_html_e('Proposer un lieu ou une correction', 'taroudant-discovery'); ?> →</a> · <a href="<?php echo esc_url(td_contact_url()); ?>"><?php esc_html_e('Contact', 'taroudant-discovery'); ?></a></p>
          </div>
        </aside>
      </div>
    </div>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>

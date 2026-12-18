<?php get_header(); ?>
<main id="main-content">
  <header class="page-hero">
    <div class="wrap archive-intro">
      <div class="eyebrow"><?php esc_html_e('Erreur 404', 'taroudant-discovery'); ?></div>
      <h1 class="page-title"><?php esc_html_e('Cette page est introuvable', 'taroudant-discovery'); ?></h1>
      <p><?php esc_html_e('Le lien est peut-être obsolète ou l’adresse comporte une erreur. Recherchez un lieu ou reprenez l’exploration depuis l’accueil.', 'taroudant-discovery'); ?></p>
      <?php get_search_form(); ?>
    </div>
  </header>
  <section class="section">
    <div class="wrap">
      <div class="hero-actions">
        <a class="button" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Retour à l’accueil', 'taroudant-discovery'); ?></a>
        <a class="button button-light" href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Voir les destinations', 'taroudant-discovery'); ?></a>
        <a class="button button-light" href="<?php echo esc_url(td_map_url()); ?>"><?php esc_html_e('Ouvrir la carte', 'taroudant-discovery'); ?></a>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>

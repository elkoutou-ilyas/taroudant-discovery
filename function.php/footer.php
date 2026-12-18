<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
          <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M3 19.5h18M5 19.5l5.6-9.2 3.4 5.3 2.2-3.2 2.8 7.1"/><circle cx="17.6" cy="6.3" r="2.1"/></svg>
          </span>
          <span class="brand-text">
            <span class="brand-name">Taroudant <em>Discovery</em></span>
            <span class="brand-sub"><?php esc_html_e('Guide de la province · Souss-Massa', 'taroudant-discovery'); ?></span>
          </span>
        </a>
        <p><?php esc_html_e('Un guide éditorial pour découvrir les lieux, le patrimoine et les paysages de la province de Taroudant, avec des sources vérifiables, une carte interactive et une photothèque créditée.', 'taroudant-discovery'); ?></p>
        <p class="footer-source"><a href="https://www.hcp.ma/region-agadir/Caracteristiques-de-la-population-RGPH-2024-Province-Taroudannt_a202.html" target="_blank" rel="noopener"><?php esc_html_e('Registre des communes · HCP 2024', 'taroudant-discovery'); ?> ↗</a></p>
      </div>
      <div>
        <h3><?php esc_html_e('Explorer', 'taroudant-discovery'); ?></h3>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url(get_post_type_archive_link('destination')); ?>"><?php esc_html_e('Destinations', 'taroudant-discovery'); ?></a></li>
          <li><a href="<?php echo esc_url(td_map_url()); ?>"><?php esc_html_e('Carte touristique', 'taroudant-discovery'); ?></a></li>
          <li><a href="<?php echo esc_url(td_communes_url()); ?>"><?php esc_html_e('Communes et villages', 'taroudant-discovery'); ?></a></li>
          <li><a href="<?php echo esc_url(td_photo_archive_url()); ?>"><?php esc_html_e('Photothèque', 'taroudant-discovery'); ?></a></li>
        </ul>
      </div>
      <div>
        <h3><?php esc_html_e('Le guide', 'taroudant-discovery'); ?></h3>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url(td_about_url()); ?>"><?php esc_html_e('À propos', 'taroudant-discovery'); ?></a></li>
          <li><a href="<?php echo esc_url(td_suggest_url()); ?>"><?php esc_html_e('Proposer un lieu', 'taroudant-discovery'); ?></a></li>
          <li><a href="<?php echo esc_url(td_contact_url()); ?>"><?php esc_html_e('Contact', 'taroudant-discovery'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Accueil', 'taroudant-discovery'); ?></a></li>
        </ul>
      </div>
      <div>
        <h3><?php esc_html_e('Sources & références', 'taroudant-discovery'); ?></h3>
        <ul class="footer-links">
          <li><a class="ext" href="https://www.hcp.ma/region-agadir/Caracteristiques-de-la-population-RGPH-2024-Province-Taroudannt_a202.html" target="_blank" rel="noopener"><?php esc_html_e('HCP · RGPH 2024', 'taroudant-discovery'); ?></a></li>
          <li><a class="ext" href="https://www.visitmorocco.com/fr/voyage/taroudant" target="_blank" rel="noopener"><?php esc_html_e('Visit Morocco', 'taroudant-discovery'); ?></a></li>
          <li><a class="ext" href="https://commons.wikimedia.org/" target="_blank" rel="noopener"><?php esc_html_e('Wikimedia Commons', 'taroudant-discovery'); ?></a></li>
          <li><a class="ext" href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener"><?php esc_html_e('OpenStreetMap', 'taroudant-discovery'); ?></a></li>
        </ul>
      </div>
    </div>
    <?php if (is_active_sidebar('footer-1')) : ?><div class="footer-widgets"><?php dynamic_sidebar('footer-1'); ?></div><?php endif; ?>
    <div class="footer-bottom">
      <span>© <?php echo esc_html(date_i18n('Y')); ?> Taroudant Discovery · <?php esc_html_e('Guide indépendant de la province de Taroudant', 'taroudant-discovery'); ?></span>
      <span><?php esc_html_e('Fonds de carte © OpenStreetMap contributors (Plan) · Imagerie © Esri, Maxar, Earthstar Geographics (Satellite) · Relief © OpenTopoMap (CC-BY-SA). Limite administrative indicative.', 'taroudant-discovery'); ?></span>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

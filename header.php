<?php if (!defined('ABSPATH')) { exit; } ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(is_rtl() ? 'rtl' : ''); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e('Aller au contenu', 'taroudant-discovery'); ?></a>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24"><path d="M3 19.5h18M5 19.5l5.6-9.2 3.4 5.3 2.2-3.2 2.8 7.1"/><circle cx="17.6" cy="6.3" r="2.1"/></svg>
      </span>
      <span class="brand-text">
        <span class="brand-name">Taroudant <em>Discovery</em></span>
        <span class="brand-sub"><?php esc_html_e('Guide de la province · Souss-Massa', 'taroudant-discovery'); ?></span>
      </span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
      <span class="menu-toggle-bars" aria-hidden="true"><span></span><span></span><span></span></span>
      <span class="screen-reader-text"><?php esc_html_e('Menu', 'taroudant-discovery'); ?></span>
    </button>
    <nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e('Navigation principale', 'taroudant-discovery'); ?>">
      <?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-list', 'fallback_cb' => 'td_menu_fallback')); ?>
    </nav>
  </div>
</header>

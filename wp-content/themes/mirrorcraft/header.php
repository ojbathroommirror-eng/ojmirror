<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#site-main"><?php esc_html_e('Skip to content', 'mirrorcraft'); ?></a>
<header class="site-header">
  <div class="shell">
    <div class="header-inner">
      <div class="site-brand">
        <?php mirrorcraft_render_brand_logo(); ?>
      </div>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-navigation" data-nav-toggle>
        <span class="nav-toggle-box" aria-hidden="true">
          <span class="nav-toggle-line"></span>
          <span class="nav-toggle-line"></span>
          <span class="nav-toggle-line"></span>
        </span>
        <span class="nav-toggle-text"><?php esc_html_e('Menu', 'mirrorcraft'); ?></span>
      </button>
      <div class="header-actions">
        <nav id="site-navigation" class="site-nav" aria-label="<?php esc_attr_e('Primary Menu', 'mirrorcraft'); ?>" data-nav>
          <?php
          wp_nav_menu(
            array(
              'theme_location' => 'primary',
              'container'      => false,
              'fallback_cb'    => 'mirrorcraft_fallback_menu',
              'menu_class'     => 'nav-list',
            )
          );
          ?>
        </nav>
        <a class="button button-outline header-cta" href="<?php echo esc_url(mirrorcraft_link_by_slug('contact', '/contact')); ?>">
          <?php esc_html_e('Request a Quote', 'mirrorcraft'); ?>
        </a>
      </div>
    </div>
  </div>
</header>

<?php get_header(); ?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero page-hero-basic">
    <div class="shell page-hero-shell page-hero-shell-compact">
      <div class="page-hero-copy">
        <p class="eyebrow"><?php esc_html_e('404', 'mirrorcraft'); ?></p>
        <h1><?php esc_html_e('The page you are looking for is not available.', 'mirrorcraft'); ?></h1>
        <p class="section-copy"><?php esc_html_e('Try going back to the homepage, opening the products page, or sending us an inquiry if you were looking for a specific mirror category.', 'mirrorcraft'); ?></p>
        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back to Home', 'mirrorcraft'); ?></a>
          <a class="button button-outline" href="<?php echo esc_url(mirrorcraft_link_by_slug('products', '/products')); ?>"><?php esc_html_e('Browse Products', 'mirrorcraft'); ?></a>
        </div>
      </div>
      <aside class="page-hero-panel page-hero-panel-compact">
        <span class="card-kicker"><?php esc_html_e('Quick Links', 'mirrorcraft'); ?></span>
        <ul class="feature-list page-feature-list">
          <li><a href="<?php echo esc_url(mirrorcraft_link_by_slug('about', '/about')); ?>"><?php esc_html_e('About OJMIRROR', 'mirrorcraft'); ?></a></li>
          <li><a href="<?php echo esc_url(mirrorcraft_link_by_slug('products', '/products')); ?>"><?php esc_html_e('Product Categories', 'mirrorcraft'); ?></a></li>
          <li><a href="<?php echo esc_url(mirrorcraft_link_by_slug('contact', '/contact')); ?>"><?php esc_html_e('Request a Quote', 'mirrorcraft'); ?></a></li>
        </ul>
      </aside>
    </div>
  </section>
</main>
<?php get_footer(); ?>

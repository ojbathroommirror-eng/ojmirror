<?php
/*
Template Name: About Section Page
*/
get_header();

$section = mirrorcraft_get_about_section_page_data();
$contact_link = mirrorcraft_link_by_slug('contact', '/contact');
$products_link = mirrorcraft_link_by_slug('products', '/products');
$applications_link = mirrorcraft_link_by_slug('applications', '/applications');
$blog_link = mirrorcraft_link_by_slug('blog', '/blog');

if (empty($section)) {
  ?>
  <main id="site-main" class="site-main page-shell" tabindex="-1">
    <section class="page-hero page-hero-basic">
      <div class="shell page-hero-shell page-hero-shell-compact">
        <div class="page-hero-copy">
          <p class="eyebrow"><?php esc_html_e('About', 'mirrorcraft'); ?></p>
          <h1><?php the_title(); ?></h1>
          <p class="section-copy"><?php esc_html_e('This page is being prepared with B2B-focused company information and sourcing support content.', 'mirrorcraft'); ?></p>
        </div>
      </div>
    </section>
  </main>
  <?php
  get_footer();
  return;
}

$hero_chips = $section['hero_chips'] ?? array();
$hero_stats = $section['hero_stats'] ?? array();
$focus_items = $section['focus_items'] ?? array();
$aside_items = $section['aside_items'] ?? array();
$cards = $section['cards'] ?? array();
$steps = $section['steps'] ?? array();
?>
<main id="site-main" class="site-main page-shell about-section-page" tabindex="-1">
  <section class="page-hero">
    <div class="shell page-hero-shell">
      <div class="page-hero-copy">
        <p class="eyebrow"><?php echo esc_html($section['eyebrow'] ?? __('About', 'mirrorcraft')); ?></p>
        <h1><?php echo esc_html($section['hero_title'] ?? get_the_title()); ?></h1>
        <p class="section-copy"><?php echo esc_html($section['hero_text'] ?? ''); ?></p>

        <?php if (!empty($hero_chips)) : ?>
          <div class="page-chip-row">
            <?php foreach ($hero_chips as $chip) : ?>
              <span class="page-chip"><?php echo esc_html($chip); ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($hero_stats)) : ?>
          <div class="page-stat-grid about-hero-stat-grid">
            <?php foreach ($hero_stats as $stat) : ?>
              <article class="stat-card">
                <strong class="stat-value"><?php echo esc_html($stat['value'] ?? ''); ?></strong>
                <span class="stat-label"><?php echo esc_html($stat['label'] ?? ''); ?></span>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>"><?php echo esc_html($section['cta_button'] ?? __('Request a Quote', 'mirrorcraft')); ?></a>
          <a class="button button-outline" href="<?php echo esc_url($products_link); ?>"><?php esc_html_e('Explore Products', 'mirrorcraft'); ?></a>
        </div>
      </div>

      <aside class="page-hero-panel page-hero-panel-dark">
        <span class="card-kicker"><?php echo esc_html($section['aside_kicker'] ?? __('B2B Support', 'mirrorcraft')); ?></span>
        <h2><?php echo esc_html($section['aside_title'] ?? __('Built to make sourcing clearer for wholesale and project buyers', 'mirrorcraft')); ?></h2>
        <?php if (!empty($aside_items)) : ?>
          <ul class="feature-list page-feature-list">
            <?php foreach ($aside_items as $item) : ?>
              <li><?php echo esc_html($item); ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </aside>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell split-grid page-content-split">
      <article class="info-card about-summary-card">
        <p class="eyebrow"><?php esc_html_e('What Buyers Need', 'mirrorcraft'); ?></p>
        <h2><?php echo esc_html($section['focus_title'] ?? __('What matters most for B2B buyers', 'mirrorcraft')); ?></h2>
        <p><?php echo esc_html($section['focus_text'] ?? ''); ?></p>

        <?php if (!empty($focus_items)) : ?>
          <ul class="feature-list spec-list">
            <?php foreach ($focus_items as $item) : ?>
              <li><?php echo esc_html($item); ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </article>

      <aside class="page-aside-panel">
        <span class="card-kicker"><?php esc_html_e('Tailored for B2B', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('We organize recommendations around application fit, not generic brochure language', 'mirrorcraft'); ?></h3>
        <ul class="feature-list page-feature-list">
          <li><?php esc_html_e('Practical product matching based on the customer type and market route', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('Support on function mix, structure direction, and project-friendly packaging', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('A cleaner sourcing process from inquiry to quotation and production follow-up', 'mirrorcraft'); ?></li>
        </ul>
      </aside>
    </div>
  </section>

  <?php if (!empty($cards)) : ?>
    <section class="section section-tight">
      <div class="shell">
        <div class="section-header">
          <div>
            <p class="eyebrow"><?php esc_html_e('Key Areas', 'mirrorcraft'); ?></p>
            <h2><?php echo esc_html($section['cards_title'] ?? __('Key areas buyers should evaluate', 'mirrorcraft')); ?></h2>
            <p class="section-copy"><?php echo esc_html($section['cards_text'] ?? ''); ?></p>
          </div>
        </div>
        <div class="card-grid two-up about-trust-grid">
          <?php foreach ($cards as $card) : ?>
            <article class="info-card about-trust-card">
              <h3><?php echo esc_html($card['title'] ?? ''); ?></h3>
              <p><?php echo esc_html($card['text'] ?? ''); ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($steps)) : ?>
    <section class="section section-tight section-alt">
      <div class="shell">
        <div class="section-header">
          <div>
            <p class="eyebrow"><?php esc_html_e('Workflow', 'mirrorcraft'); ?></p>
            <h2><?php echo esc_html($section['steps_title'] ?? __('How the process works', 'mirrorcraft')); ?></h2>
            <p class="section-copy"><?php echo esc_html($section['steps_text'] ?? ''); ?></p>
          </div>
        </div>
        <div class="card-grid two-up about-trust-grid">
          <?php foreach ($steps as $step) : ?>
            <article class="info-card about-process-card">
              <h3><?php echo esc_html($step['title'] ?? ''); ?></h3>
              <p><?php echo esc_html($step['text'] ?? ''); ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="section section-tight">
    <div class="shell split-grid page-content-split">
      <article class="page-hero-panel page-hero-panel-dark about-cta-panel">
        <span class="card-kicker"><?php esc_html_e('Next Step', 'mirrorcraft'); ?></span>
        <h2><?php echo esc_html($section['cta_title'] ?? __('Let’s work on the right mirror route for your market', 'mirrorcraft')); ?></h2>
        <p><?php echo esc_html($section['cta_text'] ?? ''); ?></p>
        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>"><?php echo esc_html($section['cta_button'] ?? __('Request a Quote', 'mirrorcraft')); ?></a>
          <a class="button button-outline" href="<?php echo esc_url($applications_link); ?>"><?php esc_html_e('View Applications', 'mirrorcraft'); ?></a>
        </div>
      </article>

      <aside class="page-aside-panel">
        <span class="card-kicker"><?php esc_html_e('Also Useful', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('Useful paths for buyers comparing options and preparing inquiries', 'mirrorcraft'); ?></h3>
        <ul class="feature-list page-feature-list">
          <li><a href="<?php echo esc_url($products_link); ?>"><?php esc_html_e('Review product categories and compare mirror routes', 'mirrorcraft'); ?></a></li>
          <li><a href="<?php echo esc_url($applications_link); ?>"><?php esc_html_e('See how our mirrors fit different project and market scenarios', 'mirrorcraft'); ?></a></li>
          <li><a href="<?php echo esc_url($blog_link); ?>"><?php esc_html_e('Read B2B articles that help buyers ask better sourcing questions', 'mirrorcraft'); ?></a></li>
        </ul>
      </aside>
    </div>
  </section>
</main>
<?php get_footer(); ?>

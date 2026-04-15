<?php
/*
Template Name: Application Section Page
*/
get_header();

$section = mirrorcraft_get_application_section_page_data();
$contact_link = mirrorcraft_link_by_slug('contact', '/contact');
$products_link = mirrorcraft_link_by_slug('products', '/products');
$applications_link = mirrorcraft_link_by_slug('applications', '/applications');

if (empty($section)) {
  ?>
  <main id="site-main" class="site-main page-shell" tabindex="-1">
    <section class="page-hero page-hero-basic">
      <div class="shell page-hero-shell page-hero-shell-compact">
        <div class="page-hero-copy">
          <p class="eyebrow"><?php esc_html_e('Applications', 'mirrorcraft'); ?></p>
          <h1><?php the_title(); ?></h1>
          <p class="section-copy"><?php esc_html_e('This application page is being prepared with scenario-specific mirror recommendations and B2B sourcing support content.', 'mirrorcraft'); ?></p>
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
$products = $section['products'] ?? array();
$steps = $section['steps'] ?? array();
$image = $section['image'] ?? '';
$scenario_intro_title = $section['scenario_intro_title'] ?? '';
$scenario_intro_text = $section['scenario_intro_text'] ?? '';
$scenario_areas_title = $section['scenario_areas_title'] ?? '';
$scenario_areas = $section['scenario_areas'] ?? array();
$recommended_products_title = $section['recommended_products_title'] ?? '';
$recommended_products_text = $section['recommended_products_text'] ?? '';
$recommended_products = $section['recommended_products'] ?? array();
?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero">
    <div class="shell page-hero-shell">
      <div class="page-hero-copy">
        <p class="eyebrow"><?php echo esc_html($section['eyebrow'] ?? __('Applications', 'mirrorcraft')); ?></p>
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
          <a class="button button-outline" href="<?php echo esc_url($applications_link); ?>"><?php esc_html_e('Back to Applications', 'mirrorcraft'); ?></a>
        </div>
      </div>

      <aside class="page-hero-panel page-hero-panel-dark">
        <span class="card-kicker"><?php echo esc_html($section['aside_kicker'] ?? __('Application Fit', 'mirrorcraft')); ?></span>
        <h2><?php echo esc_html($section['aside_title'] ?? __('Built around different project needs and market routes', 'mirrorcraft')); ?></h2>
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
        <?php if ($image) : ?>
          <div class="article-hero-media single-article-media">
            <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($section['title'] ?? get_the_title()); ?>" loading="lazy" decoding="async">
          </div>
        <?php endif; ?>

        <p class="eyebrow"><?php esc_html_e('What This Application Needs', 'mirrorcraft'); ?></p>
        <h2><?php echo esc_html($section['focus_title'] ?? __('Key buying priorities for this application', 'mirrorcraft')); ?></h2>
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
        <span class="card-kicker"><?php esc_html_e('Suitable Product Types', 'mirrorcraft'); ?></span>
        <h3><?php echo esc_html($section['products_title'] ?? __('Recommended mirror directions for this market', 'mirrorcraft')); ?></h3>
        <p><?php esc_html_e('These are the product routes we usually discuss first when buyers are comparing options for this kind of project or market environment.', 'mirrorcraft'); ?></p>

        <?php if (!empty($products)) : ?>
          <div class="page-chip-row">
            <?php foreach ($products as $product) : ?>
              <span class="page-chip"><?php echo esc_html($product); ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="button-row">
          <a class="button button-outline" href="<?php echo esc_url($products_link); ?>"><?php esc_html_e('View Product Categories', 'mirrorcraft'); ?></a>
        </div>
      </aside>
    </div>
  </section>

  <?php if (!empty($scenario_intro_title) || !empty($scenario_areas)) : ?>
    <section class="section section-tight">
      <div class="shell">
        <div class="section-header">
          <div>
            <p class="eyebrow"><?php esc_html_e('Application Overview', 'mirrorcraft'); ?></p>
            <h2><?php echo esc_html($scenario_intro_title ?: __('Mirrors for this application', 'mirrorcraft')); ?></h2>
            <?php if (!empty($scenario_intro_text)) : ?>
              <p class="section-copy"><?php echo esc_html($scenario_intro_text); ?></p>
            <?php endif; ?>
          </div>
        </div>

        <?php if (!empty($scenario_areas)) : ?>
          <div class="section-header hospitality-section-heading">
            <div>
              <p class="eyebrow"><?php esc_html_e('Usage Areas', 'mirrorcraft'); ?></p>
              <h3><?php echo esc_html($scenario_areas_title ?: __('Areas that require mirrors', 'mirrorcraft')); ?></h3>
            </div>
          </div>

          <div class="card-grid three-up hospitality-area-grid">
            <?php foreach ($scenario_areas as $area) : ?>
              <article class="info-card hospitality-area-card">
                <?php if (!empty($area['image'])) : ?>
                  <div class="hospitality-area-media">
                    <img src="<?php echo esc_url($area['image']); ?>" alt="<?php echo esc_attr($area['title'] ?? ''); ?>" loading="lazy" decoding="async">
                  </div>
                <?php endif; ?>
                <div class="hospitality-area-copy">
                  <h3><?php echo esc_html($area['title'] ?? ''); ?></h3>
                  <?php if (!empty($area['text'])) : ?>
                    <p><?php echo esc_html($area['text']); ?></p>
                  <?php endif; ?>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($cards)) : ?>
    <section class="section section-tight">
      <div class="shell">
        <div class="section-header">
          <div>
            <p class="eyebrow"><?php esc_html_e('Solution Fit', 'mirrorcraft'); ?></p>
            <h2><?php echo esc_html($section['cards_title'] ?? __('How we support this application', 'mirrorcraft')); ?></h2>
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

  <?php if (!empty($recommended_products)) : ?>
    <section class="section section-tight section-alt">
      <div class="shell">
        <div class="section-header">
          <div>
            <p class="eyebrow"><?php esc_html_e('Recommended Products', 'mirrorcraft'); ?></p>
            <h2><?php echo esc_html($recommended_products_title ?: __('Recommended products for this application', 'mirrorcraft')); ?></h2>
            <p class="section-copy"><?php echo esc_html($recommended_products_text ?: __('These product directions are usually the most practical starting point when buyers compare mirror routes for this application.', 'mirrorcraft')); ?></p>
          </div>
        </div>

        <div class="card-grid two-up hospitality-product-grid">
          <?php foreach ($recommended_products as $product_card) : ?>
            <article class="info-card hospitality-product-card">
              <?php if (!empty($product_card['image'])) : ?>
                <a class="hospitality-product-media" href="<?php echo esc_url($product_card['link'] ?? $products_link); ?>">
                  <img src="<?php echo esc_url($product_card['image']); ?>" alt="<?php echo esc_attr($product_card['title'] ?? ''); ?>" loading="lazy" decoding="async">
                </a>
              <?php endif; ?>
              <div class="hospitality-product-copy">
                <h3><?php echo esc_html($product_card['title'] ?? ''); ?></h3>
                <?php if (!empty($product_card['text'])) : ?>
                  <p><?php echo esc_html($product_card['text']); ?></p>
                <?php endif; ?>
                <div class="button-row">
                  <a class="button button-outline" href="<?php echo esc_url($product_card['link'] ?? $products_link); ?>"><?php esc_html_e('Learn More', 'mirrorcraft'); ?></a>
                  <a class="text-link" href="<?php echo esc_url($contact_link); ?>"><?php esc_html_e('Quick Quote', 'mirrorcraft'); ?></a>
                </div>
              </div>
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
            <h2><?php echo esc_html($section['steps_title'] ?? __('A clearer sourcing flow for this application', 'mirrorcraft')); ?></h2>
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
        <h2><?php echo esc_html($section['cta_title'] ?? __('Let’s discuss the right mirror route for your application', 'mirrorcraft')); ?></h2>
        <p><?php echo esc_html($section['cta_text'] ?? ''); ?></p>
        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>"><?php echo esc_html($section['cta_button'] ?? __('Request a Quote', 'mirrorcraft')); ?></a>
          <a class="button button-outline" href="<?php echo esc_url($applications_link); ?>"><?php esc_html_e('View All Applications', 'mirrorcraft'); ?></a>
        </div>
      </article>

      <aside class="page-aside-panel">
        <span class="card-kicker"><?php esc_html_e('Also Useful', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('Useful next steps for buyers comparing product fit and project requirements', 'mirrorcraft'); ?></h3>
        <ul class="feature-list page-feature-list">
          <li><a href="<?php echo esc_url($products_link); ?>"><?php esc_html_e('Review product categories before finalizing the application route', 'mirrorcraft'); ?></a></li>
          <li><a href="<?php echo esc_url($applications_link); ?>"><?php esc_html_e('Compare different application pages for project and market fit', 'mirrorcraft'); ?></a></li>
          <li><a href="<?php echo esc_url($contact_link); ?>"><?php esc_html_e('Send your quantity, feature, and target market requirements for a quotation', 'mirrorcraft'); ?></a></li>
        </ul>
      </aside>
    </div>
  </section>
</main>
<?php get_footer(); ?>

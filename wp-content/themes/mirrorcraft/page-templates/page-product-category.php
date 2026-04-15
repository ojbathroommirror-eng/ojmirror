<?php
/*
Template Name: Product Category Page
*/
get_header();

$category_defaults = mirrorcraft_get_product_category_page_data();
$intro = mirrorcraft_default_text('category_intro', $category_defaults['intro'] ?? 'A modern mirror product line developed for premium residential, hospitality, and commercial applications.');
$overview_title = mirrorcraft_default_text('overview_title', $category_defaults['overview_title'] ?? 'Product Overview');
$overview_text = mirrorcraft_default_text('overview_text', $category_defaults['overview_text'] ?? 'This category combines strong visual appeal, practical functionality, and flexible customization support for distributors and project buyers.');
$features_title = mirrorcraft_default_text('key_features_title', 'Key Features');
$features = mirrorcraft_get_rows(
  'key_features_items',
  $category_defaults['features'] ?? array(
    array('item_text' => 'High-quality mirror surface'),
    array('item_text' => 'Reliable production quality'),
    array('item_text' => 'Modern design language'),
  )
);
$options_title = mirrorcraft_default_text('custom_options_title', 'Custom Options');
$options = mirrorcraft_get_rows(
  'custom_options_items',
  $category_defaults['options'] ?? array(
    array('item_text' => 'Size and shape customization'),
    array('item_text' => 'Lighting and functional options'),
    array('item_text' => 'Packaging and branding support'),
  )
);
$closing = mirrorcraft_default_text('closing_text', $category_defaults['closing'] ?? 'Contact us for product specifications, customization support, and quotations.');
$buyer_tags = $category_defaults['buyer_tags'] ?? array(
  __('OEM / ODM available', 'mirrorcraft'),
  __('Project-ready specifications', 'mirrorcraft'),
  __('Private label packaging support', 'mirrorcraft'),
  __('Sample and quotation consultation', 'mirrorcraft'),
);
$use_cases = $category_defaults['use_cases'] ?? array(
  __('Bathroom brands that want a cleaner category presentation', 'mirrorcraft'),
  __('Hospitality buyers looking for a product line with practical features', 'mirrorcraft'),
  __('Importers and distributors needing customization flexibility', 'mirrorcraft'),
);
?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero">
    <div class="shell page-hero-shell">
      <div class="page-hero-copy">
        <p class="eyebrow"><?php esc_html_e('Product Category', 'mirrorcraft'); ?></p>
        <h1><?php the_title(); ?></h1>
        <p class="section-copy"><?php echo esc_html($intro); ?></p>
        <div class="page-chip-row">
          <?php foreach ($buyer_tags as $tag) : ?>
            <span class="page-chip"><?php echo esc_html($tag); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <aside class="page-hero-panel">
        <span class="card-kicker"><?php esc_html_e('Quick Overview', 'mirrorcraft'); ?></span>
        <h2><?php echo esc_html($overview_title); ?></h2>
        <p><?php echo esc_html($overview_text); ?></p>
        <a class="button button-primary" href="<?php echo esc_url(mirrorcraft_link_by_slug('contact', '/contact')); ?>"><?php esc_html_e('Request Category Quote', 'mirrorcraft'); ?></a>
      </aside>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell card-grid two-up page-list-stack">
      <article class="info-card">
        <span class="card-kicker"><?php echo esc_html($features_title); ?></span>
        <h3><?php esc_html_e('Key features buyers usually review first', 'mirrorcraft'); ?></h3>
        <ul class="feature-list page-feature-list">
          <?php foreach ($features as $item) : ?>
            <li><?php echo esc_html($item['item_text'] ?? ''); ?></li>
          <?php endforeach; ?>
        </ul>
      </article>
      <article class="info-card">
        <span class="card-kicker"><?php echo esc_html($options_title); ?></span>
        <h3><?php esc_html_e('Customization points available for this line', 'mirrorcraft'); ?></h3>
        <ul class="feature-list page-feature-list">
          <?php foreach ($options as $item) : ?>
            <li><?php echo esc_html($item['item_text'] ?? ''); ?></li>
          <?php endforeach; ?>
        </ul>
      </article>
    </div>
  </section>

  <section class="section section-alt">
    <div class="shell split-grid align-center page-content-split">
      <article class="entry-card entry-card-rich">
        <div class="entry-content prose-flow">
          <p class="eyebrow"><?php esc_html_e('Use Case Fit', 'mirrorcraft'); ?></p>
          <h2><?php esc_html_e('Who this category usually works best for', 'mirrorcraft'); ?></h2>
          <ul>
            <?php foreach ($use_cases as $item) : ?>
              <li><?php echo esc_html($item); ?></li>
            <?php endforeach; ?>
          </ul>
          <p><?php echo esc_html($closing); ?></p>
          <?php the_content(); ?>
        </div>
      </article>
      <aside class="page-aside-panel">
        <span class="card-kicker"><?php esc_html_e('Need More Detail?', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('We can advise on size, function, and packaging direction', 'mirrorcraft'); ?></h3>
        <p><?php esc_html_e('Send us your target market and quantity range and we can help shape a more practical category quotation.', 'mirrorcraft'); ?></p>
        <a class="button button-primary" href="<?php echo esc_url(mirrorcraft_link_by_slug('contact', '/contact')); ?>"><?php esc_html_e('Ask About This Category', 'mirrorcraft'); ?></a>
      </aside>
    </div>
  </section>
</main>
<?php get_footer(); ?>

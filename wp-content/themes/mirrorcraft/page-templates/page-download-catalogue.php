<?php
/*
Template Name: Download Catalogue Page
*/
get_header();

$post_id = get_the_ID();

$contact_link = mirrorcraft_link_by_slug('contact', '/contact');
$products_link = mirrorcraft_link_by_slug('products', '/products');
$applications_link = mirrorcraft_link_by_slug('applications', '/applications');

$catalogue_file = mirrorcraft_get_file_field_data('download_catalogue_file', array(), $post_id);
$catalogue_preview = mirrorcraft_get_image_field_url(
  'download_catalogue_preview_image',
  mirrorcraft_get_product_category_image_url('custom-mirror'),
  $post_id
);

$catalogue_intro = mirrorcraft_default_text(
  'download_catalogue_intro',
  __('Download the latest OJMIRROR catalogue for LED bathroom mirrors, lighted medicine cabinets, and custom mirror programs. This page is built to help wholesalers, brand owners, and project buyers review the right product direction before they send an inquiry.', 'mirrorcraft'),
  $post_id
);

$catalogue_summary = mirrorcraft_default_text(
  'download_catalogue_summary',
  __('Use this catalogue to review core product lines, customization routes, feature directions, and the practical information buyers usually need when preparing a quotation request.', 'mirrorcraft'),
  $post_id
);

$catalogue_version = mirrorcraft_default_text(
  'download_catalogue_version',
  __('Latest mirror collection overview', 'mirrorcraft'),
  $post_id
);

$catalogue_highlights = mirrorcraft_get_rows(
  'download_catalogue_highlights',
  array(
    array('item_text' => __('LED bathroom mirror and medicine cabinet product lines', 'mirrorcraft')),
    array('item_text' => __('OEM / ODM and private label customization direction', 'mirrorcraft')),
    array('item_text' => __('Function, sizing, and packaging options for B2B buyers', 'mirrorcraft')),
    array('item_text' => __('A faster starting point for quotation and product matching', 'mirrorcraft')),
  ),
  $post_id
);

$catalogue_support_items = mirrorcraft_get_rows(
  'download_catalogue_support_items',
  array(
    array('item_text' => __('Useful for wholesalers, importers, retailers, and project buyers', 'mirrorcraft')),
    array('item_text' => __('Helps reduce back-and-forth before discussing size, feature, and quantity details', 'mirrorcraft')),
    array('item_text' => __('A practical way to compare product routes before requesting samples or pricing', 'mirrorcraft')),
    array('item_text' => __('If you need a more tailored PDF, our team can recommend the right catalogue direction', 'mirrorcraft')),
  ),
  $post_id
);

$download_url = !empty($catalogue_file['url']) ? $catalogue_file['url'] : '';
$download_name = '';
$download_size = '';
$download_type = __('PDF Catalogue', 'mirrorcraft');

if ($download_url !== '') {
  $download_name = !empty($catalogue_file['filename']) ? $catalogue_file['filename'] : (!empty($catalogue_file['title']) ? $catalogue_file['title'] : __('OJMIRROR Catalogue', 'mirrorcraft'));

  if (!empty($catalogue_file['subtype'])) {
    $download_type = strtoupper((string) $catalogue_file['subtype']);
  } elseif (!empty($catalogue_file['mime_type'])) {
    $mime_bits = explode('/', (string) $catalogue_file['mime_type']);
    $download_type = strtoupper(end($mime_bits));
  }

  if (!empty($catalogue_file['filesize']) && function_exists('size_format')) {
    $download_size = size_format((int) $catalogue_file['filesize'], 1);
  }
}

$catalogue_cards = array(
  array(
    'title' => __('What Buyers Usually Review First', 'mirrorcraft'),
    'text'  => __('Product categories, mirror style direction, cabinet structures, and whether the assortment fits the intended market or project route.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Why This Helps B2B Inquiries', 'mirrorcraft'),
    'text'  => __('A catalogue gives buyers a faster overview before discussing custom size, functions, packaging, OEM, or bulk order planning.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Best Fit Customer Types', 'mirrorcraft'),
    'text'  => __('Useful for wholesalers, importers, project buyers, retailers, and brand teams comparing LED mirror and cabinet directions.', 'mirrorcraft'),
  ),
);
?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero">
    <div class="shell page-hero-shell download-page-hero">
      <div class="page-hero-copy download-page-copy">
        <p class="eyebrow"><?php esc_html_e('Download Catalogue', 'mirrorcraft'); ?></p>
        <h1><?php esc_html_e('Download the latest OJMIRROR catalogue for B2B sourcing and project planning', 'mirrorcraft'); ?></h1>
        <p class="section-copy"><?php echo esc_html($catalogue_intro); ?></p>
        <div class="page-chip-row">
          <span class="page-chip"><?php esc_html_e('LED Mirrors', 'mirrorcraft'); ?></span>
          <span class="page-chip"><?php esc_html_e('Medicine Cabinets', 'mirrorcraft'); ?></span>
          <span class="page-chip"><?php esc_html_e('OEM / ODM', 'mirrorcraft'); ?></span>
          <span class="page-chip"><?php esc_html_e('Project Supply', 'mirrorcraft'); ?></span>
        </div>
        <div class="button-row">
          <?php if ($download_url) : ?>
            <a class="button button-primary" href="<?php echo esc_url($download_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Download Catalogue', 'mirrorcraft'); ?></a>
          <?php else : ?>
            <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>"><?php esc_html_e('Request Latest Catalogue', 'mirrorcraft'); ?></a>
          <?php endif; ?>
          <a class="button button-outline" href="<?php echo esc_url($contact_link); ?>#contact-form"><?php esc_html_e('Request a Quote', 'mirrorcraft'); ?></a>
        </div>
      </div>

      <aside class="page-hero-panel page-hero-panel-dark download-page-aside">
        <span class="card-kicker"><?php esc_html_e('Why This Page Helps', 'mirrorcraft'); ?></span>
        <h2><?php esc_html_e('A faster way for buyers to understand the mirror route that fits their market', 'mirrorcraft'); ?></h2>
        <ul class="feature-list page-feature-list">
          <?php foreach ($catalogue_support_items as $item) : ?>
            <li><?php echo esc_html($item['item_text'] ?? ''); ?></li>
          <?php endforeach; ?>
        </ul>
      </aside>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell catalog-stage download-catalog-stage">
      <div class="catalog-stage-board download-catalog-board">
        <div class="download-catalog-preview">
          <?php if ($catalogue_preview) : ?>
            <img src="<?php echo esc_url($catalogue_preview); ?>" alt="<?php esc_attr_e('OJMIRROR catalogue preview', 'mirrorcraft'); ?>" loading="lazy" decoding="async">
          <?php endif; ?>
        </div>

        <div class="download-catalog-copy">
          <p class="eyebrow"><?php esc_html_e('Catalogue Preview', 'mirrorcraft'); ?></p>
          <h2><?php esc_html_e('Review product direction, customization potential, and inquiry-ready details in one place', 'mirrorcraft'); ?></h2>
          <p class="section-copy"><?php echo esc_html($catalogue_summary); ?></p>

          <div class="download-catalog-meta">
            <span class="download-meta-badge"><?php echo esc_html($catalogue_version); ?></span>
            <?php if ($download_type) : ?>
              <span class="download-meta-item"><?php echo esc_html($download_type); ?></span>
            <?php endif; ?>
            <?php if ($download_size) : ?>
              <span class="download-meta-item"><?php echo esc_html($download_size); ?></span>
            <?php endif; ?>
          </div>

          <?php if ($download_name) : ?>
            <p class="download-catalog-file-name"><?php echo esc_html($download_name); ?></p>
          <?php endif; ?>

          <div class="button-row">
            <?php if ($download_url) : ?>
              <a class="button button-primary" href="<?php echo esc_url($download_url); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Download Catalogue', 'mirrorcraft'); ?></a>
            <?php else : ?>
              <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>#contact-form"><?php esc_html_e('Request Latest PDF', 'mirrorcraft'); ?></a>
            <?php endif; ?>
            <a class="button button-outline" href="<?php echo esc_url($products_link); ?>"><?php esc_html_e('Explore Products', 'mirrorcraft'); ?></a>
          </div>
        </div>
      </div>

      <aside class="catalog-spec-stack download-catalog-side">
        <article class="info-card catalog-spec-card download-catalog-list-card">
          <p class="eyebrow"><?php esc_html_e('Inside the Catalogue', 'mirrorcraft'); ?></p>
          <h3><?php esc_html_e('What buyers can review before sending an inquiry', 'mirrorcraft'); ?></h3>
          <ul class="feature-list spec-list">
            <?php foreach ($catalogue_highlights as $item) : ?>
              <li><?php echo esc_html($item['item_text'] ?? ''); ?></li>
            <?php endforeach; ?>
          </ul>
        </article>

        <article class="info-card catalog-spec-card">
          <p class="eyebrow"><?php esc_html_e('Need a Better Match?', 'mirrorcraft'); ?></p>
          <h3><?php esc_html_e('If the standard catalogue is not enough, we can guide you toward a more focused product route', 'mirrorcraft'); ?></h3>
          <p><?php esc_html_e('Tell us the product type, target market, and feature direction you are considering, and our team can recommend the right mirror collection, cabinet route, or custom program.', 'mirrorcraft'); ?></p>
          <a class="text-link" href="<?php echo esc_url($contact_link); ?>#contact-form"><?php esc_html_e('Request tailored recommendation', 'mirrorcraft'); ?></a>
        </article>
      </aside>
    </div>
  </section>

  <section class="section section-alt section-tight">
    <div class="shell">
      <div class="section-header">
        <div>
          <p class="eyebrow"><?php esc_html_e('Why Buyers Use It', 'mirrorcraft'); ?></p>
          <h2><?php esc_html_e('A download page should make sourcing easier, not just hand over a file', 'mirrorcraft'); ?></h2>
          <p class="section-copy"><?php esc_html_e('This catalogue page is built to help importers, wholesalers, and project buyers quickly decide whether our mirror and cabinet direction matches their channel, project, or private label plan.', 'mirrorcraft'); ?></p>
        </div>
      </div>

      <div class="card-grid three-up download-value-grid">
        <?php foreach ($catalogue_cards as $card) : ?>
          <article class="info-card capability-card download-value-card">
            <h3><?php echo esc_html($card['title']); ?></h3>
            <p><?php echo esc_html($card['text']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell split-grid page-content-split">
      <article class="page-hero-panel page-hero-panel-dark about-cta-panel">
        <span class="card-kicker"><?php esc_html_e('Next Step', 'mirrorcraft'); ?></span>
        <h2><?php esc_html_e('Need the right catalogue or a faster recommendation for your market?', 'mirrorcraft'); ?></h2>
        <p><?php esc_html_e('Our team supports wholesalers, brands, and project buyers with product suggestions, customization advice, and quotation support after they review the catalogue.', 'mirrorcraft'); ?></p>
        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>#contact-form"><?php esc_html_e('Request a Quote', 'mirrorcraft'); ?></a>
          <a class="button button-outline" href="<?php echo esc_url($applications_link); ?>"><?php esc_html_e('View Applications', 'mirrorcraft'); ?></a>
        </div>
      </article>

      <aside class="page-aside-panel">
        <span class="card-kicker"><?php esc_html_e('Useful to Include', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('A better follow-up inquiry usually includes these details', 'mirrorcraft'); ?></h3>
        <ul class="feature-list page-feature-list">
          <li><?php esc_html_e('Target market and preferred product category', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('Approximate size, quantity, and feature direction', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('Branding, packaging, certification, or project-related requirements', 'mirrorcraft'); ?></li>
        </ul>
      </aside>
    </div>
  </section>
</main>
<?php get_footer(); ?>

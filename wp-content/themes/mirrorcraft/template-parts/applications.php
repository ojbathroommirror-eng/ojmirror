<?php
$title = mirrorcraft_default_text('applications_title', 'Designed for Hospitality, Residential, and Commercial Use');
$text  = mirrorcraft_default_text('applications_text', 'Our products are suitable for a wide range of bathroom and vanity-related business scenarios.');
$apps = mirrorcraft_get_rows(
  'applications_items',
  array(
    array('item_text' => 'Hotels and Resorts'),
    array('item_text' => 'Apartment Projects'),
    array('item_text' => 'Bathroom Brands'),
    array('item_text' => 'Home Decor Retail'),
    array('item_text' => 'Beauty and Vanity Spaces'),
    array('item_text' => 'E-commerce Programs'),
    array('item_text' => 'Project Contractors'),
    array('item_text' => 'Private Label Importers'),
  )
);
$app_descriptions = array(
  __('Guest room and suite-ready mirror products with lighting, storage, and premium styling options.', 'mirrorcraft'),
  __('Mirror and cabinet lines that fit residential development budgets, styling, and installation needs.', 'mirrorcraft'),
  __('Collections tailored to distributors, importers, and branded bathroom product programs.', 'mirrorcraft'),
  __('Sellable designs with a clearer retail story for in-store merchandising and catalog presentation.', 'mirrorcraft'),
  __('Vanity-oriented mirrors where lighting quality and styling directly shape the buying decision.', 'mirrorcraft'),
  __('Products and packaging suitable for online channels, marketplace listings, and private label launches.', 'mirrorcraft'),
  __('Specification-friendly options for contractors sourcing bathroom mirrors at project scale.', 'mirrorcraft'),
  __('OEM and ODM cooperation for buyers building a mirror range under their own brand.', 'mirrorcraft'),
);
?>
<section id="applications" class="section">
  <div class="shell">
    <div class="section-header">
      <div>
        <p class="eyebrow"><?php esc_html_e('Applications', 'mirrorcraft'); ?></p>
        <h2><?php echo esc_html($title); ?></h2>
        <p class="section-copy"><?php echo esc_html($text); ?></p>
      </div>
      <a class="button button-outline" href="<?php echo esc_url(mirrorcraft_link_by_slug('applications', '/applications')); ?>">
        <?php esc_html_e('View Use Cases', 'mirrorcraft'); ?>
      </a>
    </div>
    <div class="card-grid four-up applications-grid">
      <?php foreach ($apps as $index => $app) : ?>
        <article class="info-card app-card application-tile">
          <span class="card-kicker"><?php echo esc_html(sprintf(__('Market %02d', 'mirrorcraft'), $index + 1)); ?></span>
          <h3><?php echo esc_html($app['item_text'] ?? ''); ?></h3>
          <p><?php echo esc_html($app_descriptions[$index] ?? __('Suitable for specification-driven buyers and product planning teams.', 'mirrorcraft')); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

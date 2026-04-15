<?php
$title = mirrorcraft_default_text('why_choose_us_title', 'Why Global Buyers Choose OJMIRROR');
$text  = mirrorcraft_default_text('why_choose_us_text', 'We combine modern product design, reliable manufacturing, and responsive OEM support to help customers launch and scale mirror product lines more efficiently.');
$items = mirrorcraft_get_rows(
  'why_choose_us_items',
  array(
    array('item_title' => 'Professional experience in LED mirror and cabinet manufacturing', 'item_text' => 'Focused development for modern bathroom mirrors, medicine cabinets, and vanity products.'),
    array('item_title' => 'OEM and ODM support for private label and project orders', 'item_text' => 'Flexible solutions for branding, packaging, size, function, and style requirements.'),
    array('item_title' => 'Stable quality control and export-oriented workflow', 'item_text' => 'Production planning built around consistency, inspection, and shipment readiness.'),
    array('item_title' => 'Flexible options for dimensions, lighting, and smart functions', 'item_text' => 'Support for anti-fog, dimming, color temperature, cabinet structure, and more.'),
    array('item_title' => 'Suitable for hotels, apartments, retail, and bathroom brands', 'item_text' => 'Product direction aligned with hospitality, residential, and commercial demand.'),
    array('item_title' => 'Fast response for inquiry, sampling, and quotation support', 'item_text' => 'A practical workflow that helps buyers move from idea to order more efficiently.'),
  )
);
?>
<section id="why-ojmirror" class="section">
  <div class="shell">
    <p class="eyebrow"><?php esc_html_e('Why Choose Us', 'mirrorcraft'); ?></p>
    <h2><?php echo esc_html($title); ?></h2>
    <p class="section-copy"><?php echo esc_html($text); ?></p>
    <div class="card-grid three-up">
      <?php foreach ($items as $item) : ?>
        <article class="info-card">
          <h3><?php echo esc_html($item['item_title'] ?? ''); ?></h3>
          <?php if (!empty($item['item_text'])) : ?>
            <p><?php echo esc_html($item['item_text']); ?></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

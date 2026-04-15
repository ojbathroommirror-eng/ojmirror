<?php
$title = mirrorcraft_default_text('manufacturing_strength_title', 'Manufacturing Capability That Supports Quality and Delivery');
$text  = mirrorcraft_default_text('manufacturing_strength_text', 'Our production approach is built around quality consistency, practical lead times, and dependable support for export orders.');
$strengths = mirrorcraft_get_rows(
  'manufacturing_strength_items',
  array(
    array('item_text' => 'Skilled production and assembly team'),
    array('item_text' => 'Strict inspection standards'),
    array('item_text' => 'Reliable order follow-up'),
    array('item_text' => 'Export-oriented packaging support'),
    array('item_text' => 'Stable lead time management'),
  )
);
$metrics = array(
  array('value' => __('Since 2009', 'mirrorcraft'), 'label' => __('Production experience', 'mirrorcraft')),
  array('value' => 'LED + Cabinet', 'label' => __('Category specialization', 'mirrorcraft')),
  array('value' => 'QC Driven', 'label' => __('Inspection mindset', 'mirrorcraft')),
  array('value' => 'Export Ready', 'label' => __('Global order support', 'mirrorcraft')),
);
?>
<section id="manufacturing-strength" class="section section-dark">
  <div class="shell">
    <p class="eyebrow"><?php esc_html_e('Manufacturing Strength', 'mirrorcraft'); ?></p>
    <h2><?php echo esc_html($title); ?></h2>
    <p class="section-copy"><?php echo esc_html($text); ?></p>
    <div class="stats-grid">
      <?php foreach ($metrics as $metric) : ?>
        <article class="stat-card stat-card-dark">
          <strong class="stat-value"><?php echo esc_html($metric['value']); ?></strong>
          <span class="stat-label"><?php echo esc_html($metric['label']); ?></span>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="card-grid five-up">
      <?php foreach ($strengths as $strength) : ?>
        <article class="info-card dark">
          <h3><?php echo esc_html($strength['item_text'] ?? ''); ?></h3>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

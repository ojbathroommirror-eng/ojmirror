<?php
$title = mirrorcraft_default_text('trust_signals_title', 'What Buyers Want to Confirm Before Ordering');
$text  = mirrorcraft_default_text('trust_signals_text', 'We support the standards, workflow clarity, and delivery expectations that matter to overseas buyers.');
$signals = mirrorcraft_get_rows(
  'trust_signal_items',
  array(
    array(
      'item_title' => __('OEM / ODM Support', 'mirrorcraft'),
      'item_text'  => __('Custom development for branding, packaging, dimensions, and function requirements.', 'mirrorcraft'),
    ),
    array(
      'item_title' => __('Sample Support', 'mirrorcraft'),
      'item_text'  => __('Efficient sample discussion and product confirmation before bulk production starts.', 'mirrorcraft'),
    ),
    array(
      'item_title' => __('Export Workflow', 'mirrorcraft'),
      'item_text'  => __('Clear communication for international orders, packaging details, and shipment planning.', 'mirrorcraft'),
    ),
    array(
      'item_title' => __('Quality Focus', 'mirrorcraft'),
      'item_text'  => __('Inspection-based production designed to improve consistency and delivery confidence.', 'mirrorcraft'),
    ),
  )
);
?>
<section id="trust-signals" class="section">
  <div class="shell">
    <div class="section-header">
      <div>
        <p class="eyebrow"><?php esc_html_e('Trust & Delivery', 'mirrorcraft'); ?></p>
        <h2><?php echo esc_html($title); ?></h2>
        <p class="section-copy"><?php echo esc_html($text); ?></p>
      </div>
      <a class="button button-outline" href="<?php echo esc_url(mirrorcraft_link_by_slug('contact', '/contact')); ?>">
        <?php esc_html_e('Confirm Your Specs', 'mirrorcraft'); ?>
      </a>
    </div>
    <div class="card-grid four-up">
      <?php foreach ($signals as $signal) : ?>
        <article class="info-card support-card">
          <span class="card-kicker"><?php esc_html_e('Buyer Signal', 'mirrorcraft'); ?></span>
          <h3><?php echo esc_html($signal['item_title'] ?? ''); ?></h3>
          <p><?php echo esc_html($signal['item_text'] ?? ''); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

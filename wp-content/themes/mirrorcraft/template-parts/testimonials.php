<?php
$title = mirrorcraft_default_text('testimonials_title', 'What Buyers Value Most');
$quotes = mirrorcraft_get_rows(
  'testimonials',
  array(
    array('quote_text' => 'Their team provided strong support from product development to shipment, especially on specification details.', 'client_name' => __('Project Buyer', 'mirrorcraft')),
    array('quote_text' => 'We needed a cleaner mirror range for our market, and they responded with practical customization options.', 'client_name' => __('Private Label Brand', 'mirrorcraft')),
    array('quote_text' => 'Reliable communication, sensible product suggestions, and a workflow that feels built for export orders.', 'client_name' => __('Import Distributor', 'mirrorcraft')),
    array('quote_text' => 'Sampling moved quickly, communication stayed clear, and the custom mirror details were easier to finalize than expected.', 'client_name' => __('Retail Brand Partner', 'mirrorcraft')),
  )
);
$fallback_quotes = array(
  array('quote_text' => 'Their team provided strong support from product development to shipment, especially on specification details.', 'client_name' => __('Project Buyer', 'mirrorcraft')),
  array('quote_text' => 'We needed a cleaner mirror range for our market, and they responded with practical customization options.', 'client_name' => __('Private Label Brand', 'mirrorcraft')),
  array('quote_text' => 'Reliable communication, sensible product suggestions, and a workflow that feels built for export orders.', 'client_name' => __('Import Distributor', 'mirrorcraft')),
  array('quote_text' => 'Sampling moved quickly, communication stayed clear, and the custom mirror details were easier to finalize than expected.', 'client_name' => __('Retail Brand Partner', 'mirrorcraft')),
);

if (count($quotes) < 4) {
  foreach ($fallback_quotes as $fallback_quote) {
    if (count($quotes) >= 4) {
      break;
    }

    $quotes[] = $fallback_quote;
  }
}
?>
<section class="section">
  <div class="shell">
    <div class="section-header">
      <div>
        <p class="eyebrow"><?php esc_html_e('Testimonials', 'mirrorcraft'); ?></p>
        <h2><?php echo esc_html($title); ?></h2>
        <p class="section-copy"><?php esc_html_e('The best feedback usually centers on response speed, practical customization, and product lines that are easy to take to market.', 'mirrorcraft'); ?></p>
      </div>
    </div>
    <div class="card-grid two-up testimonial-grid">
      <?php foreach ($quotes as $quote) : ?>
        <blockquote class="quote-card testimonial-card">
          <p><?php echo esc_html($quote['quote_text'] ?? ''); ?></p>
          <?php if (!empty($quote['client_name'])) : ?>
            <cite><?php echo esc_html($quote['client_name']); ?></cite>
          <?php endif; ?>
        </blockquote>
      <?php endforeach; ?>
    </div>
  </div>
</section>

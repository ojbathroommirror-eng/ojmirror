<?php
$title = mirrorcraft_default_text('customization_title', 'Customize LED Mirrors and Cabinets for Your Market');
$text  = mirrorcraft_default_text('customization_text', 'Use OJMIRROR as a product partner for shape development, smart function selection, finish control, and packaging built around your target channel.');
$appearance_items = mirrorcraft_get_rows('customization_items', array(
  array('item_text' => 'Custom size, shape, and mounting configuration'),
  array('item_text' => 'Frame, edge, and cabinet style adjustments'),
  array('item_text' => 'Mirror orientation and market-specific proportions'),
  array('item_text' => 'Logo, label, and carton presentation support'),
));
$function_items = array(
  array('item_text' => 'Touch switch, sensor, and dimming options'),
  array('item_text' => 'Anti-fog, Bluetooth, and color temperature control'),
  array('item_text' => 'Cabinet lighting, defogging, and practical upgrades'),
  array('item_text' => 'Specification matching for retail and project programs'),
);
$reference_image_url = mirrorcraft_get_customization_reference_image_url();
$controls_image_url = mirrorcraft_get_customization_controls_image_url();
$reference_image_style = $reference_image_url ? '--customization-collage-image:url(' . esc_url($reference_image_url) . ');' : '';
$controls_image_style = $controls_image_url ? '--customization-controls-image:url(' . esc_url($controls_image_url) . ');' : '';
?>
<section id="customization-services" class="section section-alt">
  <div class="shell customization-layout">
    <div class="section-header customization-showcase-header">
      <div>
        <p class="eyebrow"><?php esc_html_e('Custom Solutions', 'mirrorcraft'); ?></p>
        <h2><?php echo esc_html($title); ?></h2>
        <p class="section-copy"><?php echo esc_html($text); ?></p>
      </div>
    </div>
    <div class="customization-showcase-grid">
      <article class="info-card customization-panel customization-panel-appearance">
        <span class="card-kicker"><?php esc_html_e('Size, Shape or Style', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('Develop a collection that matches your brand direction', 'mirrorcraft'); ?></h3>
        <ul class="feature-list spec-list">
          <?php foreach ($appearance_items as $item) : ?>
            <li><?php echo esc_html($item['item_text'] ?? ''); ?></li>
          <?php endforeach; ?>
        </ul>
      </article>
      <div
        class="info-card customization-visual-card customization-visual-card-shapes"
        style="<?php echo esc_attr($reference_image_style); ?>"
        role="img"
        aria-label="<?php esc_attr_e('Mirror shape and style reference board', 'mirrorcraft'); ?>"
      ></div>
      <div
        class="info-card customization-visual-card customization-visual-card-controls"
        style="<?php echo esc_attr($controls_image_style); ?>"
        role="img"
        aria-label="<?php esc_attr_e('Mirror smart function and touch control demo', 'mirrorcraft'); ?>"
      ></div>
      <article class="info-card customization-panel customization-panel-dark customization-panel-functions">
        <span class="card-kicker"><?php esc_html_e('Multi-Functions', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('Choose the features that matter for your buyers', 'mirrorcraft'); ?></h3>
        <ul class="feature-list spec-list">
          <?php foreach ($function_items as $item) : ?>
            <li><?php echo esc_html($item['item_text'] ?? ''); ?></li>
          <?php endforeach; ?>
        </ul>
      </article>
    </div>
  </div>
</section>

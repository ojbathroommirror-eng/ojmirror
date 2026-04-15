<?php
$featured_categories = array(
  array(
    'title' => __('Bathroom Mirrors', 'mirrorcraft'),
    'text'  => __('Backlit, front-lit, and framed mirrors for retail, hospitality, and residential bathroom collections.', 'mirrorcraft'),
    'link'  => mirrorcraft_get_product_category_page_link('bathroom-mirrors'),
    'image_key' => 'bathroom-mirror',
  ),
  array(
    'title' => __('Medicine Cabinets', 'mirrorcraft'),
    'text'  => __('Lighting, storage, and clean wall-mounted configurations for modern bathroom programs.', 'mirrorcraft'),
    'link'  => mirrorcraft_get_product_category_page_link('medicine-cabinets'),
    'image_key' => 'medicine-cabinet',
  ),
  array(
    'title' => __('Decorative Mirrors', 'mirrorcraft'),
    'text'  => __('Decorative mirror programs for design-led bathrooms, hospitality interiors, and premium retail collections.', 'mirrorcraft'),
    'link'  => mirrorcraft_get_product_category_page_link('decorative-mirrors'),
    'image_key' => 'custom-mirror',
  ),
  array(
    'title' => __('Makeup Mirrors', 'mirrorcraft'),
    'text'  => __('Wall-mounted and vanity-oriented mirrors for hotels, salons, and beauty-focused spaces.', 'mirrorcraft'),
    'link'  => mirrorcraft_get_product_category_page_link('makeup-mirrors'),
    'image_key' => 'makeup-mirror',
  ),
  array(
    'title' => __('Full Length Mirrors', 'mirrorcraft'),
    'text'  => __('Large-format illuminated mirror options for hospitality rooms, dressing spaces, and vertical display programs.', 'mirrorcraft'),
    'link'  => mirrorcraft_get_product_category_page_link('full-length-mirrors'),
    'image_key' => 'makeup-mirror',
  ),
  array(
    'title' => __('Custom LED Mirrors', 'mirrorcraft'),
    'text'  => __('OEM and ODM mirror development for custom sizes, shapes, branded details, and market-specific feature combinations.', 'mirrorcraft'),
    'link'  => mirrorcraft_get_product_category_page_link('custom-led-mirrors'),
    'image_key' => 'custom-mirror',
  ),
);
?>
<section id="company-highlights" class="section section-tight">
  <div class="shell">
    <div class="section-header">
      <div>
        <p class="eyebrow"><?php esc_html_e('Featured Product Categories', 'mirrorcraft'); ?></p>
        <h2><?php esc_html_e('Explore the mirror collections buyers ask about first', 'mirrorcraft'); ?></h2>
        <p class="section-copy"><?php esc_html_e('Build your product inquiry from the right starting category, then move into sizes, finishes, functions, and packaging requirements.', 'mirrorcraft'); ?></p>
      </div>
      <a class="button button-outline" href="<?php echo esc_url(mirrorcraft_link_by_slug('products', '/products')); ?>">
        <?php esc_html_e('Explore Products', 'mirrorcraft'); ?>
      </a>
    </div>
    <div class="card-grid three-up category-showcase-grid">
      <?php foreach ($featured_categories as $category) : ?>
        <?php $image_url = mirrorcraft_get_product_category_image_url($category['image_key'] ?? ''); ?>
        <article class="info-card category-showcase-card">
          <?php if ($image_url) : ?>
            <div class="category-visual category-visual-image">
              <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($category['title']); ?>" width="1200" height="1200" loading="lazy" decoding="async">
            </div>
          <?php endif; ?>
          <h3><?php echo esc_html($category['title']); ?></h3>
          <p><?php echo esc_html($category['text']); ?></p>
          <a class="text-link" href="<?php echo esc_url($category['link']); ?>"><?php esc_html_e('Learn More', 'mirrorcraft'); ?></a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
/*
Template Name: Products Page
*/
get_header();

$hero_title = mirrorcraft_default_text(
  'products_hero_title',
  'LED Mirrors'
);
$hero_lead = mirrorcraft_default_text(
  'products_hero_lead',
  'Illuminate your brand with premier LED mirror manufacturing'
);
$hero_text = mirrorcraft_default_text(
  'products_intro',
  'Partner with a trusted Chinese manufacturer that delivers innovative, high-quality LED mirrors tailored to global markets. Leverage our expertise in efficient production and unmatched reliability to elevate your product offering.'
);

$review_link = '#featured-categories';
$custom_link = mirrorcraft_get_product_category_page_link('custom-led-mirrors');

$product_lines = array(
  array(
    'title' => __('Bathroom Mirrors', 'mirrorcraft'),
    'text'  => __('Backlit, front-lit, and framed LED mirror programs for residential bathrooms, hospitality use, and retail-friendly collections.', 'mirrorcraft'),
    'image_key' => 'bathroom-mirror',
    'link'  => mirrorcraft_get_product_category_page_link('bathroom-mirrors'),
  ),
  array(
    'title' => __('Medicine Cabinets', 'mirrorcraft'),
    'text'  => __('Storage-led mirror cabinet solutions with lighting, defogging, and clean wall-mounted design for modern bathroom programs.', 'mirrorcraft'),
    'image_key' => 'medicine-cabinet',
    'link'  => mirrorcraft_get_product_category_page_link('medicine-cabinets'),
  ),
  array(
    'title' => __('Framed Mirrors', 'mirrorcraft'),
    'text'  => __('Decorative framed mirror directions for premium residential programs and design-led commercial environments.', 'mirrorcraft'),
    'image_key' => 'bathroom-mirror',
    'link'  => mirrorcraft_get_product_category_page_link('framed-mirrors'),
  ),
  array(
    'title' => __('Makeup Mirrors', 'mirrorcraft'),
    'text'  => __('Vanity and wall-mounted mirror products created for salons, hotel guestrooms, dressing spaces, and beauty counters.', 'mirrorcraft'),
    'image_key' => 'makeup-mirror',
    'link'  => mirrorcraft_get_product_category_page_link('makeup-mirrors'),
  ),
  array(
    'title' => __('Full Length Mirrors', 'mirrorcraft'),
    'text'  => __('Slim full-length illuminated mirrors for hospitality dressing zones, retail display programs, and residential use.', 'mirrorcraft'),
    'image_key' => 'makeup-mirror',
    'link'  => mirrorcraft_get_product_category_page_link('full-length-mirrors'),
  ),
  array(
    'title' => __('Custom LED Mirrors', 'mirrorcraft'),
    'text'  => __('Custom mirror programs built around market-specific sizing, functions, finish direction, packaging, and branding requirements.', 'mirrorcraft'),
    'image_key' => 'custom-mirror',
    'link'  => mirrorcraft_get_product_category_page_link('custom-led-mirrors'),
  ),
);

$hero_image = mirrorcraft_get_product_category_image_url('bathroom-mirror');
?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero">
    <div class="shell page-hero-shell products-hero-shell">
      <div class="page-hero-copy">
        <p class="eyebrow"><?php esc_html_e('LED Mirror Product Programs', 'mirrorcraft'); ?></p>
        <h1><?php echo esc_html($hero_title); ?></h1>
        <p class="products-hero-lead"><?php echo esc_html($hero_lead); ?></p>
        <p class="section-copy"><?php echo esc_html($hero_text); ?></p>
        <div class="products-hero-actions">
          <a class="button products-hero-button" href="<?php echo esc_url($review_link); ?>"><?php esc_html_e('Review Products', 'mirrorcraft'); ?></a>
          <a class="button products-hero-button" href="<?php echo esc_url($custom_link); ?>"><?php esc_html_e('Custom LED Mirrors', 'mirrorcraft'); ?></a>
        </div>
      </div>
      <aside class="products-hero-media">
        <?php if ($hero_image) : ?>
          <div class="products-hero-media-main">
            <img src="<?php echo esc_url($hero_image); ?>" alt="<?php esc_attr_e('LED bathroom mirror program', 'mirrorcraft'); ?>" width="1200" height="1200" loading="eager" decoding="async">
          </div>
        <?php endif; ?>
      </aside>
    </div>
  </section>

  <section id="featured-categories" class="section section-tight">
    <div class="shell">
      <div class="section-header">
        <div>
          <p class="eyebrow"><?php esc_html_e('Product Categories', 'mirrorcraft'); ?></p>
          <h2><?php esc_html_e('The mirror and cabinet lines we recommend buyers start with', 'mirrorcraft'); ?></h2>
          <p class="section-copy"><?php esc_html_e('Choose a category based on your market direction first, then review the detailed category page for features, customization, and quotation support.', 'mirrorcraft'); ?></p>
        </div>
      </div>
      <div class="card-grid three-up page-category-grid products-range-grid">
        <?php foreach ($product_lines as $line) : ?>
          <?php $image_url = mirrorcraft_get_product_category_image_url($line['image_key'] ?? ''); ?>
          <article class="info-card category-showcase-card products-range-card">
            <?php if ($image_url) : ?>
              <div class="category-visual category-visual-image products-range-media">
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($line['title']); ?>" width="1200" height="1200" loading="lazy" decoding="async">
              </div>
            <?php endif; ?>
            <div class="products-range-copy">
              <h3><?php echo esc_html($line['title']); ?></h3>
              <p><?php echo esc_html($line['text']); ?></p>
              <?php if (!empty($line['link'])) : ?>
                <p><a class="text-link" href="<?php echo esc_url($line['link']); ?>"><?php esc_html_e('Learn More', 'mirrorcraft'); ?></a></p>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>

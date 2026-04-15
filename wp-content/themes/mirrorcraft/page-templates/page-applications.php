<?php
/*
Template Name: Applications Page
*/
get_header();

$intro = mirrorcraft_default_text(
  'applications_page_intro',
  'Our LED mirrors are widely used in residential, hospitality, apartment, retail, and commercial environments. With flexible customization and reliable production support, we help B2B buyers find the right mirror solution for different projects and markets.'
);

$products_link = mirrorcraft_link_by_slug('products', '/products');
$contact_link  = mirrorcraft_link_by_slug('contact', '/contact');

$default_application_overview = array(
  array(
    'item_title' => __('Hotel Bathrooms', 'mirrorcraft'),
    'item_text'  => __('Reliable LED mirror solutions for guest rooms, suites, and hospitality renovation programs.', 'mirrorcraft'),
    'item_link'  => mirrorcraft_get_application_section_page_link('hospitality'),
  ),
  array(
    'item_title' => __('Residential Bathrooms', 'mirrorcraft'),
    'item_text'  => __('Stylish and practical mirror options for homes, remodeling projects, and premium bathroom collections.', 'mirrorcraft'),
    'item_link'  => mirrorcraft_get_application_section_page_link('residential'),
  ),
  array(
    'item_title' => __('Apartment Projects', 'mirrorcraft'),
    'item_text'  => __('Volume-friendly mirror and cabinet programs designed for property development and project supply.', 'mirrorcraft'),
    'item_link'  => mirrorcraft_get_application_section_page_link('commercial'),
  ),
  array(
    'item_title' => __('Retail & Showroom', 'mirrorcraft'),
    'item_text'  => __('Display-ready mirror products for retailers, importers, and branded product lines.', 'mirrorcraft'),
    'item_link'  => mirrorcraft_get_application_section_page_link('retail-furniture'),
  ),
  array(
    'item_title' => __('Beauty & Salon', 'mirrorcraft'),
    'item_text'  => __('Illuminated mirror formats created for makeup, grooming, and beauty-focused spaces.', 'mirrorcraft'),
    'item_link'  => mirrorcraft_get_application_section_page_link('salon'),
  ),
  array(
    'item_title' => __('Commercial Spaces', 'mirrorcraft'),
    'item_text'  => __('Functional lighting and mirror solutions for public washrooms and commercial interiors.', 'mirrorcraft'),
    'item_link'  => mirrorcraft_get_application_section_page_link('commercial'),
  ),
);

$application_overview = mirrorcraft_get_rows('applications_page_items', $default_application_overview);

if (count($application_overview) < count($default_application_overview)) {
  foreach ($default_application_overview as $default_item) {
    if (count($application_overview) >= count($default_application_overview)) {
      break;
    }

    $application_overview[] = $default_item;
  }
}

$hero_stats = array(
  array('value' => __('Residential', 'mirrorcraft'), 'label' => __('Bathroom and remodeling demand', 'mirrorcraft')),
  array('value' => __('Hospitality', 'mirrorcraft'), 'label' => __('Hotel and serviced apartment fit', 'mirrorcraft')),
  array('value' => __('Retail', 'mirrorcraft'), 'label' => __('Brand and showroom ready', 'mirrorcraft')),
  array('value' => __('Project Supply', 'mirrorcraft'), 'label' => __('Bulk-order support', 'mirrorcraft')),
);

$solution_points = array(
  __('Different spaces require different mirror styles, lighting performance, installation methods, and compliance priorities.', 'mirrorcraft'),
  __('We support product configuration for wholesalers, importers, project contractors, retailers, and brand owners.', 'mirrorcraft'),
  __('Customization, sampling, packaging, and export follow-up can all be aligned with the application scenario.', 'mirrorcraft'),
);

$scenarios = array(
  array(
    'eyebrow'     => __('Hospitality', 'mirrorcraft'),
    'title'       => __('Hotel Bathrooms', 'mirrorcraft'),
    'description' => __('Our LED mirrors are ideal for hotel projects that need modern appearance, anti-fog support, reliable lighting, and consistent quality across bulk orders.', 'mirrorcraft'),
    'needs'       => array(
      __('Consistent appearance across room types', 'mirrorcraft'),
      __('Anti-fog and lighting performance', 'mirrorcraft'),
      __('Practical installation and project delivery', 'mirrorcraft'),
    ),
    'solutions'   => array(
      __('Custom sizes for guest room layouts', 'mirrorcraft'),
      __('Dimmable, touch, and anti-fog options', 'mirrorcraft'),
      __('Project-ready packing and communication support', 'mirrorcraft'),
    ),
    'products'    => array(
      __('Backlit LED mirrors', 'mirrorcraft'),
      __('Front-lit LED mirrors', 'mirrorcraft'),
      __('Lighted medicine cabinets', 'mirrorcraft'),
    ),
    'image'       => mirrorcraft_get_product_category_image_url('bathroom-mirror'),
    'link'        => mirrorcraft_get_application_section_page_link('hospitality'),
  ),
  array(
    'eyebrow'     => __('Residential', 'mirrorcraft'),
    'title'       => __('Residential Bathrooms', 'mirrorcraft'),
    'description' => __('Perfect for modern homes and renovation projects that need practical lighting, elegant design, and functions that improve daily use.', 'mirrorcraft'),
    'needs'       => array(
      __('Clean styling for modern bathrooms', 'mirrorcraft'),
      __('Comfortable mirror lighting for daily routines', 'mirrorcraft'),
      __('Flexible size and shape selection', 'mirrorcraft'),
    ),
    'solutions'   => array(
      __('Framed and frameless options', 'mirrorcraft'),
      __('Color temperature and dimming choices', 'mirrorcraft'),
      __('Smart features for premium bathroom programs', 'mirrorcraft'),
    ),
    'products'    => array(
      __('Bathroom mirrors', 'mirrorcraft'),
      __('Framed LED mirrors', 'mirrorcraft'),
      __('Custom-shaped mirrors', 'mirrorcraft'),
    ),
    'image'       => mirrorcraft_get_product_category_image_url('bathroom-mirror'),
    'link'        => mirrorcraft_get_application_section_page_link('residential'),
  ),
  array(
    'eyebrow'     => __('Project Supply', 'mirrorcraft'),
    'title'       => __('Apartment Projects', 'mirrorcraft'),
    'description' => __('Suitable for apartment developments that require durable, cost-conscious, and easy-to-install mirror solutions in volume.', 'mirrorcraft'),
    'needs'       => array(
      __('Volume planning for repeated unit layouts', 'mirrorcraft'),
      __('Stable quality across multiple batches', 'mirrorcraft'),
      __('Installation-friendly structure', 'mirrorcraft'),
    ),
    'solutions'   => array(
      __('Mirror and cabinet options matched to layout needs', 'mirrorcraft'),
      __('Specification-focused sampling support', 'mirrorcraft'),
      __('Export packaging for project deliveries', 'mirrorcraft'),
    ),
    'products'    => array(
      __('Lighted medicine cabinets', 'mirrorcraft'),
      __('LED bathroom mirrors', 'mirrorcraft'),
      __('Custom mirror programs', 'mirrorcraft'),
    ),
    'image'       => mirrorcraft_get_product_category_image_url('medicine-cabinet'),
    'link'        => mirrorcraft_get_application_section_page_link('commercial'),
  ),
  array(
    'eyebrow'     => __('Retail', 'mirrorcraft'),
    'title'       => __('Retail & Showroom Display', 'mirrorcraft'),
    'description' => __('Designed for retailers and brands that need LED mirror products with strong visual appeal, flexible styling, and packaging support for sell-through.', 'mirrorcraft'),
    'needs'       => array(
      __('Display-friendly styles and finishes', 'mirrorcraft'),
      __('Market-relevant product line planning', 'mirrorcraft'),
      __('Branding and packaging consistency', 'mirrorcraft'),
    ),
    'solutions'   => array(
      __('Private label and OEM support', 'mirrorcraft'),
      __('Custom sizes, shapes, and frame directions', 'mirrorcraft'),
      __('Product suggestions for different retail channels', 'mirrorcraft'),
    ),
    'products'    => array(
      __('Framed mirrors', 'mirrorcraft'),
      __('Custom LED mirrors', 'mirrorcraft'),
      __('Vanity and display-led mirror formats', 'mirrorcraft'),
    ),
    'image'       => mirrorcraft_get_product_category_image_url('custom-mirror'),
    'link'        => mirrorcraft_get_application_section_page_link('retail-furniture'),
  ),
  array(
    'eyebrow'     => __('Beauty', 'mirrorcraft'),
    'title'       => __('Beauty & Salon Spaces', 'mirrorcraft'),
    'description' => __('Our illuminated mirrors help create bright and comfortable environments for makeup, grooming, and beauty service spaces.', 'mirrorcraft'),
    'needs'       => array(
      __('Strong task lighting for grooming and makeup', 'mirrorcraft'),
      __('Mirror formats that suit vanity use', 'mirrorcraft'),
      __('Styling that feels premium and photo-ready', 'mirrorcraft'),
    ),
    'solutions'   => array(
      __('Vanity and wall-mounted makeup mirror options', 'mirrorcraft'),
      __('Dimming, touch, and smart feature combinations', 'mirrorcraft'),
      __('Shape and finish customization for brand fit', 'mirrorcraft'),
    ),
    'products'    => array(
      __('Makeup mirrors', 'mirrorcraft'),
      __('Hollywood-style mirrors', 'mirrorcraft'),
      __('Wall-mounted grooming mirrors', 'mirrorcraft'),
    ),
    'image'       => mirrorcraft_get_product_category_image_url('makeup-mirror'),
    'link'        => mirrorcraft_get_application_section_page_link('salon'),
  ),
  array(
    'eyebrow'     => __('Commercial', 'mirrorcraft'),
    'title'       => __('Commercial Spaces', 'mirrorcraft'),
    'description' => __('A practical option for public washrooms and commercial interiors that require durability, clean design, and functional lighting support.', 'mirrorcraft'),
    'needs'       => array(
      __('Practical maintenance and daily-use durability', 'mirrorcraft'),
      __('Simple and professional design language', 'mirrorcraft'),
      __('Specification clarity for commercial fit-outs', 'mirrorcraft'),
    ),
    'solutions'   => array(
      __('Function-focused mirror and cabinet configurations', 'mirrorcraft'),
      __('Flexible dimensions for different wall layouts', 'mirrorcraft'),
      __('Project communication for commercial order flow', 'mirrorcraft'),
    ),
    'products'    => array(
      __('LED bathroom mirrors', 'mirrorcraft'),
      __('Medicine cabinets', 'mirrorcraft'),
      __('Custom mirror solutions', 'mirrorcraft'),
    ),
    'image'       => mirrorcraft_get_product_category_image_url('medicine-cabinet'),
    'link'        => mirrorcraft_get_application_section_page_link('commercial'),
  ),
);

$who_we_serve = array(
  __('Wholesalers', 'mirrorcraft'),
  __('Importers', 'mirrorcraft'),
  __('Retailers', 'mirrorcraft'),
  __('Brand Owners', 'mirrorcraft'),
  __('Hotel Project Buyers', 'mirrorcraft'),
  __('Apartment Developers', 'mirrorcraft'),
  __('Interior Solution Providers', 'mirrorcraft'),
  __('E-commerce Sellers', 'mirrorcraft'),
);

$support_blocks = array(
  array(
    'title' => __('OEM / ODM Customization', 'mirrorcraft'),
    'text'  => __('We support size, shape, lighting, frame, cabinet structure, logo, and packaging customization for different projects and markets.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Bulk Order Support', 'mirrorcraft'),
    'text'  => __('Production planning and communication are set up for wholesale and project buyers who need clearer order follow-through.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Flexible Specifications', 'mirrorcraft'),
    'text'  => __('Different applications often need different dimensions, lighting outputs, and installation methods, and we can adjust for that.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Certification & Export Readiness', 'mirrorcraft'),
    'text'  => __('We support compliance-oriented discussions, export packaging, and delivery coordination for different destination markets.', 'mirrorcraft'),
  ),
);
?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero">
    <div class="shell page-hero-shell applications-b2b-hero">
      <div class="page-hero-copy applications-b2b-copy">
        <p class="eyebrow"><?php esc_html_e('Applications', 'mirrorcraft'); ?></p>
        <h1><?php esc_html_e('Applications of LED Bathroom Mirrors', 'mirrorcraft'); ?></h1>
        <p class="section-copy"><?php echo esc_html($intro); ?></p>
        <div class="page-chip-row">
          <span class="page-chip"><?php esc_html_e('Residential', 'mirrorcraft'); ?></span>
          <span class="page-chip"><?php esc_html_e('Hospitality', 'mirrorcraft'); ?></span>
          <span class="page-chip"><?php esc_html_e('Retail', 'mirrorcraft'); ?></span>
          <span class="page-chip"><?php esc_html_e('Commercial', 'mirrorcraft'); ?></span>
          <span class="page-chip"><?php esc_html_e('Project Supply', 'mirrorcraft'); ?></span>
        </div>
        <div class="page-stat-grid applications-stat-grid">
          <?php foreach ($hero_stats as $stat) : ?>
            <article class="stat-card">
              <strong class="stat-value"><?php echo esc_html($stat['value']); ?></strong>
              <span class="stat-label"><?php echo esc_html($stat['label']); ?></span>
            </article>
          <?php endforeach; ?>
        </div>
        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>"><?php esc_html_e('Request a Quote', 'mirrorcraft'); ?></a>
          <a class="button button-outline" href="<?php echo esc_url($products_link); ?>"><?php esc_html_e('Explore Products', 'mirrorcraft'); ?></a>
        </div>
      </div>

      <aside class="page-aside-panel applications-solution-panel">
        <span class="card-kicker"><?php esc_html_e('Designed for Different Application Needs', 'mirrorcraft'); ?></span>
        <h2><?php esc_html_e('We support different spaces with different mirror configurations, functions, and delivery expectations', 'mirrorcraft'); ?></h2>
        <ul class="feature-list page-feature-list">
          <?php foreach ($solution_points as $point) : ?>
            <li><?php echo esc_html($point); ?></li>
          <?php endforeach; ?>
        </ul>
      </aside>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell">
      <div class="section-header">
        <div>
          <p class="eyebrow"><?php esc_html_e('Application Overview', 'mirrorcraft'); ?></p>
          <h2><?php esc_html_e('Where our mirror solutions are most often used', 'mirrorcraft'); ?></h2>
          <p class="section-copy"><?php esc_html_e('This page is designed to help B2B buyers quickly understand which mirror programs fit which market, channel, and project scenario.', 'mirrorcraft'); ?></p>
        </div>
      </div>
      <div class="card-grid three-up applications-overview-grid">
        <?php foreach ($application_overview as $item) : ?>
          <article class="info-card application-overview-card">
            <span class="card-kicker"><?php esc_html_e('Application', 'mirrorcraft'); ?></span>
            <h3><?php echo esc_html($item['item_title'] ?? ''); ?></h3>
            <p><?php echo esc_html($item['item_text'] ?? ''); ?></p>
            <?php if (!empty($item['item_link'])) : ?>
              <a class="text-link" href="<?php echo esc_url($item['item_link']); ?>"><?php esc_html_e('Learn More', 'mirrorcraft'); ?></a>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell">
      <div class="section-header">
        <div>
          <p class="eyebrow"><?php esc_html_e('Application Scenarios', 'mirrorcraft'); ?></p>
          <h2><?php esc_html_e('Solutions matched to project needs, buyer expectations, and market direction', 'mirrorcraft'); ?></h2>
        </div>
      </div>

      <div class="applications-scenario-stack">
        <?php foreach ($scenarios as $index => $scenario) : ?>
          <article class="application-scenario<?php echo $index % 2 === 1 ? ' is-reversed' : ''; ?>">
            <div class="application-scenario-media">
              <img src="<?php echo esc_url($scenario['image']); ?>" alt="<?php echo esc_attr($scenario['title']); ?>" loading="lazy" decoding="async">
            </div>
            <div class="application-scenario-copy">
              <p class="eyebrow"><?php echo esc_html($scenario['eyebrow']); ?></p>
              <h3><?php echo esc_html($scenario['title']); ?></h3>
              <p class="section-copy"><?php echo esc_html($scenario['description']); ?></p>

              <div class="application-scenario-panels">
                <article class="info-card application-scenario-panel">
                  <span class="card-kicker"><?php esc_html_e('Scene Needs', 'mirrorcraft'); ?></span>
                  <ul class="feature-list spec-list">
                    <?php foreach ($scenario['needs'] as $item) : ?>
                      <li><?php echo esc_html($item); ?></li>
                    <?php endforeach; ?>
                  </ul>
                </article>

                <article class="info-card application-scenario-panel">
                  <span class="card-kicker"><?php esc_html_e('Our Solution', 'mirrorcraft'); ?></span>
                  <ul class="feature-list spec-list">
                    <?php foreach ($scenario['solutions'] as $item) : ?>
                      <li><?php echo esc_html($item); ?></li>
                    <?php endforeach; ?>
                  </ul>
                </article>
              </div>

              <div class="application-product-fit">
                <span class="card-kicker"><?php esc_html_e('Suitable Product Types', 'mirrorcraft'); ?></span>
                <div class="page-chip-row">
                  <?php foreach ($scenario['products'] as $product) : ?>
                    <span class="page-chip"><?php echo esc_html($product); ?></span>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="button-row">
                <a class="button button-outline" href="<?php echo esc_url($scenario['link']); ?>"><?php esc_html_e('View Related Products', 'mirrorcraft'); ?></a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="shell split-grid align-center page-content-split applications-support-split">
      <article class="info-card applications-serve-card">
        <p class="eyebrow"><?php esc_html_e('Who We Serve', 'mirrorcraft'); ?></p>
        <h2><?php esc_html_e('Buyer types that often work with our mirror solutions', 'mirrorcraft'); ?></h2>
        <p><?php esc_html_e('We work with buyers who need dependable mirror quality, efficient communication, and practical support for product development or project sourcing.', 'mirrorcraft'); ?></p>
        <div class="card-grid two-up applications-serve-grid">
          <?php foreach ($who_we_serve as $buyer) : ?>
            <article class="info-card applications-serve-tile">
              <h3><?php echo esc_html($buyer); ?></h3>
            </article>
          <?php endforeach; ?>
        </div>
      </article>

      <article class="page-aside-panel applications-support-panel">
        <span class="card-kicker"><?php esc_html_e('Support for Different Applications', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('Beyond products, we help buyers match the right specification and supply path', 'mirrorcraft'); ?></h3>
        <div class="applications-support-stack">
          <?php foreach ($support_blocks as $block) : ?>
            <article class="info-card applications-support-card">
              <h4><?php echo esc_html($block['title']); ?></h4>
              <p><?php echo esc_html($block['text']); ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </article>
    </div>
  </section>

  <?php if (trim((string) get_post_field('post_content', get_the_ID())) !== '') : ?>
    <section class="section section-tight">
      <div class="shell">
        <article class="entry-card entry-card-rich">
          <div class="entry-content prose-flow">
            <p class="eyebrow"><?php esc_html_e('Additional Project Notes', 'mirrorcraft'); ?></p>
            <?php the_content(); ?>
          </div>
        </article>
      </div>
    </section>
  <?php endif; ?>

  <section class="section">
    <div class="shell">
      <div class="page-aside-panel applications-cta-panel">
        <span class="card-kicker"><?php esc_html_e('Request Support', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('Looking for the right LED mirror solution for your market or project?', 'mirrorcraft'); ?></h3>
        <p><?php esc_html_e('Contact our team for product recommendations, customization options, and quotations based on your application scenario and target market.', 'mirrorcraft'); ?></p>
        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>"><?php esc_html_e('Request a Quote', 'mirrorcraft'); ?></a>
          <a class="button button-outline" href="<?php echo esc_url($products_link); ?>"><?php esc_html_e('Get Product Recommendation', 'mirrorcraft'); ?></a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>

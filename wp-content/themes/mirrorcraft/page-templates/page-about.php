<?php
/*
Template Name: About Page
*/
get_header();

$intro = mirrorcraft_default_text(
  'about_intro',
  'We are a professional LED mirror manufacturer serving global wholesalers, brands, hotels, and project buyers with reliable OEM, ODM, and custom mirror solutions.'
);

$overview_text = mirrorcraft_default_text(
  'company_overview_text',
  'Founded in 2009, OJMIRROR specializes in LED bathroom mirrors, lighted medicine cabinets, makeup mirrors, and custom mirror solutions for global B2B buyers. We support OEM and ODM projects for importers, wholesalers, retailers, hospitality groups, and project customers, with a focus on dependable quality, practical communication, and stable delivery.'
);

$manufacturing_text = mirrorcraft_default_text(
  'manufacturing_capability_text',
  'Our production workflow is built around sample confirmation, functional testing, consistent assembly, protective packaging, and shipment coordination for repeat orders.'
);

$quality_text = mirrorcraft_default_text(
  'quality_commitment_text',
  'From raw materials to lighting functions, cabinet structure, and final packaging, we follow inspection-focused checks to support consistent product quality and project reliability.'
);

$products_link = mirrorcraft_link_by_slug('products', '/products');
$contact_link = mirrorcraft_link_by_slug('contact', '/contact');
$applications_link = mirrorcraft_link_by_slug('applications', '/applications');
$hero_image = mirrorcraft_get_active_hero_image_url();
$bathroom_image = mirrorcraft_get_product_category_image_url('bathroom-mirror');
$cabinet_image = mirrorcraft_get_product_category_image_url('medicine-cabinet');
$shapes_image = mirrorcraft_get_customization_reference_image_url();
$controls_image = mirrorcraft_get_customization_controls_image_url();

$hero_chips = array(
  __('Wholesalers', 'mirrorcraft'),
  __('Brand Owners', 'mirrorcraft'),
  __('Hotel Projects', 'mirrorcraft'),
  __('Project Buyers', 'mirrorcraft'),
);

$hero_stats = array(
  array('value' => __('Since 2009', 'mirrorcraft'), 'label' => __('Manufacturing experience', 'mirrorcraft')),
  array('value' => mirrorcraft_get_contact_city_name(), 'label' => __('Production base', 'mirrorcraft')),
  array('value' => 'OEM / ODM', 'label' => __('Customization model', 'mirrorcraft')),
  array('value' => __('Global B2B', 'mirrorcraft'), 'label' => __('Buyer focus', 'mirrorcraft')),
);

$trust_reasons = array(
  array(
    'title' => __('Manufacturing Experience', 'mirrorcraft'),
    'text'  => __('Our team focuses on LED bathroom mirrors and mirror cabinets with an export-oriented production mindset.', 'mirrorcraft'),
  ),
  array(
    'title' => __('OEM / ODM Capability', 'mirrorcraft'),
    'text'  => __('We support size, shape, lighting, function, frame, cabinet structure, logo, and packaging customization.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Strict Quality Control', 'mirrorcraft'),
    'text'  => __('Materials, lighting systems, structure, and finished products are checked before packing and shipment.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Stable Delivery Support', 'mirrorcraft'),
    'text'  => __('Production planning and shipment preparation are handled with repeat-order reliability in mind.', 'mirrorcraft'),
  ),
  array(
    'title' => __('International Export Experience', 'mirrorcraft'),
    'text'  => __('We work with customers who need practical communication, specification clarity, and smoother export follow-up.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Responsive Service', 'mirrorcraft'),
    'text'  => __('From inquiry to sampling and quotation, we aim to keep the process clear, fast, and easy to work with.', 'mirrorcraft'),
  ),
);

$factory_points = array(
  __('LED bathroom mirrors, medicine cabinets, and custom mirror programs as core product lines', 'mirrorcraft'),
  __('Factory-led development support from requirement confirmation to sample and production planning', 'mirrorcraft'),
  __('Functional testing, finishing review, and packaging checks before shipment', 'mirrorcraft'),
  __('Practical support for wholesale orders, OEM projects, and project supply programs', 'mirrorcraft'),
);

$strength_cards = array(
  array(
    'value' => __('Since 2009', 'mirrorcraft'),
    'label' => __('Experience in mirror manufacturing', 'mirrorcraft'),
  ),
  array(
    'value' => __('Mirror + Cabinet', 'mirrorcraft'),
    'label' => __('Core bathroom product categories', 'mirrorcraft'),
  ),
  array(
    'value' => 'OEM / ODM',
    'label' => __('Flexible customization support', 'mirrorcraft'),
  ),
  array(
    'value' => __('Export Ready', 'mirrorcraft'),
    'label' => __('Packing and shipment follow-through', 'mirrorcraft'),
  ),
);

$certifications = array(
  'CE',
  'UL / ETL',
  'RoHS',
  __('IP Rating', 'mirrorcraft'),
  __('Packaging Test', 'mirrorcraft'),
  __('Factory Audit', 'mirrorcraft'),
);

$customer_types = array(
  __('Wholesalers', 'mirrorcraft'),
  __('Distributors', 'mirrorcraft'),
  __('Hotel Projects', 'mirrorcraft'),
  __('Apartment Projects', 'mirrorcraft'),
  __('Retailers', 'mirrorcraft'),
  __('E-commerce Brands', 'mirrorcraft'),
);

$quality_checks = array(
  __('Raw material and component review before production scheduling', 'mirrorcraft'),
  __('Lighting function and structural checks during assembly workflow', 'mirrorcraft'),
  __('Appearance confirmation before final packing and export preparation', 'mirrorcraft'),
  __('Packing review and shipment follow-through for wholesale and project orders', 'mirrorcraft'),
);

$capability_tags = array(
  __('Custom Size', 'mirrorcraft'),
  __('Shape Development', 'mirrorcraft'),
  __('Lighting Function', 'mirrorcraft'),
  __('Smart Features', 'mirrorcraft'),
  __('Private Label', 'mirrorcraft'),
  __('Export Packing', 'mirrorcraft'),
);

$factory_gallery = array(
  array(
    'title'    => __('LED Bathroom Mirror Programs', 'mirrorcraft'),
    'text'     => __('Product presentation built around residential, hospitality, and project-facing bathroom collections.', 'mirrorcraft'),
    'image'    => $bathroom_image,
    'modifier' => ' about-gallery-card--wide',
  ),
  array(
    'title'    => __('Shape & Style Development', 'mirrorcraft'),
    'text'     => __('Custom size, shape, and collection planning for buyers building a cleaner product line.', 'mirrorcraft'),
    'image'    => $shapes_image,
    'modifier' => '',
  ),
  array(
    'title'    => __('Smart Function Options', 'mirrorcraft'),
    'text'     => __('Touch, anti-fog, dimming, and practical feature combinations aligned to buyer expectations.', 'mirrorcraft'),
    'image'    => $controls_image,
    'modifier' => '',
  ),
  array(
    'title'    => __('Mirror Cabinet Development', 'mirrorcraft'),
    'text'     => __('Lighted medicine cabinet programs for customers who need storage, lighting, and project-ready presentation together.', 'mirrorcraft'),
    'image'    => $cabinet_image,
    'modifier' => ' about-gallery-card--wide',
  ),
);

$process_steps = array(
  array(
    'title' => __('Inquiry', 'mirrorcraft'),
    'text'  => __('Share the target market, product direction, and quantity expectations.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Requirement Confirmation', 'mirrorcraft'),
    'text'  => __('We confirm size, shape, function, finish, packaging, and project details.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Sample / Quotation', 'mirrorcraft'),
    'text'  => __('Samples and commercial terms are aligned before final order confirmation.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Production', 'mirrorcraft'),
    'text'  => __('Manufacturing is scheduled with practical communication on progress and specifications.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Inspection & Shipment', 'mirrorcraft'),
    'text'  => __('Final checks, protective packing, and shipment preparation are completed before dispatch.', 'mirrorcraft'),
  ),
);
?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero">
    <div class="shell page-hero-shell about-page-hero">
      <div class="page-hero-copy about-b2b-copy">
        <p class="eyebrow"><?php esc_html_e('About OJMIRROR', 'mirrorcraft'); ?></p>
        <h1 class="page-hero-title-lockup">
          <span class="page-hero-title-line"><?php esc_html_e('Reliable LED Mirror Manufacturing', 'mirrorcraft'); ?></span>
          <span class="page-hero-title-line"><?php esc_html_e('for Global B2B Buyers', 'mirrorcraft'); ?></span>
        </h1>
        <p class="section-copy"><?php echo esc_html($intro); ?></p>
        <div class="page-chip-row">
          <?php foreach ($hero_chips as $chip) : ?>
            <span class="page-chip"><?php echo esc_html($chip); ?></span>
          <?php endforeach; ?>
        </div>
        <div class="page-stat-grid about-hero-stat-grid">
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

      <div class="about-hero-visual">
        <div class="about-hero-image">
          <img src="<?php echo esc_url($hero_image); ?>" alt="<?php esc_attr_e('OJMIRROR LED mirror manufacturing presentation', 'mirrorcraft'); ?>" loading="eager" decoding="async">
        </div>
        <article class="page-hero-panel page-hero-panel-dark about-hero-overlay">
          <span class="card-kicker"><?php esc_html_e('B2B Fit', 'mirrorcraft'); ?></span>
          <h2><?php esc_html_e('A supplier positioned for repeat cooperation, not one-off trading', 'mirrorcraft'); ?></h2>
          <ul class="feature-list page-feature-list">
            <li><?php esc_html_e('Mirror category planning for wholesale, retail, and project supply', 'mirrorcraft'); ?></li>
            <li><?php esc_html_e('OEM and ODM support for custom ranges and private label programs', 'mirrorcraft'); ?></li>
            <li><?php esc_html_e('Communication built around specifications, quality, and delivery clarity', 'mirrorcraft'); ?></li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell about-profile-grid">
      <article class="info-card about-summary-card">
        <p class="eyebrow"><?php esc_html_e('Company Profile', 'mirrorcraft'); ?></p>
        <h2><?php esc_html_e('A professional LED mirror manufacturer built around quality, customization, and long-term cooperation', 'mirrorcraft'); ?></h2>
        <p><?php echo esc_html($overview_text); ?></p>
        <p><?php echo esc_html($manufacturing_text); ?></p>
        <div class="page-chip-row about-capability-tags">
          <?php foreach ($capability_tags as $tag) : ?>
            <span class="page-chip"><?php echo esc_html($tag); ?></span>
          <?php endforeach; ?>
        </div>
      </article>

      <div class="about-kpi-grid">
        <?php foreach ($strength_cards as $card) : ?>
          <article class="info-card about-kpi-card">
            <strong class="stat-value"><?php echo esc_html($card['value']); ?></strong>
            <span class="stat-label"><?php echo esc_html($card['label']); ?></span>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell">
      <div class="section-header">
        <div>
          <p class="eyebrow"><?php esc_html_e('Why Buyers Choose Us', 'mirrorcraft'); ?></p>
          <h2><?php esc_html_e('What B2B customers usually want to confirm before they move forward', 'mirrorcraft'); ?></h2>
          <p class="section-copy"><?php esc_html_e('This section is designed to answer the practical questions buyers have about cooperation, customization, communication, and delivery support.', 'mirrorcraft'); ?></p>
        </div>
      </div>
      <div class="card-grid three-up about-trust-grid">
        <?php foreach ($trust_reasons as $reason) : ?>
          <article class="info-card about-trust-card">
            <h3><?php echo esc_html($reason['title']); ?></h3>
            <p><?php echo esc_html($reason['text']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell about-factory-grid">
      <div class="about-gallery-grid">
        <?php foreach ($factory_gallery as $gallery_item) : ?>
          <article class="info-card about-gallery-card<?php echo esc_attr($gallery_item['modifier']); ?>">
            <div class="about-gallery-media">
              <img src="<?php echo esc_url($gallery_item['image']); ?>" alt="<?php echo esc_attr($gallery_item['title']); ?>" loading="lazy" decoding="async">
            </div>
            <div class="about-gallery-caption">
              <h3><?php echo esc_html($gallery_item['title']); ?></h3>
              <p><?php echo esc_html($gallery_item['text']); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <aside class="page-aside-panel about-factory-copy">
        <span class="card-kicker"><?php esc_html_e('Factory & Production', 'mirrorcraft'); ?></span>
        <h2><?php esc_html_e('Factory capability that buyers can evaluate through process, product direction, and follow-through', 'mirrorcraft'); ?></h2>
        <p><?php echo esc_html($manufacturing_text); ?></p>
        <ul class="feature-list spec-list">
          <?php foreach ($factory_points as $point) : ?>
            <li><?php echo esc_html($point); ?></li>
          <?php endforeach; ?>
        </ul>
        <div class="button-row">
          <a class="button button-outline" href="<?php echo esc_url($products_link); ?>"><?php esc_html_e('Explore Products', 'mirrorcraft'); ?></a>
        </div>
      </aside>
    </div>
  </section>

  <section class="section section-tight section-alt">
    <div class="shell about-quality-grid">
      <article class="page-hero-panel page-hero-panel-dark about-quality-panel">
        <span class="card-kicker"><?php esc_html_e('Quality Control', 'mirrorcraft'); ?></span>
        <h2><?php esc_html_e('Inspection steps built around product consistency and shipment reliability', 'mirrorcraft'); ?></h2>
        <p><?php echo esc_html($quality_text); ?></p>
        <ul class="about-quality-list">
          <?php foreach ($quality_checks as $check) : ?>
            <li><?php echo esc_html($check); ?></li>
          <?php endforeach; ?>
        </ul>
      </article>

      <article class="info-card about-cert-card">
        <p class="eyebrow"><?php esc_html_e('Certification & Market Support', 'mirrorcraft'); ?></p>
        <h2><?php esc_html_e('Developed for buyers who need compliance awareness, export readiness, and customer-type fit', 'mirrorcraft'); ?></h2>
        <p><?php esc_html_e('Our products are developed to support different international market requirements, with practical compliance discussion, export packaging support, and project-friendly follow-up.', 'mirrorcraft'); ?></p>
        <div class="page-chip-row about-cert-chip-row">
          <?php foreach ($certifications as $certification) : ?>
            <span class="page-chip about-cert-chip"><?php echo esc_html($certification); ?></span>
          <?php endforeach; ?>
        </div>
        <div class="about-buyer-grid">
          <?php foreach ($customer_types as $customer_type) : ?>
            <article class="info-card about-buyer-tile">
              <h3><?php echo esc_html($customer_type); ?></h3>
            </article>
          <?php endforeach; ?>
        </div>
      </article>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell about-service-grid">
      <article class="info-card about-service-copy">
        <p class="eyebrow"><?php esc_html_e('OEM / ODM Service', 'mirrorcraft'); ?></p>
        <h2><?php esc_html_e('Flexible development support for branded collections, custom projects, and long-term supply programs', 'mirrorcraft'); ?></h2>
        <p><?php esc_html_e('Different buyers need different mirror routes. Some need a cleaner wholesale collection, some need private label support, and some need project-ready specifications. We support these routes with practical customization and export-focused follow-through.', 'mirrorcraft'); ?></p>
        <p><?php esc_html_e('Our team helps align size, shape, lighting, cabinet structure, feature mix, and packaging direction with the target market or project use case.', 'mirrorcraft'); ?></p>
        <div class="page-chip-row about-capability-tags">
          <?php foreach ($capability_tags as $tag) : ?>
            <span class="page-chip"><?php echo esc_html($tag); ?></span>
          <?php endforeach; ?>
        </div>
        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>"><?php esc_html_e('Request a Quote', 'mirrorcraft'); ?></a>
          <a class="button button-outline" href="<?php echo esc_url($applications_link); ?>"><?php esc_html_e('View Applications', 'mirrorcraft'); ?></a>
        </div>
      </article>

      <div class="card-grid about-process-grid">
        <?php foreach ($process_steps as $index => $step) : ?>
          <article class="info-card about-process-card">
            <span class="factory-step-index"><?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></span>
            <div>
              <h3><?php echo esc_html($step['title']); ?></h3>
              <p><?php echo esc_html($step['text']); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="shell">
      <div class="page-aside-panel about-cta-panel">
        <span class="card-kicker"><?php esc_html_e('Let’s Work Together', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('Looking for a reliable LED mirror supplier for wholesale, OEM, or project demand?', 'mirrorcraft'); ?></h3>
        <p><?php esc_html_e('Contact our team to discuss product direction, required features, quantity, packaging, and target market. We will help you move from inquiry to quotation with practical B2B support.', 'mirrorcraft'); ?></p>
        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>"><?php esc_html_e('Request a Quote', 'mirrorcraft'); ?></a>
          <a class="button button-outline" href="<?php echo esc_url(mirrorcraft_get_about_section_page_link('download-catalogue')); ?>"><?php esc_html_e('Download Catalogue', 'mirrorcraft'); ?></a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>

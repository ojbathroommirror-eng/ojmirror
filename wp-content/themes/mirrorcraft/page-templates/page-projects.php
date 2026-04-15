<?php
/*
Template Name: Projects Page
*/
get_header();

$section = mirrorcraft_get_about_section_page_data('projects');

$contact_link = mirrorcraft_link_by_slug('contact', '/contact');
$products_link = mirrorcraft_link_by_slug('products', '/products');
$applications_link = mirrorcraft_link_by_slug('applications', '/applications');

$hero_image = mirrorcraft_get_active_hero_image_url();
$bathroom_image = mirrorcraft_get_product_category_image_url('bathroom-mirror');
$cabinet_image = mirrorcraft_get_product_category_image_url('medicine-cabinet');
$makeup_image = mirrorcraft_get_product_category_image_url('makeup-mirror');
$custom_image = mirrorcraft_get_product_category_image_url('custom-mirror');
$controls_image = mirrorcraft_get_customization_controls_image_url();

$hero_chips = $section['hero_chips'] ?? array(
  __('Hospitality', 'mirrorcraft'),
  __('Commercial', 'mirrorcraft'),
  __('Residential', 'mirrorcraft'),
  __('Retail', 'mirrorcraft'),
);

$hero_stats = $section['hero_stats'] ?? array(
  array('value' => __('Hospitality', 'mirrorcraft'), 'label' => __('Core project route', 'mirrorcraft')),
  array('value' => 'OEM / ODM', 'label' => __('Program model', 'mirrorcraft')),
  array('value' => __('Bulk Ready', 'mirrorcraft'), 'label' => __('Order support', 'mirrorcraft')),
  array('value' => __('Export Focus', 'mirrorcraft'), 'label' => __('Delivery approach', 'mirrorcraft')),
);

$overview_points = $section['focus_items'] ?? array(
  __('Consistent styling across volume orders', 'mirrorcraft'),
  __('Anti-fog, dimming, and practical bathroom functions', 'mirrorcraft'),
  __('Project-friendly packaging and specification confirmation', 'mirrorcraft'),
  __('Clear communication on lead time and shipment readiness', 'mirrorcraft'),
);

$support_points = $section['aside_items'] ?? array(
  __('Product recommendation based on application and market target', 'mirrorcraft'),
  __('Size, finish, function, and packaging customization guidance', 'mirrorcraft'),
  __('Quotation and sample discussion before production', 'mirrorcraft'),
  __('Follow-up that stays focused on delivery practicality', 'mirrorcraft'),
);

$project_routes = array(
  array(
    'eyebrow' => __('Hospitality', 'mirrorcraft'),
    'title'   => __('Hotel Bathroom Programs', 'mirrorcraft'),
    'text'    => __('LED mirror routes for hotel groups, serviced apartments, and hospitality renovations that need consistent styling, anti-fog support, and room-to-room bulk alignment.', 'mirrorcraft'),
    'tags'    => array(
      __('Anti-fog', 'mirrorcraft'),
      __('Bulk Ready', 'mirrorcraft'),
      __('Project Supply', 'mirrorcraft'),
    ),
    'image'   => $bathroom_image,
    'link'    => mirrorcraft_get_application_section_page_link('hospitality'),
  ),
  array(
    'eyebrow' => __('Commercial', 'mirrorcraft'),
    'title'   => __('Commercial Washroom Projects', 'mirrorcraft'),
    'text'    => __('Functional mirror and cabinet combinations for commercial interiors, public washrooms, and fit-out buyers who need practical layouts and dependable product configuration.', 'mirrorcraft'),
    'tags'    => array(
      __('Durable Use', 'mirrorcraft'),
      __('Functional Lighting', 'mirrorcraft'),
      __('Specification Fit', 'mirrorcraft'),
    ),
    'image'   => $cabinet_image,
    'link'    => mirrorcraft_get_application_section_page_link('commercial'),
  ),
  array(
    'eyebrow' => __('Residential', 'mirrorcraft'),
    'title'   => __('Residential & Apartment Supply', 'mirrorcraft'),
    'text'    => __('Mirror programs suited to apartment developments and residential bathroom lines that need clean styling, practical functions, and stable supply across repeated layouts.', 'mirrorcraft'),
    'tags'    => array(
      __('Clean Styling', 'mirrorcraft'),
      __('Volume Planning', 'mirrorcraft'),
      __('Easy Installation', 'mirrorcraft'),
    ),
    'image'   => $hero_image,
    'link'    => mirrorcraft_get_application_section_page_link('residential'),
  ),
  array(
    'eyebrow' => __('Senior Living', 'mirrorcraft'),
    'title'   => __('Senior Living Bathroom Routes', 'mirrorcraft'),
    'text'    => __('Mirror configurations developed for care-oriented projects that need clearer visibility, everyday ease of use, and dependable layouts for long-term installation.', 'mirrorcraft'),
    'tags'    => array(
      __('Comfort Lighting', 'mirrorcraft'),
      __('Everyday Use', 'mirrorcraft'),
      __('Long-Term Fit', 'mirrorcraft'),
    ),
    'image'   => $bathroom_image,
    'link'    => mirrorcraft_get_application_section_page_link('senior-living'),
  ),
  array(
    'eyebrow' => __('Retail Furniture', 'mirrorcraft'),
    'title'   => __('Retail Display & Private Label Programs', 'mirrorcraft'),
    'text'    => __('Mirror collections planned for retailers, showroom channels, and private label buyers who need stronger display impact, cleaner assortment planning, and brand-ready customization.', 'mirrorcraft'),
    'tags'    => array(
      __('Private Label', 'mirrorcraft'),
      __('Shape Variety', 'mirrorcraft'),
      __('Display Appeal', 'mirrorcraft'),
    ),
    'image'   => $custom_image,
    'link'    => mirrorcraft_get_application_section_page_link('retail-furniture'),
  ),
  array(
    'eyebrow' => __('Salon', 'mirrorcraft'),
    'title'   => __('Salon & Beauty Mirror Spaces', 'mirrorcraft'),
    'text'    => __('Illuminated vanity and makeup mirror solutions for salons and beauty-focused environments that need strong task lighting, premium presentation, and practical daily use.', 'mirrorcraft'),
    'tags'    => array(
      __('Vanity Lighting', 'mirrorcraft'),
      __('Premium Finish', 'mirrorcraft'),
      __('Beauty Use', 'mirrorcraft'),
    ),
    'image'   => $makeup_image,
    'link'    => mirrorcraft_get_application_section_page_link('salon'),
  ),
);

$support_blocks = array(
  array(
    'title' => __('Specification Matching', 'mirrorcraft'),
    'text'  => __('We help align mirror size, shape, lighting style, and cabinet structure with the actual application instead of pushing a generic catalog route.', 'mirrorcraft'),
  ),
  array(
    'title' => __('OEM / ODM Flexibility', 'mirrorcraft'),
    'text'  => __('Custom size, feature, finish, packaging, and private label support can be adjusted to match the buyer type, project brief, and sales channel.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Sample & Quotation Workflow', 'mirrorcraft'),
    'text'  => __('Project discussions move more smoothly when requirements, target positioning, and feature combinations are clarified before production.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Inspection & Shipment Follow-Through', 'mirrorcraft'),
    'text'  => __('We keep packing, functional checks, and dispatch planning tied to the approved requirement set to reduce avoidable project friction.', 'mirrorcraft'),
  ),
);

$workflow_steps = array(
  array(
    'title' => __('Inquiry', 'mirrorcraft'),
    'text'  => __('Share the project type, target market, and quantity expectations so we can identify the right mirror route early.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Requirement Confirmation', 'mirrorcraft'),
    'text'  => __('We confirm size, style, feature mix, packaging direction, and any buyer-side specification priorities.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Sample / Quotation', 'mirrorcraft'),
    'text'  => __('Samples and commercial terms are discussed before final production planning, helping buyers move forward with fewer unknowns.', 'mirrorcraft'),
  ),
  array(
    'title' => __('Production & Shipment', 'mirrorcraft'),
    'text'  => __('Manufacturing, inspection, packing, and shipment preparation stay aligned with the approved brief and delivery expectations.', 'mirrorcraft'),
  ),
);
?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero">
    <div class="shell page-hero-shell projects-page-hero">
      <div class="page-hero-copy projects-b2b-copy">
        <p class="eyebrow"><?php echo esc_html($section['eyebrow'] ?? __('Projects', 'mirrorcraft')); ?></p>
        <h1><?php echo esc_html($section['hero_title'] ?? __('Project mirror solutions for hospitality, residential, retail, and branded programs', 'mirrorcraft')); ?></h1>
        <p class="section-copy"><?php echo esc_html($section['hero_text'] ?? __('We support B2B buyers who need LED bathroom mirrors and mirror cabinets matched to real project needs, market positioning, and dependable delivery follow-through.', 'mirrorcraft')); ?></p>
        <div class="page-chip-row">
          <?php foreach ($hero_chips as $chip) : ?>
            <span class="page-chip"><?php echo esc_html($chip); ?></span>
          <?php endforeach; ?>
        </div>
        <div class="page-stat-grid projects-hero-stat-grid">
          <?php foreach ($hero_stats as $stat) : ?>
            <article class="stat-card">
              <strong class="stat-value"><?php echo esc_html($stat['value'] ?? ''); ?></strong>
              <span class="stat-label"><?php echo esc_html($stat['label'] ?? ''); ?></span>
            </article>
          <?php endforeach; ?>
        </div>
        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>"><?php echo esc_html($section['cta_button'] ?? __('Request a Quote', 'mirrorcraft')); ?></a>
          <a class="button button-outline" href="<?php echo esc_url($applications_link); ?>"><?php esc_html_e('View Applications', 'mirrorcraft'); ?></a>
        </div>
      </div>

      <div class="projects-hero-visual">
        <div class="projects-hero-image">
          <img src="<?php echo esc_url($hero_image); ?>" alt="<?php esc_attr_e('LED mirror project presentation', 'mirrorcraft'); ?>" loading="eager" decoding="async">
        </div>
        <article class="page-hero-panel page-hero-panel-dark projects-hero-overlay">
          <span class="card-kicker"><?php esc_html_e('Project Focus', 'mirrorcraft'); ?></span>
          <h2><?php esc_html_e('A mirror supplier that helps buyers match the product to the project, not just the price list', 'mirrorcraft'); ?></h2>
          <ul class="feature-list page-feature-list">
            <?php foreach ($support_points as $item) : ?>
              <li><?php echo esc_html($item); ?></li>
            <?php endforeach; ?>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell projects-overview-grid">
      <article class="info-card projects-summary-card">
        <p class="eyebrow"><?php esc_html_e('Project Categories', 'mirrorcraft'); ?></p>
        <h2><?php echo esc_html($section['focus_title'] ?? __('Typical project requirements buyers usually need covered', 'mirrorcraft')); ?></h2>
        <p><?php echo esc_html($section['focus_text'] ?? __('Different applications ask for different styling, installation, and packaging decisions. Our role is to match the mirror solution to the commercial use case, not just send a generic catalog.', 'mirrorcraft')); ?></p>
        <ul class="feature-list spec-list">
          <?php foreach ($overview_points as $item) : ?>
            <li><?php echo esc_html($item); ?></li>
          <?php endforeach; ?>
        </ul>
      </article>

      <aside class="page-aside-panel projects-needs-panel">
        <span class="card-kicker"><?php esc_html_e('What Buyers Usually Need', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('Projects tend to move faster when the product route, packaging logic, and shipment plan are clarified early', 'mirrorcraft'); ?></h3>
        <ul class="feature-list page-feature-list">
          <li><?php esc_html_e('Hospitality, apartment, and commercial projects often need different function priorities', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('Retail and private label buyers usually care more about assortment structure, styling, and customization fit', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('Senior living and healthcare related projects often need easier-use mirror configurations and clearer layout planning', 'mirrorcraft'); ?></li>
        </ul>
      </aside>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell">
      <div class="section-header">
        <div>
          <p class="eyebrow"><?php esc_html_e('Selected Projects', 'mirrorcraft'); ?></p>
          <h2><?php esc_html_e('Project routes commonly requested by B2B buyers', 'mirrorcraft'); ?></h2>
          <p class="section-copy"><?php esc_html_e('This page is designed to help buyers quickly recognize where our mirrors fit, what kinds of project requirements we usually support, and which route may suit their market best.', 'mirrorcraft'); ?></p>
        </div>
      </div>

      <div class="card-grid three-up projects-case-grid">
        <?php foreach ($project_routes as $route) : ?>
          <article class="info-card projects-case-card">
            <a class="projects-case-media" href="<?php echo esc_url($route['link']); ?>">
              <img src="<?php echo esc_url($route['image']); ?>" alt="<?php echo esc_attr($route['title']); ?>" loading="lazy" decoding="async">
            </a>
            <div class="projects-case-copy">
              <p class="card-kicker"><?php echo esc_html($route['eyebrow']); ?></p>
              <h3><a href="<?php echo esc_url($route['link']); ?>"><?php echo esc_html($route['title']); ?></a></h3>
              <p><?php echo esc_html($route['text']); ?></p>
              <div class="projects-case-tag-row">
                <?php foreach ($route['tags'] as $tag) : ?>
                  <span class="projects-case-tag"><?php echo esc_html($tag); ?></span>
                <?php endforeach; ?>
              </div>
              <a class="projects-case-link" href="<?php echo esc_url($route['link']); ?>"><?php esc_html_e('View application page', 'mirrorcraft'); ?></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section-tight section-alt">
    <div class="shell projects-support-shell">
      <article class="page-hero-panel page-hero-panel-dark projects-support-panel">
        <span class="card-kicker"><?php esc_html_e('Support for Different Project Needs', 'mirrorcraft'); ?></span>
        <h2><?php esc_html_e('We help turn rough project requirements into workable mirror specifications', 'mirrorcraft'); ?></h2>
        <p><?php esc_html_e('B2B project sourcing is easier when the supplier can translate application needs into clear product recommendations, practical feature combinations, and a more predictable order workflow.', 'mirrorcraft'); ?></p>
        <div class="projects-support-media">
          <img src="<?php echo esc_url($controls_image); ?>" alt="<?php esc_attr_e('Mirror function control interface', 'mirrorcraft'); ?>" loading="lazy" decoding="async">
        </div>
      </article>

      <div class="projects-support-grid">
        <?php foreach ($support_blocks as $block) : ?>
          <article class="info-card projects-support-card">
            <h3><?php echo esc_html($block['title']); ?></h3>
            <p><?php echo esc_html($block['text']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell">
      <div class="section-header">
        <div>
          <p class="eyebrow"><?php esc_html_e('Workflow', 'mirrorcraft'); ?></p>
          <h2><?php esc_html_e('A project process designed to reduce sourcing friction', 'mirrorcraft'); ?></h2>
          <p class="section-copy"><?php esc_html_e('The best project communication usually starts with a clearer brief, then moves through sampling, production, and shipment with the same requirement set in view.', 'mirrorcraft'); ?></p>
        </div>
      </div>

      <div class="card-grid four-up projects-process-grid">
        <?php foreach ($workflow_steps as $step) : ?>
          <article class="info-card projects-process-card">
            <h3><?php echo esc_html($step['title']); ?></h3>
            <p><?php echo esc_html($step['text']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell">
      <article class="page-hero-panel page-hero-panel-dark projects-cta-panel">
        <span class="card-kicker"><?php esc_html_e('Next Step', 'mirrorcraft'); ?></span>
        <h2><?php echo esc_html($section['cta_title'] ?? __('Discuss the mirror route that fits your project or market', 'mirrorcraft')); ?></h2>
        <p><?php echo esc_html($section['cta_text'] ?? __('Send your application type, quantity plan, and feature needs, and our team will recommend a suitable mirror or cabinet solution.', 'mirrorcraft')); ?></p>
        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>"><?php echo esc_html($section['cta_button'] ?? __('Request a Quote', 'mirrorcraft')); ?></a>
          <a class="button button-outline" href="<?php echo esc_url($products_link); ?>"><?php esc_html_e('Explore Products', 'mirrorcraft'); ?></a>
        </div>
      </article>
    </div>
  </section>
</main>
<?php get_footer(); ?>

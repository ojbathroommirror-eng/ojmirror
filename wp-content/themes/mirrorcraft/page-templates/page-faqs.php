<?php
/*
Template Name: FAQs Page
*/
get_header();

$contact_link = mirrorcraft_link_by_slug('contact', '/contact');
$products_link = mirrorcraft_link_by_slug('products', '/products');
$catalogue_link = mirrorcraft_link_by_slug('about/download-catalogue', '/about/download-catalogue');

$faq_sections = array(
  array(
    'slug'        => 'product-features',
    'eyebrow'     => __('Product & Features', 'mirrorcraft'),
    'title'       => __('Questions about mirror types, lighting, and practical functions', 'mirrorcraft'),
    'description' => __('Buyers often begin by checking whether the mirror style, lighting route, and function set actually match their market, project, or channel.', 'mirrorcraft'),
    'items'       => array(
      array(
        'question' => __('What types of LED mirrors do you manufacture?', 'mirrorcraft'),
        'answer'   => __('We focus on LED bathroom mirrors, mirror cabinets, vanity mirrors, makeup mirrors, and custom mirror programs for wholesale, retail, and project supply.', 'mirrorcraft'),
      ),
      array(
        'question' => __('Can I choose front-lit, backlit, or framed styles?', 'mirrorcraft'),
        'answer'   => __('Yes. Product direction can be matched to framed, frameless, front-lit, backlit, or mixed-lighting styles depending on the target market and use environment.', 'mirrorcraft'),
      ),
      array(
        'question' => __('Do you offer anti-fog, dimming, and touch functions?', 'mirrorcraft'),
        'answer'   => __('Yes. Anti-fog, dimming, touch switch, color temperature adjustment, sensor options, Bluetooth, and other practical functions can be discussed according to the mirror program.', 'mirrorcraft'),
      ),
    ),
  ),
  array(
    'slug'        => 'customization',
    'eyebrow'     => __('Customization', 'mirrorcraft'),
    'title'       => __('Questions buyers ask before starting OEM or ODM development', 'mirrorcraft'),
    'description' => __('This section helps customers confirm how flexible the mirror program can be before they move into sampling, branding, or packaging decisions.', 'mirrorcraft'),
    'items'       => array(
      array(
        'question' => __('Can you customize size, shape, and function for different buyers?', 'mirrorcraft'),
        'answer'   => __('Yes. We support custom size, shape, lighting layout, structure, and selected feature combinations for wholesale, OEM, ODM, and project inquiries.', 'mirrorcraft'),
      ),
      array(
        'question' => __('Can you support logo, packaging, and private label requirements?', 'mirrorcraft'),
        'answer'   => __('Yes. We can align logo application, carton presentation, labels, and packaging structure with different branding and market needs.', 'mirrorcraft'),
      ),
      array(
        'question' => __('Can you help if we only have an idea and not a full specification yet?', 'mirrorcraft'),
        'answer'   => __('Yes. Many buyers start with a target style, price level, or market application. We can help narrow size, feature, and packaging direction before a sample or quotation is prepared.', 'mirrorcraft'),
      ),
    ),
  ),
  array(
    'slug'        => 'orders-moq',
    'eyebrow'     => __('Order Planning', 'mirrorcraft'),
    'title'       => __('Questions about MOQ, sampling, and quotation preparation', 'mirrorcraft'),
    'description' => __('A clearer inquiry usually leads to faster quoting, better product matching, and less back-and-forth during the early stage.', 'mirrorcraft'),
    'items'       => array(
      array(
        'question' => __('What is your MOQ for wholesale or custom orders?', 'mirrorcraft'),
        'answer'   => __('MOQ depends on the product type, feature complexity, and packaging route. The best way to confirm it is to share the product direction and quantity target first.', 'mirrorcraft'),
      ),
      array(
        'question' => __('Can I request a sample before placing a bulk order?', 'mirrorcraft'),
        'answer'   => __('Yes. Samples are often the most practical step when buyers need to confirm styling, lighting performance, structure, and packaging direction before mass production.', 'mirrorcraft'),
      ),
      array(
        'question' => __('What information should I send for a faster quotation?', 'mirrorcraft'),
        'answer'   => __('Please share the mirror type, size, quantity, target market, required functions, packaging expectations, and any branding or project notes. That usually helps us reply more efficiently.', 'mirrorcraft'),
      ),
    ),
  ),
  array(
    'slug'        => 'quality-certification',
    'eyebrow'     => __('Quality & Certification', 'mirrorcraft'),
    'title'       => __('Questions about product checks, compliance, and market requirements', 'mirrorcraft'),
    'description' => __('B2B customers usually need confidence that the product route is practical, repeatable, and suitable for their market or project requirement.', 'mirrorcraft'),
    'items'       => array(
      array(
        'question' => __('How do you control product quality?', 'mirrorcraft'),
        'answer'   => __('Quality control stays connected to material review, production follow-up, functional checking, appearance inspection, and final packing review before shipment.', 'mirrorcraft'),
      ),
      array(
        'question' => __('Can you support certification-related requirements?', 'mirrorcraft'),
        'answer'   => __('We can discuss certification direction according to the market and product route. Project and retail buyers often confirm this early so the mirror configuration can be aligned accordingly.', 'mirrorcraft'),
      ),
      array(
        'question' => __('Are your mirrors suitable for humid bathroom environments?', 'mirrorcraft'),
        'answer'   => __('Our bathroom-oriented mirror programs are developed for humid-use scenarios, with feature and structure recommendations confirmed according to the chosen model and application.', 'mirrorcraft'),
      ),
    ),
  ),
  array(
    'slug'        => 'delivery-export',
    'eyebrow'     => __('Production & Delivery', 'mirrorcraft'),
    'title'       => __('Questions about lead time, packing, and export coordination', 'mirrorcraft'),
    'description' => __('This section helps buyers understand how we usually move from sample confirmation to mass production and shipment planning.', 'mirrorcraft'),
    'items'       => array(
      array(
        'question' => __('What is the production lead time?', 'mirrorcraft'),
        'answer'   => __('Lead time depends on the product type, order size, and customization complexity. We usually confirm timing after the specification route and sample stage are clear.', 'mirrorcraft'),
      ),
      array(
        'question' => __('Can you support export packaging for wholesale and project orders?', 'mirrorcraft'),
        'answer'   => __('Yes. Packaging can be aligned to export handling, project delivery, and branding needs so customers have a cleaner route from production to shipment.', 'mirrorcraft'),
      ),
      array(
        'question' => __('Do you support repeat orders and long-term supply programs?', 'mirrorcraft'),
        'answer'   => __('Yes. Many buyers work with us on repeat product directions after the first route is confirmed, especially for wholesale, OEM, and ongoing project supply.', 'mirrorcraft'),
      ),
    ),
  ),
  array(
    'slug'        => 'cooperation-support',
    'eyebrow'     => __('Support & Cooperation', 'mirrorcraft'),
    'title'       => __('Questions about communication, after-sales support, and long-term cooperation', 'mirrorcraft'),
    'description' => __('For B2B customers, the working process matters almost as much as the product. These questions usually come up before a buyer commits to a supplier route.', 'mirrorcraft'),
    'items'       => array(
      array(
        'question' => __('Do you support wholesalers, brand owners, and project buyers?', 'mirrorcraft'),
        'answer'   => __('Yes. We work with wholesalers, retailers, importers, private label brands, hospitality buyers, and project-oriented customers who need a dependable mirror supply route.', 'mirrorcraft'),
      ),
      array(
        'question' => __('How quickly can your team reply to an inquiry?', 'mirrorcraft'),
        'answer'   => __('A clearer inquiry usually receives a faster and more practical reply. Product type, quantity, and feature direction help us narrow the right recommendation sooner.', 'mirrorcraft'),
      ),
      array(
        'question' => __('Can we discuss a long-term OEM or project cooperation plan?', 'mirrorcraft'),
        'answer'   => __('Yes. We are open to discussing longer-term supply, category planning, OEM / ODM development, and project-based cooperation when the product route and business model are clear.', 'mirrorcraft'),
      ),
    ),
  ),
);
?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero">
    <div class="shell page-hero-shell">
      <div class="page-hero-copy">
        <p class="eyebrow"><?php esc_html_e('FAQs', 'mirrorcraft'); ?></p>
        <h1><?php esc_html_e('FAQ for wholesale, OEM, and project mirror inquiries', 'mirrorcraft'); ?></h1>
        <p class="section-copy"><?php esc_html_e('Use this page to review the questions buyers usually ask before they confirm mirror type, customization route, order planning, and quotation details.', 'mirrorcraft'); ?></p>
        <div class="page-chip-row">
          <span class="page-chip"><?php esc_html_e('Product Fit', 'mirrorcraft'); ?></span>
          <span class="page-chip"><?php esc_html_e('Customization', 'mirrorcraft'); ?></span>
          <span class="page-chip"><?php esc_html_e('MOQ & Samples', 'mirrorcraft'); ?></span>
          <span class="page-chip"><?php esc_html_e('Lead Time', 'mirrorcraft'); ?></span>
          <span class="page-chip"><?php esc_html_e('OEM / ODM', 'mirrorcraft'); ?></span>
        </div>
        <div class="button-row">
          <a class="button button-primary" href="#faq-directory"><?php esc_html_e('Browse FAQ Topics', 'mirrorcraft'); ?></a>
          <a class="button button-outline" href="<?php echo esc_url($contact_link); ?>"><?php esc_html_e('Request a Quote', 'mirrorcraft'); ?></a>
        </div>
      </div>

      <aside class="page-hero-panel page-hero-panel-dark">
        <span class="card-kicker"><?php esc_html_e('Why This Page Helps', 'mirrorcraft'); ?></span>
        <h2><?php esc_html_e('The right questions usually lead to a faster quotation and a cleaner sourcing route', 'mirrorcraft'); ?></h2>
        <ul class="feature-list page-feature-list">
          <li><?php esc_html_e('Understand which product and function details matter first', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('Prepare a more complete inquiry before discussing OEM or project supply', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('Reduce unnecessary back-and-forth during quotation and sample review', 'mirrorcraft'); ?></li>
        </ul>
        <div class="contact-meta faq-contact-meta">
          <span><?php esc_html_e('Reply within 24 hours', 'mirrorcraft'); ?></span>
          <span><?php esc_html_e('OEM / ODM support', 'mirrorcraft'); ?></span>
          <span><?php esc_html_e('Export experience', 'mirrorcraft'); ?></span>
        </div>
      </aside>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell split-grid faq-directory-layout" id="faq-directory">
      <article class="info-card faq-directory-card">
        <p class="eyebrow"><?php esc_html_e('Table of Contents', 'mirrorcraft'); ?></p>
        <h2><?php esc_html_e('Find the question type that matches your inquiry', 'mirrorcraft'); ?></h2>
        <p class="section-copy"><?php esc_html_e('This structure helps B2B buyers jump directly to the part that matters most, whether they are checking product fit, customization, MOQ, quality, or delivery.', 'mirrorcraft'); ?></p>

        <div class="faq-directory-grid">
          <?php foreach ($faq_sections as $index => $section) : ?>
            <a class="faq-directory-link" href="#faq-<?php echo esc_attr($section['slug']); ?>">
              <span class="faq-directory-index"><?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></span>
              <span class="faq-directory-copy">
                <strong><?php echo esc_html($section['eyebrow']); ?></strong>
                <span><?php echo esc_html($section['title']); ?></span>
              </span>
            </a>
          <?php endforeach; ?>
        </div>
      </article>

      <aside class="page-aside-panel faq-directory-aside">
        <span class="card-kicker"><?php esc_html_e('Useful to Prepare', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('A stronger inquiry usually includes these details', 'mirrorcraft'); ?></h3>
        <ul class="feature-list page-feature-list">
          <li><?php esc_html_e('Product type and target application', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('Required size, quantity, and feature direction', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('Branding, packaging, or project-related requirements', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('Target market, certification direction, or delivery timing', 'mirrorcraft'); ?></li>
        </ul>
        <div class="button-row">
          <a class="button button-outline" href="<?php echo esc_url($catalogue_link); ?>"><?php esc_html_e('Download Catalogue', 'mirrorcraft'); ?></a>
        </div>
      </aside>
    </div>
  </section>

  <section class="section section-tight section-alt">
    <div class="shell faq-section-stack">
      <?php foreach ($faq_sections as $section_index => $section) : ?>
        <article class="info-card faq-section-card" id="faq-<?php echo esc_attr($section['slug']); ?>">
          <div class="section-header faq-section-header">
            <div>
              <p class="eyebrow"><?php echo esc_html($section['eyebrow']); ?></p>
              <h2><?php echo esc_html($section['title']); ?></h2>
              <p class="section-copy"><?php echo esc_html($section['description']); ?></p>
            </div>
            <span class="faq-section-number"><?php echo esc_html(str_pad((string) ($section_index + 1), 2, '0', STR_PAD_LEFT)); ?></span>
          </div>

          <div class="faq-list faq-list-rich">
            <?php foreach ($section['items'] as $item_index => $item) : ?>
              <details class="faq-item">
                <summary>
                  <span class="faq-question-number"><?php echo esc_html(str_pad((string) ($item_index + 1), 2, '0', STR_PAD_LEFT)); ?></span>
                  <span class="faq-question-text"><?php echo esc_html($item['question'] ?? ''); ?></span>
                </summary>
                <div class="faq-answer">
                  <p><?php echo esc_html($item['answer'] ?? ''); ?></p>
                </div>
              </details>
            <?php endforeach; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section section-tight">
    <div class="shell split-grid page-content-split">
      <article class="page-hero-panel page-hero-panel-dark about-cta-panel">
        <span class="card-kicker"><?php esc_html_e('Need a direct answer?', 'mirrorcraft'); ?></span>
        <h2><?php esc_html_e('Still comparing options? Send your inquiry and we will help narrow the right mirror route', 'mirrorcraft'); ?></h2>
        <p><?php esc_html_e('Share the product type, required size, quantity, feature direction, and target market, and our team can reply with a more focused recommendation.', 'mirrorcraft'); ?></p>
        <div class="button-row">
          <a class="button button-primary" href="<?php echo esc_url($contact_link); ?>"><?php esc_html_e('Request a Quote', 'mirrorcraft'); ?></a>
          <a class="button button-outline" href="<?php echo esc_url($products_link); ?>"><?php esc_html_e('Explore Products', 'mirrorcraft'); ?></a>
        </div>
      </article>

      <aside class="page-aside-panel">
        <span class="card-kicker"><?php esc_html_e('Typical Support', 'mirrorcraft'); ?></span>
        <h3><?php esc_html_e('What our team can usually help clarify', 'mirrorcraft'); ?></h3>
        <ul class="feature-list page-feature-list">
          <li><?php esc_html_e('Which mirror type fits the target channel or project best', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('How to align size, features, and packaging with the inquiry', 'mirrorcraft'); ?></li>
          <li><?php esc_html_e('How to move from product discussion to sample and quotation', 'mirrorcraft'); ?></li>
        </ul>
      </aside>
    </div>
  </section>
</main>
<?php get_footer(); ?>

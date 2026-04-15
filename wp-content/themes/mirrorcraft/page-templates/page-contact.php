<?php
/*
Template Name: Contact Page
*/
$contact_form_state = mirrorcraft_get_contact_form_state('page');
get_header();

$product_interest_options = mirrorcraft_get_inquiry_product_interest_options();
$project_type_options = mirrorcraft_get_inquiry_project_type_options();

$contact_email = mirrorcraft_get_contact_email();
$contact_email_display = $contact_email;
$contact_phone = mirrorcraft_get_contact_phone();
$contact_phone_href = mirrorcraft_get_contact_phone_href();
$whatsapp_number = mirrorcraft_get_whatsapp_number();
$whatsapp_link = mirrorcraft_get_whatsapp_link();
$contact_address = mirrorcraft_get_contact_address();
$business_hours = (string) mirrorcraft_get_option_field('contact_business_hours', __('Mon–Sat, 9:00 AM – 6:00 PM', 'mirrorcraft'));

$contact_tags = array(
  __('Wholesale', 'mirrorcraft'),
  __('OEM / ODM', 'mirrorcraft'),
  __('Project Supply', 'mirrorcraft'),
  __('Customization Support', 'mirrorcraft'),
);

$contact_methods = array(
  array(
    'label' => __('Email', 'mirrorcraft'),
    'value' => $contact_email_display,
    'href'  => 'mailto:' . $contact_email,
  ),
  array(
    'label' => __('WhatsApp', 'mirrorcraft'),
    'value' => $contact_phone,
    'href'  => $whatsapp_link,
  ),
  array(
    'label' => __('Phone', 'mirrorcraft'),
    'value' => $contact_phone,
    'href'  => $contact_phone_href !== '' ? 'tel:' . $contact_phone_href : '',
  ),
  array(
    'label' => __('Address', 'mirrorcraft'),
    'value' => $contact_address,
    'href'  => '',
  ),
  array(
    'label' => __('Business Hours', 'mirrorcraft'),
    'value' => $business_hours,
    'href'  => '',
  ),
);

$support_points = array(
  __('Reply support for wholesale, OEM, and project sourcing inquiries', 'mirrorcraft'),
  __('Product recommendations based on size, function, and market needs', 'mirrorcraft'),
  __('OEM / ODM guidance for branding, packaging, and feature selection', 'mirrorcraft'),
  __('Practical export follow-up for global B2B buyers', 'mirrorcraft'),
);

$message_help_points = array(
  __('Required product type or preferred mirror category', 'mirrorcraft'),
  __('Approximate size, quantity, and target market', 'mirrorcraft'),
  __('Function needs such as anti-fog, dimming, or cabinet layout', 'mirrorcraft'),
  __('Certification, packaging, or delivery expectations', 'mirrorcraft'),
);
?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="section section-tight">
    <div class="shell contact-page-intro">
      <div class="contact-page-intro-copy">
        <p class="eyebrow"><?php esc_html_e('Contact Information', 'mirrorcraft'); ?></p>
        <h1><?php esc_html_e('Get in Touch for Wholesale, OEM, and Project Inquiries', 'mirrorcraft'); ?></h1>
        <p class="section-copy"><?php esc_html_e('Tell us your product requirements and our team will respond with the right mirror recommendation, customization guidance, and quotation details.', 'mirrorcraft'); ?></p>
        <div class="page-chip-row">
          <?php foreach ($contact_tags as $tag) : ?>
            <span class="page-chip"><?php echo esc_html($tag); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="shell contact-form-shell">
      <div class="contact-form-layout">
        <article id="contact-form" class="entry-card entry-card-rich contact-form-card">
          <div class="contact-form-heading">
            <p class="eyebrow"><?php esc_html_e('Inquiry Form', 'mirrorcraft'); ?></p>
            <h2><?php esc_html_e('Send Inquiry to Our Sales Team', 'mirrorcraft'); ?></h2>
            <p class="section-copy"><?php esc_html_e('Please share your product requirements, project type, and target market. The clearer the inquiry, the faster we can recommend the right solution.', 'mirrorcraft'); ?></p>
          </div>

          <?php if (!empty($contact_form_state['message'])) : ?>
            <div class="contact-form-alert contact-form-alert-<?php echo esc_attr($contact_form_state['status'] ?: 'info'); ?>" role="status" aria-live="polite">
              <?php echo esc_html($contact_form_state['message']); ?>
            </div>
          <?php endif; ?>

          <form class="contact-form" data-contact-form method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="mirrorcraft_submit_inquiry">
            <input type="hidden" name="redirect_to" value="<?php echo esc_url(get_permalink()); ?>">
            <?php wp_nonce_field('mirrorcraft_submit_inquiry', 'mirrorcraft_inquiry_nonce'); ?>

            <div class="contact-form-honeypot" aria-hidden="true">
              <label for="contact-website"><?php esc_html_e('Website', 'mirrorcraft'); ?></label>
              <input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="contact-form-grid">
              <?php
              $name_error = mirrorcraft_contact_form_error($contact_form_state, 'name');
              $email_error = mirrorcraft_contact_form_error($contact_form_state, 'email');
              $attachment_error = mirrorcraft_contact_form_error($contact_form_state, 'attachment');
              $message_error = mirrorcraft_contact_form_error($contact_form_state, 'message');
              ?>
              <div class="contact-form-group">
                <label for="contact-name"><?php esc_html_e('Full Name', 'mirrorcraft'); ?> <span class="field-required">*</span></label>
                <input
                  id="contact-name"
                  class="contact-form-input<?php echo $name_error ? ' is-error' : ''; ?>"
                  type="text"
                  name="contact_name"
                  value="<?php echo esc_attr(mirrorcraft_contact_form_value($contact_form_state, 'name')); ?>"
                  autocomplete="name"
                  required
                  aria-required="true"
                  aria-invalid="<?php echo $name_error ? 'true' : 'false'; ?>"
                  <?php if ($name_error) : ?>aria-describedby="contact-name-error"<?php endif; ?>
                >
                <?php if ($name_error) : ?>
                  <p id="contact-name-error" class="contact-form-error"><?php echo esc_html($name_error); ?></p>
                <?php endif; ?>
              </div>

              <div class="contact-form-group">
                <label for="contact-company"><?php esc_html_e('Company Name', 'mirrorcraft'); ?></label>
                <input
                  id="contact-company"
                  class="contact-form-input"
                  type="text"
                  name="contact_company"
                  value="<?php echo esc_attr(mirrorcraft_contact_form_value($contact_form_state, 'company')); ?>"
                  autocomplete="organization"
                >
              </div>

              <div class="contact-form-group">
                <label for="contact-email"><?php esc_html_e('Email Address', 'mirrorcraft'); ?> <span class="field-required">*</span></label>
                <input
                  id="contact-email"
                  class="contact-form-input<?php echo $email_error ? ' is-error' : ''; ?>"
                  type="email"
                  name="contact_email"
                  value="<?php echo esc_attr(mirrorcraft_contact_form_value($contact_form_state, 'email')); ?>"
                  autocomplete="email"
                  required
                  aria-required="true"
                  aria-invalid="<?php echo $email_error ? 'true' : 'false'; ?>"
                  <?php if ($email_error) : ?>aria-describedby="contact-email-error"<?php endif; ?>
                >
                <?php if ($email_error) : ?>
                  <p id="contact-email-error" class="contact-form-error"><?php echo esc_html($email_error); ?></p>
                <?php endif; ?>
              </div>

              <div class="contact-form-group">
                <label for="contact-country"><?php esc_html_e('Country', 'mirrorcraft'); ?></label>
                <input
                  id="contact-country"
                  class="contact-form-input"
                  type="text"
                  name="contact_country"
                  value="<?php echo esc_attr(mirrorcraft_contact_form_value($contact_form_state, 'country')); ?>"
                  autocomplete="country-name"
                >
              </div>

              <div class="contact-form-group">
                <label for="contact-product-interest"><?php esc_html_e('Product Interest', 'mirrorcraft'); ?></label>
                <select id="contact-product-interest" class="contact-form-select" name="contact_product_interest">
                  <option value=""><?php esc_html_e('Select a product type', 'mirrorcraft'); ?></option>
                  <?php foreach ($product_interest_options as $option) : ?>
                    <option value="<?php echo esc_attr($option); ?>" <?php selected(mirrorcraft_contact_form_value($contact_form_state, 'product_interest'), $option); ?>><?php echo esc_html($option); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="contact-form-group">
                <label for="contact-project-type"><?php esc_html_e('Project Type', 'mirrorcraft'); ?></label>
                <select id="contact-project-type" class="contact-form-select" name="contact_project_type">
                  <option value=""><?php esc_html_e('Select a project type', 'mirrorcraft'); ?></option>
                  <?php foreach ($project_type_options as $option) : ?>
                    <option value="<?php echo esc_attr($option); ?>" <?php selected(mirrorcraft_contact_form_value($contact_form_state, 'project_type'), $option); ?>><?php echo esc_html($option); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="contact-form-group contact-form-group-full">
                <label for="contact-message"><?php esc_html_e('Message', 'mirrorcraft'); ?> <span class="field-required">*</span></label>
                <textarea
                  id="contact-message"
                  class="contact-form-textarea<?php echo $message_error ? ' is-error' : ''; ?>"
                  name="contact_message"
                  rows="8"
                  required
                  aria-required="true"
                  aria-invalid="<?php echo $message_error ? 'true' : 'false'; ?>"
                  placeholder="<?php esc_attr_e('Please tell us your required product type, size, quantity, features, certification needs, and target market.', 'mirrorcraft'); ?>"
                  <?php if ($message_error) : ?>aria-describedby="contact-message-error"<?php endif; ?>
                ><?php echo esc_textarea(mirrorcraft_contact_form_value($contact_form_state, 'message')); ?></textarea>
                <p class="contact-form-help"><?php esc_html_e('This helps us provide more accurate product recommendations, customization advice, and quotation details.', 'mirrorcraft'); ?></p>
                <?php if ($message_error) : ?>
                  <p id="contact-message-error" class="contact-form-error"><?php echo esc_html($message_error); ?></p>
                <?php endif; ?>
              </div>

              <div class="contact-form-group contact-form-group-full">
                <label for="contact-attachment"><?php esc_html_e('Reference File', 'mirrorcraft'); ?></label>
                <div class="contact-file-picker<?php echo $attachment_error ? ' is-error' : ''; ?>" data-file-picker>
                  <label class="contact-file-trigger" for="contact-attachment"><?php esc_html_e('Choose File', 'mirrorcraft'); ?></label>
                  <span class="contact-file-name" data-file-name><?php esc_html_e('No file selected', 'mirrorcraft'); ?></span>
                  <input
                    id="contact-attachment"
                    class="contact-form-file-input"
                    type="file"
                    name="contact_attachment"
                    accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx"
                    data-file-input
                    data-empty-label="<?php echo esc_attr__('No file selected', 'mirrorcraft'); ?>"
                    aria-invalid="<?php echo $attachment_error ? 'true' : 'false'; ?>"
                    <?php if ($attachment_error) : ?>aria-describedby="contact-attachment-error"<?php endif; ?>
                  >
                </div>
                <p class="contact-form-help"><?php esc_html_e('Optional. Upload a product reference, drawing, spec sheet, or packaging file. Max 8MB.', 'mirrorcraft'); ?></p>
                <?php if ($attachment_error) : ?>
                  <p id="contact-attachment-error" class="contact-form-error"><?php echo esc_html($attachment_error); ?></p>
                <?php endif; ?>
              </div>
            </div>

            <div class="contact-form-actions">
              <button class="button button-primary contact-form-submit" type="submit">
                <span data-submit-label data-submitting-label="<?php esc_attr_e('Sending...', 'mirrorcraft'); ?>"><?php esc_html_e('Send Inquiry', 'mirrorcraft'); ?></span>
              </button>
            </div>
          </form>
        </article>

        <aside class="contact-side-stack">
          <article class="info-card contact-note-card">
            <p class="eyebrow"><?php esc_html_e('Why Contact Us', 'mirrorcraft'); ?></p>
            <h3><?php esc_html_e('Professional support for wholesalers, brands, and project buyers', 'mirrorcraft'); ?></h3>
            <ul class="feature-list spec-list">
              <?php foreach ($support_points as $item) : ?>
                <li><?php echo esc_html($item); ?></li>
              <?php endforeach; ?>
            </ul>
          </article>

          <article class="info-card contact-trust-card">
            <p class="eyebrow"><?php esc_html_e('What to Include', 'mirrorcraft'); ?></p>
            <h3><?php esc_html_e('A clearer inquiry helps us respond faster', 'mirrorcraft'); ?></h3>
            <ul class="feature-list spec-list">
              <?php foreach ($message_help_points as $item) : ?>
                <li><?php echo esc_html($item); ?></li>
              <?php endforeach; ?>
            </ul>
          </article>
        </aside>
      </div>
      <article class="page-hero-panel page-hero-panel-dark contact-support-panel contact-support-panel-full contact-reachout-panel">
        <span class="card-kicker"><?php esc_html_e('Get in Touch', 'mirrorcraft'); ?></span>
        <h2><?php esc_html_e('Reach our team through the channel that works best for your business', 'mirrorcraft'); ?></h2>
        <div class="contact-quick-list">
          <?php foreach ($contact_methods as $item) : ?>
            <div class="contact-quick-item">
              <span class="contact-quick-label"><?php echo esc_html($item['label']); ?></span>
              <?php if (!empty($item['href'])) : ?>
                <a class="contact-quick-value" href="<?php echo esc_url($item['href']); ?>"><?php echo esc_html($item['value']); ?></a>
              <?php else : ?>
                <span class="contact-quick-value"><?php echo esc_html($item['value']); ?></span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </article>
    </div>
  </section>
</main>
<?php get_footer(); ?>

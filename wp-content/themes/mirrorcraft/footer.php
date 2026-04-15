<?php
$footer_email = mirrorcraft_get_contact_email();
$footer_phone = mirrorcraft_get_contact_phone();
$footer_phone_href = mirrorcraft_get_contact_phone_href();
$footer_whatsapp_link = mirrorcraft_get_whatsapp_link();
$has_whatsapp_number = mirrorcraft_has_whatsapp_number();
$brand_name = get_bloginfo('name') ?: 'OJMIRROR';
$footer_blurb = mirrorcraft_get_option_field(
  'footer_blurb',
  'OJMIRROR specializes in LED mirrors, vanity mirrors, and mirrored medicine cabinets for hospitality, residential, and custom OEM projects.'
);
$contact_link = mirrorcraft_link_by_slug('contact', '/contact');
$products_link = mirrorcraft_link_by_slug('products', '/products');
$applications_link = mirrorcraft_link_by_slug('applications', '/applications');
$about_link = mirrorcraft_link_by_slug('about', '/about');
$blog_link = mirrorcraft_link_by_slug('blog', '/blog');
$projects_link = mirrorcraft_get_about_section_page_link('projects');
$download_catalogue_link = mirrorcraft_get_about_section_page_link('download-catalogue');
$faq_link = home_url('/#faq');
$custom_link = home_url('/#customization-services');
$request_quote_link = $contact_link . '#contact-form';
$current_request_uri = isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '/';
$current_request_url = esc_url_raw(remove_query_arg(array('inquiry_token'), home_url($current_request_uri)));
$modal_form_state = mirrorcraft_get_contact_form_state('modal');
$modal_name_error = mirrorcraft_contact_form_error($modal_form_state, 'name');
$modal_email_error = mirrorcraft_contact_form_error($modal_form_state, 'email');
$modal_message_error = mirrorcraft_contact_form_error($modal_form_state, 'message');
$modal_has_feedback = !empty($modal_form_state['status']) || !empty($modal_form_state['message']);

if (stripos($brand_name, 'ojmirror') !== false) {
  $brand_name = 'OJMIRROR';
}

$footer_columns = array(
  array(
    'title' => __('Products', 'mirrorcraft'),
    'links' => array(
      array('label' => __('Bathroom Mirrors', 'mirrorcraft'), 'url' => $products_link),
      array('label' => __('Medicine Cabinets', 'mirrorcraft'), 'url' => $products_link),
      array('label' => __('Decorative Mirrors', 'mirrorcraft'), 'url' => $products_link),
      array('label' => __('Makeup Mirrors', 'mirrorcraft'), 'url' => $products_link),
      array('label' => __('Full Length Mirrors', 'mirrorcraft'), 'url' => $products_link),
      array('label' => __('Custom LED Mirrors', 'mirrorcraft'), 'url' => $products_link),
    ),
  ),
  array(
    'title' => __('Markets', 'mirrorcraft'),
    'links' => array(
      array('label' => __('Hospitality', 'mirrorcraft'), 'url' => $applications_link),
      array('label' => __('Commercial', 'mirrorcraft'), 'url' => $applications_link),
      array('label' => __('Residential', 'mirrorcraft'), 'url' => $applications_link),
      array('label' => __('Senior Living', 'mirrorcraft'), 'url' => $applications_link),
      array('label' => __('Retail Furniture', 'mirrorcraft'), 'url' => $applications_link),
      array('label' => __('Salon', 'mirrorcraft'), 'url' => $applications_link),
      array('label' => __('Healthcare', 'mirrorcraft'), 'url' => $applications_link),
    ),
  ),
  array(
    'title' => __('Company', 'mirrorcraft'),
    'links' => array(
      array('label' => __('About OJMIRROR', 'mirrorcraft'), 'url' => $about_link),
      array('label' => __('Projects & Clients', 'mirrorcraft'), 'url' => $projects_link),
      array('label' => __('Download Catalogue', 'mirrorcraft'), 'url' => $download_catalogue_link),
      array('label' => __('Blog', 'mirrorcraft'), 'url' => $blog_link),
      array('label' => __('OEM / ODM Support', 'mirrorcraft'), 'url' => $custom_link),
    ),
  ),
  array(
    'title' => __('Support', 'mirrorcraft'),
    'links' => array(
      array('label' => __('Contact Us', 'mirrorcraft'), 'url' => $contact_link),
      array('label' => __('Custom LED Mirrors', 'mirrorcraft'), 'url' => $request_quote_link),
      array('label' => __('Custom Design', 'mirrorcraft'), 'url' => $custom_link),
      array('label' => __('FAQs', 'mirrorcraft'), 'url' => $faq_link),
      array('label' => __('Request a Quote', 'mirrorcraft'), 'url' => $request_quote_link),
    ),
  ),
);

$social_fallback_link = $contact_link;
$footer_socials = array(
  array('key' => 'youtube', 'label' => 'YouTube', 'url' => mirrorcraft_get_option_field('social_youtube_url', $social_fallback_link)),
  array('key' => 'facebook', 'label' => 'Facebook', 'url' => mirrorcraft_get_option_field('social_facebook_url', $social_fallback_link)),
  array('key' => 'twitter', 'label' => 'X', 'url' => mirrorcraft_get_option_field('social_twitter_url', $social_fallback_link)),
  array('key' => 'instagram', 'label' => 'Instagram', 'url' => mirrorcraft_get_option_field('social_instagram_url', $social_fallback_link)),
  array('key' => 'pinterest', 'label' => 'Pinterest', 'url' => mirrorcraft_get_option_field('social_pinterest_url', $social_fallback_link)),
  array('key' => 'linkedin', 'label' => 'LinkedIn', 'url' => mirrorcraft_get_option_field('social_linkedin_url', $social_fallback_link)),
  array('key' => 'tiktok', 'label' => 'TikTok', 'url' => mirrorcraft_get_option_field('social_tiktok_url', $social_fallback_link)),
);

$render_footer_icon = static function($icon) {
  switch ($icon) {
    case 'mail':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 5.25h18a1.5 1.5 0 0 1 1.5 1.5v10.5a1.5 1.5 0 0 1-1.5 1.5H3a1.5 1.5 0 0 1-1.5-1.5V6.75A1.5 1.5 0 0 1 3 5.25Zm17.2 2.08H3.8L12 13.28l8.2-5.95ZM3 17.25h18V8.76l-8.56 6.21a.75.75 0 0 1-.88 0L3 8.76v8.49Z"/></svg>';
    case 'chat':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2.25c-5.38 0-9.75 3.94-9.75 8.79 0 2.62 1.27 5 3.45 6.63l-.94 3.65a.75.75 0 0 0 .92.91l4.1-1.12c.71.17 1.46.26 2.22.26 5.38 0 9.75-3.94 9.75-8.78 0-4.85-4.37-8.8-9.75-8.8Zm0 16.62c-.77 0-1.53-.11-2.24-.33a.75.75 0 0 0-.42-.01l-2.58.7.58-2.25a.75.75 0 0 0-.29-.79c-2.07-1.44-3.3-3.48-3.3-5.45 0-4.02 3.7-7.29 8.25-7.29s8.25 3.27 8.25 7.29-3.7 7.28-8.25 7.28Z"/></svg>';
    case 'youtube':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M21.58 7.19a2.91 2.91 0 0 0-2.05-2.06C17.72 4.63 12 4.63 12 4.63s-5.72 0-7.53.5A2.91 2.91 0 0 0 2.42 7.2c-.49 1.8-.49 5.55-.49 5.55s0 3.75.5 5.56a2.91 2.91 0 0 0 2.04 2.05c1.81.49 7.53.49 7.53.49s5.72 0 7.53-.49a2.91 2.91 0 0 0 2.05-2.05c.49-1.81.49-5.56.49-5.56s0-3.75-.49-5.56ZM9.92 15.5V9.99l4.77 2.76-4.77 2.75Z"/></svg>';
    case 'facebook':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.25 21v-7.17h2.42l.36-2.79h-2.78V9.25c0-.8.22-1.35 1.38-1.35h1.47V5.41c-.25-.03-1.13-.11-2.15-.11-2.13 0-3.59 1.3-3.59 3.69v2.05H8.25v2.79h2.41V21h2.59Z"/></svg>';
    case 'twitter':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="m18.91 3.75-5.13 5.86 6.03 7.89h-4.71l-3.67-4.76-4.17 4.76H4.55l5.49-6.27-5.79-7.48h4.84l3.39 4.39 3.84-4.39h2.59Z"/></svg>';
    case 'instagram':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7.5 2.25h9A5.26 5.26 0 0 1 21.75 7.5v9a5.26 5.26 0 0 1-5.25 5.25h-9A5.26 5.26 0 0 1 2.25 16.5v-9A5.26 5.26 0 0 1 7.5 2.25Zm0 1.5A3.76 3.76 0 0 0 3.75 7.5v9A3.76 3.76 0 0 0 7.5 20.25h9a3.76 3.76 0 0 0 3.75-3.75v-9A3.76 3.76 0 0 0 16.5 3.75h-9Zm9.38 1.12a1.13 1.13 0 1 1 0 2.26 1.13 1.13 0 0 1 0-2.26ZM12 6.75A5.25 5.25 0 1 1 6.75 12 5.25 5.25 0 0 1 12 6.75Zm0 1.5A3.75 3.75 0 1 0 15.75 12 3.75 3.75 0 0 0 12 8.25Z"/></svg>';
    case 'pinterest':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2.25A9.75 9.75 0 0 0 8.48 21.1c-.05-.8-.1-2.02.02-2.9.11-.78.72-4.98.72-4.98s-.18-.36-.18-.9c0-.84.49-1.47 1.1-1.47.52 0 .77.39.77.86 0 .52-.33 1.31-.5 2.04-.15.62.31 1.13.92 1.13 1.1 0 1.95-1.16 1.95-2.84 0-1.49-1.07-2.53-2.59-2.53-1.76 0-2.8 1.33-2.8 2.7 0 .54.2 1.12.47 1.43a.19.19 0 0 1 .05.18c-.06.19-.2.62-.22.71-.04.11-.13.14-.24.08-.9-.42-1.46-1.74-1.46-2.8 0-2.28 1.66-4.37 4.78-4.37 2.5 0 4.45 1.79 4.45 4.18 0 2.5-1.57 4.51-3.76 4.51-.73 0-1.42-.38-1.65-.83l-.45 1.73c-.16.63-.6 1.42-.9 1.9.68.21 1.4.32 2.15.32A9.75 9.75 0 0 0 12 2.25Z"/></svg>';
    case 'linkedin':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.08 8.14a1.57 1.57 0 1 1 0-3.14 1.57 1.57 0 0 1 0 3.14ZM4.72 9.75h2.72V19.5H4.72V9.75Zm4.43 0h2.61v1.33h.04c.36-.69 1.25-1.42 2.57-1.42 2.75 0 3.26 1.81 3.26 4.17v5.67h-2.72v-5.03c0-1.2-.02-2.75-1.68-2.75-1.68 0-1.94 1.31-1.94 2.66v5.12H9.15V9.75Z"/></svg>';
    case 'tiktok':
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14.41 3c.22 1.85 1.26 3.32 3.01 4.21.67.34 1.38.54 2.08.59v2.52a7.09 7.09 0 0 1-2.71-.54 7.83 7.83 0 0 1-1.88-1.06v5.04a5.74 5.74 0 1 1-5.74-5.74c.3 0 .6.03.89.07v2.59a3.13 3.13 0 1 0 2.25 3v-12.68h2.1Z"/></svg>';
    default:
      return '';
  }
};
?>
<footer class="site-footer">
  <div class="shell footer-shell">
    <div class="footer-grid">
      <div class="footer-brand-column">
        <a class="footer-wordmark" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html($brand_name); ?></a>
        <p class="footer-description"><?php echo esc_html($footer_blurb); ?></p>

        <div class="footer-contact-list">
          <a class="footer-contact-line" href="mailto:<?php echo antispambot(esc_attr($footer_email)); ?>">
            <span class="footer-contact-icon" aria-hidden="true"><?php echo $render_footer_icon('mail'); ?></span>
            <span><?php echo esc_html($footer_email); ?></span>
          </a>

          <a
            class="footer-contact-line"
            href="<?php echo esc_url($has_whatsapp_number ? $footer_whatsapp_link : 'tel:' . $footer_phone_href); ?>"
            <?php if ($has_whatsapp_number) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
          >
            <span class="footer-contact-icon" aria-hidden="true"><?php echo $render_footer_icon('chat'); ?></span>
            <span>
              <?php
              echo esc_html(
                $footer_phone . ($has_whatsapp_number ? ' (WhatsApp / WeChat)' : '')
              );
              ?>
            </span>
          </a>
        </div>

        <nav class="footer-socials" aria-label="<?php esc_attr_e('Social media links', 'mirrorcraft'); ?>">
          <?php foreach ($footer_socials as $social_item) : ?>
            <a
              class="footer-social-link"
              href="<?php echo esc_url($social_item['url']); ?>"
              aria-label="<?php echo esc_attr($social_item['label']); ?>"
              <?php if ($social_item['url'] !== $social_fallback_link) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
            >
              <?php echo $render_footer_icon($social_item['key']); ?>
            </a>
          <?php endforeach; ?>
        </nav>
      </div>

      <?php foreach ($footer_columns as $footer_column) : ?>
        <div class="footer-column">
          <h4 class="footer-column-title"><?php echo esc_html($footer_column['title']); ?></h4>
          <ul class="footer-links">
            <?php foreach ($footer_column['links'] as $footer_link) : ?>
              <li><a href="<?php echo esc_url($footer_link['url']); ?>"><?php echo esc_html($footer_link['label']); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="footer-subbar">
    <div class="shell footer-subbar-shell">
      <p>&copy; <?php echo esc_html(date_i18n('Y')); ?> <?php echo esc_html($brand_name); ?>. <?php esc_html_e('All rights reserved.', 'mirrorcraft'); ?></p>
    </div>
  </div>
</footer>
<style id="mirrorcraft-whatsapp-laptop-override">
@media (hover: none) and (pointer: coarse) and (max-width: 767px) {
  .whatsapp-float {
    padding: 0 !important;
    width: 52px !important;
    max-width: none !important;
    justify-content: center !important;
    border-radius: 18px !important;
  }

  .whatsapp-float__icon {
    width: 100% !important;
    height: 100% !important;
    border-radius: inherit !important;
    background: transparent !important;
  }

  .whatsapp-float__copy {
    display: none !important;
  }
}
</style>
<button
  class="back-to-top<?php echo $footer_whatsapp_link ? ' has-whatsapp' : ''; ?>"
  type="button"
  data-back-to-top
  aria-label="<?php esc_attr_e('Back to top', 'mirrorcraft'); ?>"
>
  <span class="back-to-top__icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" role="presentation" focusable="false">
      <path fill="currentColor" d="M12 4.94 5.47 11.47l1.06 1.06 4.72-4.72V20.5h1.5V7.81l4.72 4.72 1.06-1.06L12 4.94Z"/>
    </svg>
  </span>
  <span class="back-to-top__label"><?php esc_html_e('Back to Top', 'mirrorcraft'); ?></span>
</button>
<?php if ($footer_whatsapp_link) : ?>
  <a
    class="whatsapp-float<?php echo $has_whatsapp_number ? ' is-live' : ' is-fallback'; ?>"
    href="<?php echo esc_url($footer_whatsapp_link); ?>"
    <?php if ($has_whatsapp_number) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
    aria-label="<?php echo esc_attr($has_whatsapp_number ? __('Chat with us on WhatsApp', 'mirrorcraft') : __('Open the inquiry form', 'mirrorcraft')); ?>"
  >
    <span class="whatsapp-float__icon" aria-hidden="true">
      <svg viewBox="0 0 32 32" role="presentation" focusable="false">
        <path fill="currentColor" d="M19.11 17.27c-.27-.14-1.61-.79-1.86-.88-.25-.09-.43-.14-.61.14-.18.27-.7.88-.86 1.06-.16.18-.31.2-.58.07-.27-.14-1.15-.42-2.19-1.35-.81-.72-1.36-1.61-1.52-1.88-.16-.27-.02-.41.12-.55.12-.12.27-.31.41-.47.14-.16.18-.27.27-.45.09-.18.05-.34-.02-.47-.07-.14-.61-1.47-.84-2.01-.22-.53-.44-.45-.61-.45h-.52c-.18 0-.47.07-.72.34-.25.27-.95.93-.95 2.27s.97 2.64 1.11 2.82c.14.18 1.91 2.91 4.63 4.08.65.28 1.16.45 1.56.58.65.21 1.24.18 1.7.11.52-.08 1.61-.66 1.84-1.29.23-.63.23-1.18.16-1.29-.07-.11-.25-.18-.52-.32Z"/>
        <path fill="currentColor" d="M27.14 15.54c0 6.19-5.03 11.22-11.22 11.22-1.98 0-3.9-.52-5.59-1.5L4.86 27l1.83-5.34a11.16 11.16 0 0 1-1.99-6.12c0-6.19 5.03-11.22 11.22-11.22s11.22 5.03 11.22 11.22Zm-11.22-9.43c-5.2 0-9.43 4.23-9.43 9.43 0 1.81.52 3.56 1.49 5.08l.21.34-1.08 3.15 3.25-1.04.33.2a9.4 9.4 0 0 0 4.23 1c5.2 0 9.43-4.23 9.43-9.43s-4.23-9.43-9.43-9.43Z"/>
      </svg>
    </span>
    <span class="whatsapp-float__copy">
      <strong><?php esc_html_e('WhatsApp Us', 'mirrorcraft'); ?></strong>
      <span><?php echo esc_html($has_whatsapp_number ? __('Fast quote support', 'mirrorcraft') : __('Open inquiry form', 'mirrorcraft')); ?></span>
    </span>
  </a>
<?php endif; ?>
<div
  class="inquiry-modal<?php echo $modal_has_feedback ? ' has-state' : ''; ?>"
  id="inquiry-modal"
  data-inquiry-modal
  data-contact-path="<?php echo esc_attr((string) wp_parse_url($contact_link, PHP_URL_PATH)); ?>"
  aria-hidden="true"
>
  <div class="inquiry-modal__backdrop" data-inquiry-modal-close></div>
  <div class="inquiry-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="inquiry-modal-title">
    <button class="inquiry-modal__close" type="button" data-inquiry-modal-close aria-label="<?php esc_attr_e('Close inquiry form', 'mirrorcraft'); ?>">
      <span aria-hidden="true">&times;</span>
    </button>

    <article class="entry-card entry-card-rich contact-form-card inquiry-modal__card">
      <div class="contact-form-heading inquiry-modal__heading">
        <p class="eyebrow"><?php esc_html_e('Quick Inquiry', 'mirrorcraft'); ?></p>
        <h2 id="inquiry-modal-title"><?php esc_html_e('Send Us Your Inquiry', 'mirrorcraft'); ?></h2>
        <p class="section-copy"><?php esc_html_e('Share your name, email, and a short message. Our team will reply with the right product recommendation or quotation support.', 'mirrorcraft'); ?></p>
      </div>

      <?php if (!empty($modal_form_state['message'])) : ?>
        <div class="contact-form-alert contact-form-alert-<?php echo esc_attr($modal_form_state['status'] ?: 'info'); ?>" role="status" aria-live="polite">
          <?php echo esc_html($modal_form_state['message']); ?>
        </div>
      <?php endif; ?>

      <form class="contact-form inquiry-modal__form" data-contact-form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="mirrorcraft_submit_inquiry">
        <input type="hidden" name="redirect_to" value="<?php echo esc_url($current_request_url); ?>">
        <input type="hidden" name="response_anchor" value="inquiry-modal">
        <input type="hidden" name="contact_form_context" value="modal">
        <?php wp_nonce_field('mirrorcraft_submit_inquiry', 'mirrorcraft_inquiry_nonce'); ?>

        <div class="contact-form-honeypot" aria-hidden="true">
          <label for="modal-contact-website"><?php esc_html_e('Website', 'mirrorcraft'); ?></label>
          <input id="modal-contact-website" type="text" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="contact-form-grid">
          <div class="contact-form-group">
            <label for="modal-contact-name"><?php esc_html_e('Name', 'mirrorcraft'); ?> <span class="field-required">*</span></label>
            <input
              id="modal-contact-name"
              class="contact-form-input<?php echo $modal_name_error ? ' is-error' : ''; ?>"
              type="text"
              name="contact_name"
              value="<?php echo esc_attr(mirrorcraft_contact_form_value($modal_form_state, 'name')); ?>"
              autocomplete="name"
              required
              aria-required="true"
              aria-invalid="<?php echo $modal_name_error ? 'true' : 'false'; ?>"
              <?php if ($modal_name_error) : ?>aria-describedby="modal-contact-name-error"<?php endif; ?>
            >
            <?php if ($modal_name_error) : ?>
              <p id="modal-contact-name-error" class="contact-form-error"><?php echo esc_html($modal_name_error); ?></p>
            <?php endif; ?>
          </div>

          <div class="contact-form-group">
            <label for="modal-contact-email"><?php esc_html_e('Email', 'mirrorcraft'); ?> <span class="field-required">*</span></label>
            <input
              id="modal-contact-email"
              class="contact-form-input<?php echo $modal_email_error ? ' is-error' : ''; ?>"
              type="email"
              name="contact_email"
              value="<?php echo esc_attr(mirrorcraft_contact_form_value($modal_form_state, 'email')); ?>"
              autocomplete="email"
              required
              aria-required="true"
              aria-invalid="<?php echo $modal_email_error ? 'true' : 'false'; ?>"
              <?php if ($modal_email_error) : ?>aria-describedby="modal-contact-email-error"<?php endif; ?>
            >
            <?php if ($modal_email_error) : ?>
              <p id="modal-contact-email-error" class="contact-form-error"><?php echo esc_html($modal_email_error); ?></p>
            <?php endif; ?>
          </div>

          <div class="contact-form-group contact-form-group-full">
            <label for="modal-contact-message"><?php esc_html_e('Message', 'mirrorcraft'); ?> <span class="field-required">*</span></label>
            <textarea
              id="modal-contact-message"
              class="contact-form-textarea<?php echo $modal_message_error ? ' is-error' : ''; ?>"
              name="contact_message"
              rows="7"
              required
              aria-required="true"
              aria-invalid="<?php echo $modal_message_error ? 'true' : 'false'; ?>"
              placeholder="<?php esc_attr_e('Please share the mirror type, size, quantity, or project needs you want us to review.', 'mirrorcraft'); ?>"
              <?php if ($modal_message_error) : ?>aria-describedby="modal-contact-message-error"<?php endif; ?>
            ><?php echo esc_textarea(mirrorcraft_contact_form_value($modal_form_state, 'message')); ?></textarea>
            <?php if ($modal_message_error) : ?>
              <p id="modal-contact-message-error" class="contact-form-error"><?php echo esc_html($modal_message_error); ?></p>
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
  </div>
</div>
<?php wp_footer(); ?>
</body>
</html>

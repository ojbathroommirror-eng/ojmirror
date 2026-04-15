<?php

function mirrorcraft_acf_text_field($key, $label, $instructions = '', $type = 'text', $scope = '') {
  $field_scope = $scope ? $scope : $key;

  return array(
    'key'           => 'field_' . sanitize_key($field_scope . '_' . $key),
    'label'         => $label,
    'name'          => $key,
    'type'          => $type,
    'instructions'  => $instructions,
    'required'      => 0,
    'wrapper'       => array('width' => ''),
    'default_value' => '',
  );
}

function mirrorcraft_acf_image_field($key, $label, $instructions = '', $scope = '') {
  $field_scope = $scope ? $scope : $key;

  return array(
    'key'           => 'field_' . sanitize_key($field_scope . '_' . $key),
    'label'         => $label,
    'name'          => $key,
    'type'          => 'image',
    'instructions'  => $instructions,
    'required'      => 0,
    'wrapper'       => array('width' => ''),
    'return_format' => 'array',
    'preview_size'  => 'medium',
    'library'       => 'all',
  );
}

function mirrorcraft_acf_file_field($key, $label, $instructions = '', $scope = '') {
  $field_scope = $scope ? $scope : $key;

  return array(
    'key'           => 'field_' . sanitize_key($field_scope . '_' . $key),
    'label'         => $label,
    'name'          => $key,
    'type'          => 'file',
    'instructions'  => $instructions,
    'required'      => 0,
    'wrapper'       => array('width' => ''),
    'return_format' => 'array',
    'library'       => 'all',
  );
}

function mirrorcraft_acf_repeater($key, $label, $sub_fields, $button_label = 'Add Row') {
  return array(
    'key'          => 'field_' . $key,
    'label'        => $label,
    'name'         => $key,
    'type'         => 'repeater',
    'layout'       => 'block',
    'button_label' => $button_label,
    'sub_fields'   => $sub_fields,
  );
}

function mirrorcraft_register_acf_notice() {
  if (!function_exists('acf_add_local_field_group')) {
    return;
  }

  if (function_exists('acf_add_options_page')) {
    acf_add_options_page(
      array(
        'page_title' => __('Site Settings', 'mirrorcraft'),
        'menu_title' => __('Site Settings', 'mirrorcraft'),
        'menu_slug'  => 'mirrorcraft-site-settings',
        'capability' => 'edit_posts',
        'redirect'   => false,
      )
    );
  }

  acf_add_local_field_group(
    array(
      'key'                   => 'group_mirrorcraft_homepage',
      'title'                 => __('Homepage Content', 'mirrorcraft'),
      'fields'                => array(
        mirrorcraft_acf_text_field('hero_title', 'Hero Title'),
        mirrorcraft_acf_text_field('hero_text', 'Hero Text', '', 'textarea'),
        mirrorcraft_acf_image_field('hero_background_image', 'Hero Background Image', 'Optional. Upload a large hero background image.'),
        mirrorcraft_acf_image_field('hero_makeup_image', 'Hero Makeup / Lifestyle Image', 'Optional. Upload the hero lifestyle image shown on the homepage.'),
        mirrorcraft_acf_text_field('hero_primary_button_text', 'Hero Primary Button Text'),
        mirrorcraft_acf_text_field('hero_primary_button_link', 'Hero Primary Button Link', '', 'url'),
        mirrorcraft_acf_text_field('hero_secondary_button_text', 'Hero Secondary Button Text'),
        mirrorcraft_acf_text_field('hero_secondary_button_link', 'Hero Secondary Button Link', '', 'url'),
        mirrorcraft_acf_image_field('featured_bathroom_mirror_image', 'Featured Bathroom Mirror Image', 'Homepage and products page category image.'),
        mirrorcraft_acf_image_field('featured_medicine_cabinet_image', 'Featured Medicine Cabinet Image', 'Homepage and products page category image.'),
        mirrorcraft_acf_image_field('featured_makeup_mirror_image', 'Featured Makeup Mirror Image', 'Homepage and products page category image.'),
        mirrorcraft_acf_image_field('featured_custom_led_mirror_image', 'Featured Custom Mirror Image', 'Homepage and products page category image for custom mirror programs.'),
        mirrorcraft_acf_text_field('why_choose_us_title', 'Why Choose Us Title'),
        mirrorcraft_acf_text_field('why_choose_us_text', 'Why Choose Us Text', '', 'textarea'),
        mirrorcraft_acf_repeater(
          'why_choose_us_items',
          'Why Choose Us Items',
          array(
            mirrorcraft_acf_text_field('item_title', 'Item Title', '', 'text', 'why_choose_us_item_title'),
            mirrorcraft_acf_text_field('item_text', 'Item Text', '', 'textarea', 'why_choose_us_item_text'),
          ),
          'Add Advantage'
        ),
        mirrorcraft_acf_text_field('product_range_title', 'Product Range Title'),
        mirrorcraft_acf_text_field('product_range_intro', 'Product Range Intro', '', 'textarea'),
        mirrorcraft_acf_repeater(
          'product_categories',
          'Product Categories',
          array(
            mirrorcraft_acf_text_field('category_name', 'Category Name', '', 'text', 'product_category_name'),
            mirrorcraft_acf_text_field('category_text', 'Category Text', '', 'textarea', 'product_category_text'),
            mirrorcraft_acf_text_field('category_link', 'Category Link', '', 'url', 'product_category_link'),
          ),
          'Add Category'
        ),
        mirrorcraft_acf_text_field('customization_title', 'Customization Title'),
        mirrorcraft_acf_text_field('customization_text', 'Customization Text', '', 'textarea'),
        mirrorcraft_acf_image_field('customization_shapes_image', 'Customization Shapes Image', 'Optional. Upload the mirror shape or style image used in the top-right showcase card.'),
        mirrorcraft_acf_image_field('customization_controls_image', 'Customization Controls Image', 'Optional. Upload the touch control or feature image used in the lower-left showcase card.'),
        mirrorcraft_acf_repeater(
          'customization_items',
          'Customization Items',
          array(
            mirrorcraft_acf_text_field('item_text', 'Item Text', '', 'text', 'customization_item_text'),
          ),
          'Add Customization Item'
        ),
        mirrorcraft_acf_text_field('applications_title', 'Applications Title'),
        mirrorcraft_acf_text_field('applications_text', 'Applications Text', '', 'textarea'),
        mirrorcraft_acf_repeater(
          'applications_items',
          'Applications Items',
          array(
            mirrorcraft_acf_text_field('item_text', 'Item Text', '', 'text', 'applications_item_text'),
          ),
          'Add Application'
        ),
        mirrorcraft_acf_text_field('about_preview_title', 'About Preview Title'),
        mirrorcraft_acf_text_field('about_preview_text', 'About Preview Text', '', 'textarea'),
        mirrorcraft_acf_text_field('about_preview_button_text', 'About Preview Button Text'),
        mirrorcraft_acf_text_field('about_preview_button_link', 'About Preview Button Link', '', 'url'),
        mirrorcraft_acf_text_field('about_preview_video_url', 'About Preview YouTube URL', 'Paste a full YouTube link to show a video card under the About preview block.', 'url'),
        mirrorcraft_acf_text_field('manufacturing_strength_title', 'Manufacturing Strength Title'),
        mirrorcraft_acf_text_field('manufacturing_strength_text', 'Manufacturing Strength Text', '', 'textarea'),
        mirrorcraft_acf_repeater(
          'manufacturing_strength_items',
          'Manufacturing Strength Items',
          array(
            mirrorcraft_acf_text_field('item_text', 'Item Text', '', 'text', 'strength_item_text'),
          ),
          'Add Strength'
        ),
        mirrorcraft_acf_text_field('trust_signals_title', 'Trust Signals Title'),
        mirrorcraft_acf_text_field('trust_signals_text', 'Trust Signals Text', '', 'textarea'),
        mirrorcraft_acf_repeater(
          'trust_signal_items',
          'Trust Signal Items',
          array(
            mirrorcraft_acf_text_field('item_title', 'Item Title', '', 'text', 'trust_signal_item_title'),
            mirrorcraft_acf_text_field('item_text', 'Item Text', '', 'textarea', 'trust_signal_item_text'),
          ),
          'Add Trust Signal'
        ),
        mirrorcraft_acf_text_field('testimonials_title', 'Testimonials Title'),
        mirrorcraft_acf_repeater(
          'testimonials',
          'Testimonials',
          array(
            mirrorcraft_acf_text_field('quote_text', 'Quote Text', '', 'textarea', 'testimonial_quote'),
            mirrorcraft_acf_text_field('client_name', 'Client Name', '', 'text', 'testimonial_client'),
          ),
          'Add Testimonial'
        ),
        mirrorcraft_acf_text_field('faq_title', 'FAQ Title'),
        mirrorcraft_acf_text_field('faq_text', 'FAQ Intro Text', '', 'textarea'),
        mirrorcraft_acf_repeater(
          'faq_items',
          'FAQ Items',
          array(
            mirrorcraft_acf_text_field('question', 'Question', '', 'text', 'faq_question'),
            mirrorcraft_acf_text_field('answer', 'Answer', '', 'textarea', 'faq_answer'),
          ),
          'Add FAQ'
        ),
        mirrorcraft_acf_text_field('blog_section_title', 'Blog Section Title'),
        mirrorcraft_acf_text_field('blog_section_text', 'Blog Section Text', '', 'textarea'),
        mirrorcraft_acf_text_field('blog_posts_count', 'Blog Posts Count', '', 'number'),
        mirrorcraft_acf_text_field('contact_cta_title', 'Contact CTA Title'),
        mirrorcraft_acf_text_field('contact_cta_text', 'Contact CTA Text', '', 'textarea'),
        mirrorcraft_acf_text_field('contact_cta_button_text', 'Contact CTA Button Text'),
        mirrorcraft_acf_text_field('contact_cta_button_link', 'Contact CTA Button Link', '', 'url'),
      ),
      'location'              => array(
        array(
          array(
            'param'    => 'page_type',
            'operator' => '==',
            'value'    => 'front_page',
          ),
        ),
      ),
      'position'              => 'normal',
      'style'                 => 'default',
      'active'                => true,
      'show_in_rest'          => 0,
    )
  );

  acf_add_local_field_group(
    array(
      'key'      => 'group_mirrorcraft_about_page',
      'title'    => __('About Page Content', 'mirrorcraft'),
      'fields'   => array(
        mirrorcraft_acf_text_field('about_intro', 'About Intro', '', 'textarea'),
        mirrorcraft_acf_text_field('company_overview_title', 'Company Overview Title'),
        mirrorcraft_acf_text_field('company_overview_text', 'Company Overview Text', '', 'textarea'),
        mirrorcraft_acf_text_field('mission_title', 'Mission Title'),
        mirrorcraft_acf_text_field('mission_text', 'Mission Text', '', 'textarea'),
        mirrorcraft_acf_text_field('manufacturing_capability_title', 'Manufacturing Capability Title'),
        mirrorcraft_acf_text_field('manufacturing_capability_text', 'Manufacturing Capability Text', '', 'textarea'),
        mirrorcraft_acf_text_field('quality_commitment_title', 'Quality Commitment Title'),
        mirrorcraft_acf_text_field('quality_commitment_text', 'Quality Commitment Text', '', 'textarea'),
        mirrorcraft_acf_text_field('global_service_title', 'Global Service Title'),
        mirrorcraft_acf_text_field('global_service_text', 'Global Service Text', '', 'textarea'),
        mirrorcraft_acf_text_field('partnership_title', 'Partnership Title'),
        mirrorcraft_acf_text_field('partnership_text', 'Partnership Text', '', 'textarea'),
      ),
      'location' => array(
        array(
          array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'page-templates/page-about.php',
          ),
        ),
      ),
    )
  );

  acf_add_local_field_group(
    array(
      'key'      => 'group_mirrorcraft_products_page',
      'title'    => __('Products Page Content', 'mirrorcraft'),
      'fields'   => array(
        mirrorcraft_acf_text_field('products_intro', 'Products Intro', '', 'textarea'),
        mirrorcraft_acf_text_field('product_advantage_title', 'Product Advantage Title'),
        mirrorcraft_acf_text_field('product_advantage_text', 'Product Advantage Text', '', 'textarea'),
        mirrorcraft_acf_repeater(
          'product_advantage_items',
          'Product Advantage Items',
          array(
            mirrorcraft_acf_text_field('item_text', 'Item Text', '', 'text', 'product_advantage_item_text'),
          ),
          'Add Advantage'
        ),
        mirrorcraft_acf_text_field('products_cta_title', 'Products CTA Title'),
        mirrorcraft_acf_text_field('products_cta_text', 'Products CTA Text', '', 'textarea'),
        mirrorcraft_acf_text_field('products_cta_button_text', 'Products CTA Button Text'),
        mirrorcraft_acf_text_field('products_cta_button_link', 'Products CTA Button Link', '', 'url'),
      ),
      'location' => array(
        array(
          array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'page-templates/page-products.php',
          ),
        ),
      ),
    )
  );

  acf_add_local_field_group(
    array(
      'key'      => 'group_mirrorcraft_applications_page',
      'title'    => __('Applications Page Content', 'mirrorcraft'),
      'fields'   => array(
        mirrorcraft_acf_text_field('applications_page_intro', 'Applications Intro', '', 'textarea'),
        mirrorcraft_acf_repeater(
          'applications_page_items',
          'Application Sections',
          array(
            mirrorcraft_acf_text_field('item_title', 'Section Title', '', 'text', 'applications_page_item_title'),
            mirrorcraft_acf_text_field('item_text', 'Section Text', '', 'textarea', 'applications_page_item_text'),
          ),
          'Add Section'
        ),
      ),
      'location' => array(
        array(
          array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'page-templates/page-applications.php',
          ),
        ),
      ),
    )
  );

  acf_add_local_field_group(
    array(
      'key'      => 'group_mirrorcraft_contact_page',
      'title'    => __('Contact Page Content', 'mirrorcraft'),
      'fields'   => array(
        mirrorcraft_acf_text_field('contact_intro', 'Contact Intro', '', 'textarea'),
        mirrorcraft_acf_text_field('contact_section_title', 'Contact Section Title'),
        mirrorcraft_acf_text_field('contact_section_text', 'Contact Section Text', '', 'textarea'),
      ),
      'location' => array(
        array(
          array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'page-templates/page-contact.php',
          ),
        ),
      ),
    )
  );

  acf_add_local_field_group(
    array(
      'key'      => 'group_mirrorcraft_download_catalogue_page',
      'title'    => __('Download Catalogue Page Content', 'mirrorcraft'),
      'fields'   => array(
        mirrorcraft_acf_text_field('download_catalogue_intro', 'Catalogue Intro', '', 'textarea'),
        mirrorcraft_acf_text_field('download_catalogue_summary', 'Catalogue Summary', '', 'textarea'),
        mirrorcraft_acf_text_field('download_catalogue_version', 'Catalogue Version / Badge'),
        mirrorcraft_acf_file_field('download_catalogue_file', 'Catalogue File', 'Upload the brochure or catalogue file buyers should download.'),
        mirrorcraft_acf_image_field('download_catalogue_preview_image', 'Catalogue Preview Image', 'Optional. Upload a preview image or brochure cover.'),
        mirrorcraft_acf_repeater(
          'download_catalogue_highlights',
          'Catalogue Highlights',
          array(
            mirrorcraft_acf_text_field('item_text', 'Item Text', '', 'text', 'download_catalogue_highlight_item_text'),
          ),
          'Add Highlight'
        ),
        mirrorcraft_acf_repeater(
          'download_catalogue_support_items',
          'Download Support Items',
          array(
            mirrorcraft_acf_text_field('item_text', 'Item Text', '', 'text', 'download_catalogue_support_item_text'),
          ),
          'Add Support Item'
        ),
      ),
      'location' => array(
        array(
          array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'page-templates/page-download-catalogue.php',
          ),
        ),
      ),
    )
  );

  acf_add_local_field_group(
    array(
      'key'      => 'group_mirrorcraft_site_settings',
      'title'    => __('Site Settings', 'mirrorcraft'),
      'fields'   => array(
        mirrorcraft_acf_text_field('footer_blurb', 'Footer Blurb', '', 'textarea'),
        mirrorcraft_acf_text_field('contact_email', 'Contact Email'),
        mirrorcraft_acf_text_field('contact_notification_emails', 'Notification Emails', 'Separate multiple notification emails with commas or line breaks.', 'textarea'),
        mirrorcraft_acf_text_field('contact_phone', 'Contact Phone'),
        mirrorcraft_acf_text_field('contact_whatsapp_number', 'WhatsApp Number'),
        mirrorcraft_acf_text_field('contact_whatsapp_message', 'WhatsApp Preset Message', '', 'textarea'),
        mirrorcraft_acf_text_field('contact_address', 'Contact Address', '', 'textarea'),
        mirrorcraft_acf_text_field('contact_business_hours', 'Business Hours'),
        mirrorcraft_acf_text_field('social_youtube_url', 'YouTube URL', '', 'url'),
        mirrorcraft_acf_text_field('social_facebook_url', 'Facebook URL', '', 'url'),
        mirrorcraft_acf_text_field('social_twitter_url', 'X / Twitter URL', '', 'url'),
        mirrorcraft_acf_text_field('social_instagram_url', 'Instagram URL', '', 'url'),
        mirrorcraft_acf_text_field('social_pinterest_url', 'Pinterest URL', '', 'url'),
        mirrorcraft_acf_text_field('social_linkedin_url', 'LinkedIn URL', '', 'url'),
        mirrorcraft_acf_text_field('social_tiktok_url', 'TikTok URL', '', 'url'),
      ),
      'location' => array(
        array(
          array(
            'param'    => 'options_page',
            'operator' => '==',
            'value'    => 'mirrorcraft-site-settings',
          ),
        ),
      ),
    )
  );

  acf_add_local_field_group(
    array(
      'key'      => 'group_mirrorcraft_product_category_page',
      'title'    => __('Product Category Page Content', 'mirrorcraft'),
      'fields'   => array(
        mirrorcraft_acf_text_field('category_intro', 'Category Intro', '', 'textarea'),
        mirrorcraft_acf_text_field('overview_title', 'Overview Title'),
        mirrorcraft_acf_text_field('overview_text', 'Overview Text', '', 'textarea'),
        mirrorcraft_acf_text_field('key_features_title', 'Key Features Title'),
        mirrorcraft_acf_repeater(
          'key_features_items',
          'Key Features Items',
          array(
            mirrorcraft_acf_text_field('item_text', 'Item Text', '', 'text', 'key_features_item_text'),
          ),
          'Add Feature'
        ),
        mirrorcraft_acf_text_field('custom_options_title', 'Custom Options Title'),
        mirrorcraft_acf_repeater(
          'custom_options_items',
          'Custom Options Items',
          array(
            mirrorcraft_acf_text_field('item_text', 'Item Text', '', 'text', 'custom_options_item_text'),
          ),
          'Add Option'
        ),
        mirrorcraft_acf_text_field('closing_text', 'Closing Text', '', 'textarea'),
      ),
      'location' => array(
        array(
          array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'page-templates/page-product-category.php',
          ),
        ),
      ),
    )
  );
}
add_action('acf/init', 'mirrorcraft_register_acf_notice');

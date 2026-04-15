<?php

function mirrorcraft_setup() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support(
    'custom-logo',
    array(
      'height'      => 120,
      'width'       => 320,
      'flex-height' => true,
      'flex-width'  => true,
    )
  );
  add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));

  register_nav_menus(
    array(
      'primary' => __('Primary Menu', 'mirrorcraft'),
      'footer'  => __('Footer Menu', 'mirrorcraft'),
    )
  );
}
add_action('after_setup_theme', 'mirrorcraft_setup');

function mirrorcraft_disable_skip_link() {
  remove_action('wp_body_open', 'the_block_template_skip_link');
  remove_action('wp_footer', 'the_block_template_skip_link');
  remove_action('wp_footer', 'the_block_template_skip_link', 1);
}
add_action('after_setup_theme', 'mirrorcraft_disable_skip_link', 20);

function mirrorcraft_strip_skip_links_from_html($html) {
  $patterns = array(
    '#<a[^>]*class=(["\'])[^"\']*\bskip-link\b[^"\']*\1[^>]*>.*?</a>#is',
    '#<a(?=[^>]*href=(["\'])#(?:site-main|main|content)\1)[^>]*>\s*Skip to content\s*</a>#is',
    '#<a[^>]*>\s*Skip to content\s*</a>#is',
  );

  return preg_replace($patterns, '', $html);
}

function mirrorcraft_start_skip_link_buffer() {
  if (is_admin() || wp_doing_ajax() || wp_is_json_request()) {
    return;
  }

  ob_start('mirrorcraft_strip_skip_links_from_html');
}
// add_action('template_redirect', 'mirrorcraft_start_skip_link_buffer', 0);

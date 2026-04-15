<?php
$title = mirrorcraft_default_text('about_preview_title', 'Who We Are');
$text  = mirrorcraft_default_text('about_preview_text', 'OJMIRROR is a Zhongshan-based mirror manufacturer focused on LED bathroom mirrors, medicine cabinets, vanity mirrors, and custom bathroom mirror programs for global B2B buyers.');
$button_label = mirrorcraft_default_text('about_preview_button_text', 'Learn More');
$button_link  = mirrorcraft_default_text('about_preview_button_link', mirrorcraft_link_by_slug('about', '/about'));
$video_url = mirrorcraft_default_text('about_preview_video_url', 'https://www.youtube.com/watch?v=c2h3nWBracQ');
$video_embed_url = mirrorcraft_get_youtube_embed_url($video_url);
$about_points = array(
  __('Bathroom mirror and cabinet focus for B2B buyers', 'mirrorcraft'),
  __('Product development support for OEM and ODM projects', 'mirrorcraft'),
  __('Factory workflow built around export orders and practical communication', 'mirrorcraft'),
  __('Suitable for wholesalers, project buyers, retailers, and private label brands', 'mirrorcraft'),
);
$about_metrics = array(
  array('value' => __('2009', 'mirrorcraft'), 'label' => __('Established', 'mirrorcraft')),
  array('value' => mirrorcraft_get_contact_city_name(), 'label' => __('Manufacturing base', 'mirrorcraft')),
  array('value' => 'OEM / ODM', 'label' => __('Custom development', 'mirrorcraft')),
  array('value' => __('Global B2B', 'mirrorcraft'), 'label' => __('Customer type', 'mirrorcraft')),
);
?>
<section id="about-preview" class="section section-alt">
  <div class="shell about-preview-stack">
    <div class="split-grid about-split align-center">
      <div class="about-copy">
        <p class="eyebrow"><?php esc_html_e('About OJMIRROR', 'mirrorcraft'); ?></p>
        <h2><?php echo esc_html($title); ?></h2>
        <p class="section-copy"><?php echo esc_html($text); ?></p>
        <ul class="feature-list spec-list">
          <?php foreach ($about_points as $item) : ?>
            <li><?php echo esc_html($item); ?></li>
          <?php endforeach; ?>
        </ul>
        <a class="button button-primary" href="<?php echo esc_url($button_link); ?>"><?php echo esc_html($button_label); ?></a>
      </div>
      <div class="visual-panel about-panel">
        <p class="eyebrow"><?php esc_html_e('Company Overview', 'mirrorcraft'); ?></p>
        <div class="stats-grid about-metrics">
          <?php foreach ($about_metrics as $metric) : ?>
            <article class="stat-card">
              <strong class="stat-value"><?php echo esc_html($metric['value']); ?></strong>
              <span class="stat-label"><?php echo esc_html($metric['label']); ?></span>
            </article>
          <?php endforeach; ?>
        </div>
        <p><?php esc_html_e('We design around what buyers need to sell: cleaner styling, practical mirror functions, and product lines that can scale from samples to container orders.', 'mirrorcraft'); ?></p>
      </div>
    </div>
    <?php if ($video_embed_url) : ?>
      <div class="visual-panel about-video-panel">
        <div class="about-video-head">
          <p class="eyebrow"><?php esc_html_e('Factory Video', 'mirrorcraft'); ?></p>
          <h3><?php esc_html_e('Watch how OJMIRROR presents product details and manufacturing capability', 'mirrorcraft'); ?></h3>
        </div>
        <div class="about-video-frame">
          <iframe
            src="<?php echo esc_url($video_embed_url); ?>"
            title="<?php esc_attr_e('OJMIRROR video presentation', 'mirrorcraft'); ?>"
            loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen
          ></iframe>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

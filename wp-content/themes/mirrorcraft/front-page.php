<?php get_header(); ?>
<main id="site-main" class="site-main" tabindex="-1">
  <?php
  get_template_part('template-parts/hero');
  get_template_part('template-parts/company-highlights');
  get_template_part('template-parts/customization');
  get_template_part('template-parts/applications');
  get_template_part('template-parts/about-preview');
  get_template_part('template-parts/testimonials');
  get_template_part('template-parts/blog-preview');
  get_template_part('template-parts/contact-cta');
  ?>
</main>
<?php get_footer(); ?>

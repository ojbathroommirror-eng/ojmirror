<?php get_header(); ?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <?php while (have_posts()) : the_post(); ?>
    <?php get_template_part('template-parts/content/content', 'single'); ?>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>

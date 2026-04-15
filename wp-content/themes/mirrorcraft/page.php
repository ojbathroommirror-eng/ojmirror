<?php get_header(); ?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <?php while (have_posts()) : the_post(); ?>
    <section class="page-hero page-hero-basic">
      <div class="shell page-hero-shell page-hero-shell-compact">
        <div class="page-hero-copy">
          <p class="eyebrow"><?php esc_html_e('Page', 'mirrorcraft'); ?></p>
          <h1><?php the_title(); ?></h1>
          <?php if (has_excerpt()) : ?>
            <p class="section-copy"><?php echo esc_html(get_the_excerpt()); ?></p>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <section class="section section-tight">
      <div class="shell">
        <article <?php post_class('entry-card entry-card-rich'); ?>>
          <div class="entry-content prose-flow">
            <?php the_content(); ?>
          </div>
        </article>
      </div>
    </section>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>

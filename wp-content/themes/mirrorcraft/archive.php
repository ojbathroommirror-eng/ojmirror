<?php get_header(); ?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero page-hero-basic">
    <div class="shell page-hero-shell page-hero-shell-compact">
      <div class="page-hero-copy">
        <p class="eyebrow"><?php esc_html_e('News & Resources', 'mirrorcraft'); ?></p>
        <h1><?php the_archive_title(); ?></h1>
        <?php the_archive_description('<div class="archive-description">', '</div>'); ?>
      </div>
      <aside class="page-hero-panel page-hero-panel-compact">
        <span class="card-kicker"><?php esc_html_e('Need Product Support?', 'mirrorcraft'); ?></span>
        <p><?php esc_html_e('Use the blog and archive pages to publish buying guides, feature comparisons, and export-facing product answers.', 'mirrorcraft'); ?></p>
      </aside>
    </div>
  </section>
  <section class="section section-tight">
    <div class="shell">
      <?php if (have_posts()) : ?>
        <div class="content-grid archive-grid">
          <?php while (have_posts()) : the_post(); ?>
            <?php get_template_part('template-parts/content/content', 'archive'); ?>
          <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
      <?php else : ?>
        <?php get_template_part('template-parts/content/content', 'none'); ?>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>

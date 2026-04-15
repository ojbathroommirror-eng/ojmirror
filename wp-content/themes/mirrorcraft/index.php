<?php get_header(); ?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero page-hero-basic">
    <div class="shell page-hero-shell page-hero-shell-compact">
      <div class="page-hero-copy">
        <p class="eyebrow"><?php esc_html_e('Journal', 'mirrorcraft'); ?></p>
        <h1><?php esc_html_e('Insights, product guidance, and export-facing updates', 'mirrorcraft'); ?></h1>
        <p class="section-copy"><?php esc_html_e('Use the blog as a knowledge center for buyers who want product comparisons, feature explanations, and custom inquiry preparation.', 'mirrorcraft'); ?></p>
      </div>
      <aside class="page-hero-panel page-hero-panel-compact">
        <span class="card-kicker"><?php esc_html_e('Content Goal', 'mirrorcraft'); ?></span>
        <p><?php esc_html_e('Strong articles reduce friction before inquiry by helping customers understand categories, functions, and specification options.', 'mirrorcraft'); ?></p>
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

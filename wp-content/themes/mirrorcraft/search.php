<?php get_header(); ?>
<main id="site-main" class="site-main page-shell" tabindex="-1">
  <section class="page-hero page-hero-basic">
    <div class="shell page-hero-shell page-hero-shell-compact">
      <div class="page-hero-copy">
        <p class="eyebrow"><?php esc_html_e('Search', 'mirrorcraft'); ?></p>
        <h1><?php printf(esc_html__('Search Results for: %s', 'mirrorcraft'), '<span>' . get_search_query() . '</span>'); ?></h1>
      </div>
      <aside class="page-hero-panel page-hero-panel-compact">
        <span class="card-kicker"><?php esc_html_e('Tip', 'mirrorcraft'); ?></span>
        <p><?php esc_html_e('Use clear product category names like LED mirror, medicine cabinet, or custom mirror to surface better results.', 'mirrorcraft'); ?></p>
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

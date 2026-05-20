<?php
get_header();
?>
<div class="site-content">
  <section class="blog-archive container" data-header-theme="dark">

  <header class="blog-archive__header">
    <h1 class="blog-archive__title">
      <?php single_post_title(); ?>
    </h1>
    <nav class="blog-archive__filters" aria-label="<?php esc_attr_e('Filtros de blog', 'winduu'); ?>">
      <span class="blog-archive__filters-label">Categorías</span>
      <div class="blog-archive__filters-list">
        <a class="blog-archive__filter is-active" href="<?php echo esc_url(get_post_type_archive_link('post') ?: home_url('/')); ?>">TODAS</a>
        <?php foreach (get_categories(['hide_empty' => false]) as $category) : ?>
          <a class="blog-archive__filter" href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
            <?php echo esc_html($category->name); ?>
          </a>
        <?php endforeach; ?>
      </div>
    </nav>
  </header>

    <?php get_template_part('template-parts/blog/grid'); ?>

  </section>
</div>
<?php
get_footer();

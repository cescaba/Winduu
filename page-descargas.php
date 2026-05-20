<?php
/**
 * Template Name: Archive Descargas
 */

get_header();

$paged = max(1, get_query_var('paged'));
$etiqueta = get_query_var('descarga_etiqueta');
$subcategoria = get_query_var('descarga_categoria');

$query_args = [
  'post_type' => 'descarga',
  'posts_per_page' => get_option('posts_per_page'),
  'paged' => $paged,
];

$tax_query = [];
if ($etiqueta) {
  $tax_query[] = [
    'taxonomy' => 'descarga_etiqueta',
    'field' => 'slug',
    'terms' => $etiqueta,
  ];
}
if ($subcategoria) {
  $tax_query[] = [
    'taxonomy' => 'descarga_categoria',
    'field' => 'slug',
    'terms' => $subcategoria,
  ];
}
if (!empty($tax_query)) {
  $query_args['tax_query'] = $tax_query;
}

$descargas_query = new WP_Query($query_args);
?>

<div class="site-content">
  <section class="blog-archive container" data-header-theme="dark">

    <header class="blog-archive__header">
      <h1 class="blog-archive__title">Descargas</h1>
      <nav class="blog-archive__filters" aria-label="<?php esc_attr_e('Filtros de descargas', 'winduu'); ?>">
        <div class="blog-archive__filters-1">
          <span class="blog-archive__filters-label">Categorías</span>
          <div class="blog-archive__filters-list">
            <a class="blog-archive__filter <?php echo !$etiqueta ? 'is-active' : ''; ?>"
              href="<?php echo esc_url(get_permalink()); ?>">TODAS</a>
            <?php foreach (get_terms(['taxonomy' => 'descarga_etiqueta', 'hide_empty' => false]) as $term): ?>
              <a class="blog-archive__filter <?php echo $etiqueta === $term->slug ? 'is-active' : ''; ?>"
                href="<?php echo esc_url(add_query_arg(['descarga_etiqueta' => $term->slug, 'descarga_categoria' => false], get_permalink())); ?>">
                <?php echo esc_html(strtoupper($term->name)); ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="blog-archive__filters-2">
          <?php $subcats = get_terms(['taxonomy' => 'descarga_categoria', 'hide_empty' => false]); ?>
          <?php if (!empty($subcats)): ?>
            <span class="blog-archive__filters-label">Subcategorías</span>
            <div class="blog-archive__filters-list">
              <a class="blog-archive__filter <?php echo !$subcategoria ? 'is-active' : ''; ?>"
                href="<?php echo esc_url(add_query_arg('descarga_categoria', false, get_permalink())); ?>">TODAS</a>
              <?php foreach ($subcats as $term): ?>
                <a class="blog-archive__filter <?php echo $subcategoria === $term->slug ? 'is-active' : ''; ?>"
                  href="<?php echo esc_url(add_query_arg('descarga_categoria', $term->slug, get_permalink())); ?>">
                  <?php echo esc_html(strtoupper($term->name)); ?>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>


      </nav>
    </header>

    <?php get_template_part('template-parts/descargas/grid', null, ['query' => $descargas_query]); ?>

  </section>
</div>

<?php
wp_reset_postdata();
get_footer();

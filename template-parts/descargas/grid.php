<?php
/**
 * Descargas Grid Loop
 * @package winduu
 */
$query     = $args['query'] ?? $wp_query;
$descargas = $query->posts ?? [];
?>

<?php if (!empty($descargas)) : ?>

  <div class="blog-archive__grid blog-archive__grid--descargas">
    <?php foreach ($descargas as $post) : ?>
      <?php setup_postdata($post); ?>
      <?php get_template_part('template-parts/descargas/card'); ?>
    <?php endforeach; ?>
  </div>

  <?php foreach ($descargas as $post) : ?>
    <?php setup_postdata($post); ?>
    <?php
      $archivo_url = get_post_meta(get_the_ID(), '_descarga_archivo_url', true);
      if ($archivo_url) :
        get_template_part('template-parts/components/COM14b-modal-descarga', null, [
          'modal_id'    => 'modal-descarga-' . get_the_ID(),
          'archivo_url' => $archivo_url,
          'title'       => 'Recibe "' . get_the_title() . '" en tu correo',
        ]);
      endif;
    ?>
  <?php endforeach; ?>

  <?php wp_reset_postdata(); ?>

  <?php
    $pagination_links = paginate_links([
      'total'     => $query->max_num_pages,
      'current'   => max(1, get_query_var('paged')),
      'mid_size'  => 2,
      'prev_text' => '<span class="blog-archive__pagination-arrow" aria-hidden="true"><svg class="icon-arrow-more" width="16.67" height="11.33" viewBox="0 0 16.67 11.33" xmlns="http://www.w3.org/2000/svg" fill="none"><path d="M0 5.665H15M15 5.665L10.5 1M15 5.665L10.5 10.33" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>',
      'next_text' => '<span class="blog-archive__pagination-arrow" aria-hidden="true"><svg class="icon-arrow-more" width="16.67" height="11.33" viewBox="0 0 16.67 11.33" xmlns="http://www.w3.org/2000/svg" fill="none"><path d="M0 5.665H15M15 5.665L10.5 1M15 5.665L10.5 10.33" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>',
      'type'      => 'array',
    ]);
  ?>

  <?php if (!empty($pagination_links)) : ?>
    <nav class="blog-archive__pagination" aria-label="<?php esc_attr_e('Paginación', 'winduu'); ?>">
      <div class="nav-links">
        <?php foreach ($pagination_links as $link) : ?>
          <?php
            $link = preg_replace_callback('/>(\\d+)</', function ($matches) {
              return '>' . str_pad((string)(int)$matches[1], 2, '0', STR_PAD_LEFT) . '<';
            }, $link);
            echo $link;
          ?>
        <?php endforeach; ?>
      </div>
    </nav>
  <?php endif; ?>

<?php else : ?>

  <p class="blog-archive__empty">No hay descargas disponibles.</p>

<?php endif; ?>

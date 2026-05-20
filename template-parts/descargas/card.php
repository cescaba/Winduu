<?php
/**
 * Descarga Card
 * @package winduu
 */
$post_id     = get_the_ID();
$archivo_url = get_post_meta($post_id, '_descarga_archivo_url', true);
$categorias  = get_the_terms($post_id, 'descarga_etiqueta');
$categoria   = (!is_wp_error($categorias) && !empty($categorias)) ? $categorias[0]->name : '';
$modal_id    = 'modal-descarga-' . $post_id;
?>

<article class="com-blog-cards__card">
  <div class="com-blog-cards__media">
    <?php if (has_post_thumbnail()) : ?>
      <?php the_post_thumbnail('large', ['class' => 'com-blog-cards__img', 'loading' => 'lazy']); ?>
    <?php else : ?>
      <div class="com-blog-cards__img com-blog-cards__img--placeholder"></div>
    <?php endif; ?>
  </div>
  <div class="com-blog-cards__info">
    <?php if ($categoria) : ?>
      <p class="com-blog-cards__date"><?php echo esc_html(mb_strtoupper($categoria, 'UTF-8')); ?></p>
    <?php endif; ?>

    <p class="com-blog-cards__h3"><a><?php the_title(); ?></a></p>

    <p class="com-blog-cards__excerpt">
      <?php
        $excerpt = trim(wp_strip_all_tags(get_the_excerpt()));
        if (mb_strlen($excerpt, 'UTF-8') > 72) {
          $excerpt = rtrim(mb_substr($excerpt, 0, 72, 'UTF-8')) . '...';
        }
        echo esc_html($excerpt);
      ?>
    </p>

    <?php if ($archivo_url) : ?>
      <button type="button" class="com-blog-cards__more" data-com14-open="<?php echo esc_attr($modal_id); ?>">
        Descargar <span aria-hidden="true"><svg
          class="icon-arrow-more"
          width="16.67"
          height="11.33"
          viewBox="0 0 16.67 11.33"
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
        >
          <path
            d="M0 5.665H15M15 5.665L10.5 1M15 5.665L10.5 10.33"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg></span>
      </button>
    <?php endif; ?>
  </div>
</article>


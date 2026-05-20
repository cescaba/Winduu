<?php
/**
 * COM12 - Blog Cards
 * Uso con IDs:
 * get_template_part('template-parts/components/COM12-blog-cards', null, [
 *   'ids'   => [12,34,56],
 *   'title' => 'Novedades Winduu<br>que ven la luz',
 *   'related_label' => 'Artículos relacionados'
 * ]);
 * Uso sin IDs (últimos posts):
 * get_template_part('template-parts/components/COM12-blog-cards', null, [
 *   'count' => 3,
 *   'title' => 'Novedades Winduu<br>que ven la luz',
 *   'show_related' => true
 * ]);
 */

$ids   = isset($args['ids']) && is_array($args['ids']) ? array_map('intval', $args['ids']) : [];
$title = $args['title'] ?? 'Novedades Winduu<br>que ven la luz';
$related_label = null;
if (isset($args['related_label']) && is_string($args['related_label'])) {
  $related_label = $args['related_label'];
} elseif (!empty($args['show_related'])) {
  $related_label = 'Artículos relacionados';
}
$count = isset($args['count']) ? (int) $args['count'] : 3;
if ($count < 1) {
  $count = 3;
}

$query_args = [
  'post_type'           => 'post',
  'post_status'         => 'publish',
  'ignore_sticky_posts' => true,
];

if (!empty($ids)) {
  $query_args['posts_per_page'] = count($ids);
  $query_args['post__in'] = $ids;
  $query_args['orderby'] = 'post__in'; // respeta el orden del array
} else {
  $query_args['posts_per_page'] = $count;
  $query_args['orderby'] = 'date';
  $query_args['order'] = 'ASC';
}

$q = new WP_Query($query_args);

if (!$q->have_posts()) return;
?>

<section class="com-blog-cards" data-header-theme="dark">
  <div class="com-blog-cards__header">
    <h2 class="com-blog-cards__title"><?php echo wp_kses_post($title); ?></h2>
  </div>

  <div class="com-blog-cards__slider js-com12-slider swiper">
    <div class="swiper-wrapper">
    <?php while ($q->have_posts()) : $q->the_post(); ?>
      <article class="com-blog-cards__card swiper-slide">
        <a class="com-blog-cards__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
          <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large', ['class' => 'com-blog-cards__img', 'loading' => 'lazy']); ?>
          <?php else : ?>
            <div class="com-blog-cards__img com-blog-cards__img--placeholder"></div>
          <?php endif; ?>

        </a>
        <div class="com-blog-cards__info">
            <p class="com-blog-cards__date">
            <?php
                $date = date_i18n('j \d\e F \d\e Y', get_the_time('U'));
                echo esc_html(mb_strtoupper($date, 'UTF-8'));
            ?>
            </p>

            <p class="com-blog-cards__h3">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </p>

        <p class="com-blog-cards__excerpt">
          <?php
            $excerpt = trim(wp_strip_all_tags(get_the_excerpt()));
            if (mb_strlen($excerpt, 'UTF-8') > 72) {
              $excerpt = rtrim(mb_substr($excerpt, 0, 72, 'UTF-8')) . '...';
            }
            echo esc_html($excerpt);
          ?>
        </p>

            <a class="com-blog-cards__more" href="<?php the_permalink(); ?>">
            Leer más <span aria-hidden="true"><svg 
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
</svg>
</span>
            </a>
        </div>
      </article>
    <?php endwhile; wp_reset_postdata(); ?>
    </div>
    <button class="com-blog-cards__nav-button com-blog-cards__nav-button--prev" aria-label="Anterior">
      <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.750327 6.41797L17.417 6.41797" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.41699 12.084L0.750326 6.41732L6.41699 0.750652" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <button class="com-blog-cards__nav-button com-blog-cards__nav-button--next" aria-label="Siguiente">
      <svg width="17" height="13" viewBox="0 0 17 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.2262 6.01172L0.75 6.01172" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.9639 0.75L16.2258 6.01191L10.9639 11.2738" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
  </div>
</section>

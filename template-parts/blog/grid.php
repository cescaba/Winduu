<?php
/**
 * Blog Grid Loop
 * @package winduu
 */
?>

<?php
global $wp_query;
$blog_posts = $wp_query->posts ?? [];
?>

<?php if (!empty($blog_posts)) : ?>

  <div class="blog-archive__grid">
    <?php foreach ($blog_posts as $post) : ?>
      <?php setup_postdata($post); ?>
      <?php get_template_part('template-parts/blog/card'); ?>
    <?php endforeach; ?>
  </div>

  <?php wp_reset_postdata(); ?>

  <?php if (count($blog_posts) > 3) : ?>
    <div class="blog-archive__compact winduu-single__related-list">
      <?php foreach (array_slice($blog_posts, 3) as $post) : ?>
        <?php setup_postdata($post); ?>
        <article class="winduu-single__related-card">
          <a class="winduu-single__related-media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
            <?php if (has_post_thumbnail()) : ?>
              <?php the_post_thumbnail('thumbnail', ['class' => 'winduu-single__related-img', 'loading' => 'lazy']); ?>
            <?php else : ?>
              <div class="winduu-single__related-img winduu-single__related-img--placeholder"></div>
            <?php endif; ?>
          </a>
          <div class="winduu-single__related-info">
            <p class="winduu-single__related-date">
              <?php
                $date = date_i18n('j \\d\\e F \\d\\e Y', get_the_time('U'));
                echo esc_html(mb_strtoupper($date, 'UTF-8'));
              ?>
            </p>
            <h3 class="winduu-single__related-h3">
              <a href="<?php the_permalink(); ?>">
                <?php
                  $title = trim(wp_strip_all_tags(get_the_title()));
                  if (mb_strlen($title, 'UTF-8') > 23) {
                    $title = rtrim(mb_substr($title, 0, 23, 'UTF-8')) . '...';
                  }
                  echo esc_html($title);
                ?>
              </a>
            </h3>
            <a class="winduu-single__related-more" href="<?php the_permalink(); ?>">
              Leer más<span aria-hidden="true"><svg class="icon-arrow-more" width="16.67" height="11.32" viewBox="0 0 16.67 11.33" xmlns="http://www.w3.org/2000/svg" fill="none">
                  <path d="M0 5.665H15M15 5.665L10.5 1M15 5.665L10.5 10.33" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php wp_reset_postdata(); ?>
  <?php endif; ?>

  <?php
    global $wp_query;
    $pagination_links = paginate_links([
      'total' => $wp_query->max_num_pages,
      'current' => max(1, get_query_var('paged')),
      'mid_size'  => 2,
      'prev_text' => '<span class="blog-archive__pagination-arrow" aria-hidden="true"><svg class="icon-arrow-more" width="16.67" height="11.33" viewBox="0 0 16.67 11.33" xmlns="http://www.w3.org/2000/svg" fill="none"><path d="M0 5.665H15M15 5.665L10.5 1M15 5.665L10.5 10.33" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>',
      'next_text' => '<span class="blog-archive__pagination-arrow" aria-hidden="true"><svg class="icon-arrow-more" width="16.67" height="11.33" viewBox="0 0 16.67 11.33" xmlns="http://www.w3.org/2000/svg" fill="none"><path d="M0 5.665H15M15 5.665L10.5 1M15 5.665L10.5 10.33" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>',
      'type' => 'array',
    ]);
  ?>

  <?php if (!empty($pagination_links)) : ?>
    <nav class="blog-archive__pagination" aria-label="<?php esc_attr_e('Paginación', 'winduu'); ?>">
      <div class="nav-links">
        <?php foreach ($pagination_links as $link) : ?>
          <?php
            $link = preg_replace_callback('/>(\\d+)</', function ($matches) {
              $num = (int) $matches[1];
              return '>' . str_pad((string) $num, 2, '0', STR_PAD_LEFT) . '<';
            }, $link);
            echo $link;
          ?>
        <?php endforeach; ?>
      </div>
    </nav>
  <?php endif; ?>

<?php else : ?>

  <p class="blog-archive__empty">
    No hay entradas disponibles.
  </p>

<?php endif; ?>

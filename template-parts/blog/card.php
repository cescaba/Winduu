<?php
/**
 * Blog Card
 * @package winduu
 */
?>

<article class="com-blog-cards__card">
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
        $date = date_i18n('j \\d\\e F \\d\\e Y', get_the_time('U'));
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
      </svg></span>
    </a>
  </div>
</article>

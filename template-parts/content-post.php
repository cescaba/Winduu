<article id="post-<?php the_ID(); ?>" <?php post_class('winduu-single'); ?>>
    <div class="container">
        <div class="winduu-single__spacetop" data-header-theme="dark"></div>
        <div class="winduu-single__header">
            <div class="winduu-single__header_left">
                <p class="winduu-single__date">
                    <?php
                    $date = date_i18n('j \d\e F \d\e Y', get_the_date('U'));
                    echo esc_html(mb_strtoupper($date, 'UTF-8'));
                    ?>
                </p>
                <h1 class="winduu-single__title"><?php the_title(); ?></h1>
                <p class="winduu-single__excerpt"><?php echo get_the_excerpt(); ?></p>
            </div>
            <?php
            $thumb_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
            $right_classes = 'winduu-single__header_right';
            $right_style = '';
            if ($thumb_url) {
                $right_style = ' style="background-image:url(' . esc_url($thumb_url) . ');"';
            } else {
                $right_classes .= ' winduu-single__header_right--placeholder';
            }
            ?>
            <div class="<?php echo esc_attr($right_classes); ?>" <?php echo $right_style; ?>></div>
        </div>
        <div class="winduu-single__content" data-header-theme="dark">
            <div class="winduu-single__content_left"></div>
            <div class="winduu-single__content_right"><?php the_content(); ?></div>
        </div>

        <?php
        // ✅ IMAGEN FINAL (tu campo)
        $img_id = (int) get_post_meta(get_the_ID(), '_winduu_imagen_final_id', true);

        if ($img_id): ?>
            <div class="winduu-single__image-final">
                <figure class="winduu-single__final-image">
                    <?php echo wp_get_attachment_image($img_id, 'full', false, [
                        'loading' => 'lazy',
                        'decoding' => 'async',
                    ]); ?>
                </figure>
            </div>
        <?php endif; ?>
        <div class="winduu-single__blog-desktop">
            <?php get_template_part('template-parts/components/COM12-blog-cards', null, [
                'title' => 'Artículos relacionados',
                'show_related' => true
            ]); ?>
        </div>
            		<div class="espacio-arriba-page" data-header-theme="dark"></div>

        <div class="winduu-single__blog-movil">
            <?php
            $related_q = new WP_Query([
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => 3,
                'post__not_in' => [get_the_ID()],
                'ignore_sticky_posts' => true,
            ]);
            if ($related_q->have_posts()): ?>
                <h2 class="winduu-single__related-title">Artículos relacionados</h2>
                <div class="winduu-single__related-list">
                    <?php while ($related_q->have_posts()):
                        $related_q->the_post(); ?>
                        <article class="winduu-single__related-card">
                            <a class="winduu-single__related-media" href="<?php the_permalink(); ?>"
                                aria-label="<?php echo esc_attr(get_the_title()); ?>">
                                <?php if (has_post_thumbnail()): ?>
                                    <?php the_post_thumbnail('thumbnail', ['class' => 'winduu-single__related-img', 'loading' => 'lazy']); ?>
                                <?php else: ?>
                                    <div class="winduu-single__related-img winduu-single__related-img--placeholder"></div>
                                <?php endif; ?>
                            </a>
                            <div class="winduu-single__related-info">
                                <p class="winduu-single__related-date">
                                    <?php
                                    $date = date_i18n('j \d\e F \d\e Y', get_the_time('U'));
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
                                    Leer más<span aria-hidden="true"><svg class="icon-arrow-more" width="16.67" height="11.32"
                                            viewBox="0 0 16.67 11.33" xmlns="http://www.w3.org/2000/svg" fill="none">
                                            <path d="M0 5.665H15M15 5.665L10.5 1M15 5.665L10.5 10.33" stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </article>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

</article>
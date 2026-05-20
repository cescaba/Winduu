<?php
/**
 * COM24 - Glosario
 *
 * Uso:
 * get_template_part('template-parts/components/COM24-Glosario', null, [
 *   'title' => 'Glosario',
 *   'term_label' => 'Término',
 *   'definition_label' => 'Definición',
 *   'open_first_mobile' => false,
 *   'items' => [
 *     ['term' => '...', 'definition' => '...'],
 *   ],
 * ]);
 */

$title = isset($args['title']) ? (string) $args['title'] : 'Glosario';
$term_label = isset($args['term_label']) ? (string) $args['term_label'] : 'Término';
$definition_label = isset($args['definition_label']) ? (string) $args['definition_label'] : 'Definición';
$open_first_mobile = !empty($args['open_first_mobile']);
$items = isset($args['items']) && is_array($args['items']) ? $args['items'] : [];

$normalized_items = [];
foreach ($items as $item) {
    if (!is_array($item)) {
        continue;
    }

    $term = isset($item['term']) ? trim((string) $item['term']) : '';
    $definition = isset($item['definition']) ? trim((string) $item['definition']) : '';

    if ($term === '' || $definition === '') {
        continue;
    }

    $normalized_items[] = [
        'term' => $term,
        'definition' => $definition,
    ];
}

if (empty($normalized_items)) {
    return;
}
?>

<section class="COM24-Glosario" data-header-theme="dark">
    <div class="container">
        <h2 class="COM24-Glosario__title"><?php echo esc_html($title); ?></h2>

        <div class="COM24-Glosario__desktop" aria-hidden="false">
            <div class="COM24-Glosario__head">
                <span class="COM24-Glosario__head-term"><?php echo esc_html($term_label); ?></span>
                <span class="COM24-Glosario__head-definition"><?php echo esc_html($definition_label); ?></span>
            </div>

            <div class="COM24-Glosario__rows">
                <?php foreach ($normalized_items as $item) : ?>
                    <article class="COM24-Glosario__row">
                        <h3 class="COM24-Glosario__term"><?php echo esc_html($item['term']); ?></h3>
                        <p class="COM24-Glosario__definition"><?php echo esc_html($item['definition']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="COM24-Glosario__mobile js-com24-glosario" data-com24-glosario>
            <?php foreach ($normalized_items as $index => $item) :
                $is_open = $open_first_mobile && $index === 0;
                $item_id = 'com24-glosario-' . get_the_ID() . '-' . $index;
                ?>
                <div class="COM24-Glosario__item<?php echo $is_open ? ' is-open' : ''; ?>">
                    <button
                        class="COM24-Glosario__question"
                        type="button"
                        aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
                        aria-controls="<?php echo esc_attr($item_id); ?>">
                        <span class="COM24-Glosario__question-text"><?php echo esc_html($item['term']); ?></span>
                        <span class="COM24-Glosario__icon" aria-hidden="true">
                            <svg width="17" height="9" viewBox="0 0 17 9" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                <path d="M16.0781 0.75L8.41312 7.7904L0.748125 0.749999" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </button>

                    <div id="<?php echo esc_attr($item_id); ?>" class="COM24-Glosario__answer">
                        <p><?php echo esc_html($item['definition']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
/**
 * Componente: Feature Cards (blur + fondo)
 *
 * @param string $args['title']        Título principal
 * @param string $args['subtitle']     Subtítulo (opcional)
 * @param int    $args['columns']      Columnas (1-3). Si no se pasa, se calcula según cantidad de cards.
 * @param array  $args['cards']        Cards:
 *                                    - title (required)
 *                                    - description (optional)
 *                                    - image (required) URL fondo
 */

$title = $args['title'] ?? '';
$subtitle = $args['subtitle'] ?? '';
$cards = $args['cards'] ?? [];

if (empty($cards)) return;

$count = count($cards);
$columns = (int) ($args['columns'] ?? 0);
if ($columns < 1 || $columns > 3) {
    $columns = min(3, max(1, $count));
}

$section_classes = 'COM02-cartas-transparentes COM02-cartas-transparentes--columns-' . $columns;
?>

<section data-header-theme="dark" class="<?php echo esc_attr($section_classes); ?>">
    <div class="container">
        <?php if (!empty($title) || !empty($subtitle)) : ?>
            <div class="COM02-cartas-transparentes__header">
                <?php if (!empty($title)) : ?>
                    <h2 class="COM02-cartas-transparentes__title"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>
                <?php if (!empty($subtitle)) : ?>
                    <p class="COM02-cartas-transparentes__subtitle"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="COM02-cartas-transparentes__grid">
            <?php foreach ($cards as $card) : ?>
                <?php
                $card_title = $card['title'] ?? '';
                $card_description = $card['description'] ?? '';
                $card_image = $card['image'] ?? '';
                ?>

                <article class="COM02-cartas-transparentes__card" style="background-image: url('<?php echo esc_url($card_image); ?>');">
                    <div class="COM02-cartas-transparentes__card-content">
                        <?php if (!empty($card_title)) : ?>
                            <h3 class="COM02-cartas-transparentes__card-title"><?php echo esc_html($card_title); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($card_description)) : ?>
                            <p class="COM02-cartas-transparentes__card-description"><?php echo esc_html($card_description); ?></p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

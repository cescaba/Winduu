<?php
/**
 * Componente: COM13 - Cartas Descubre
 *
 * @param string $args['title']        Título principal
 * @param string $args['subtitle']     Subtítulo (opcional)
 * @param array  $args['cards']        Cards (máximo 2):
 *                                    - title (required)
 *                                    - description (optional)
 *                                    - image (required) URL fondo
 *                                    - link (optional) URL botón
 */

$title = $args['title'] ?? '';
$subtitle = $args['subtitle'] ?? '';
$cards = $args['cards'] ?? [];

if (empty($cards)) {
    return;
}

$cards = array_slice($cards, 0, 2);

$resolve_link = static function (array $card): string {
    if (isset($card['page_template']) && $card['page_template'] !== '') {
        $pages = get_posts([
            'post_type'      => 'page',
            'posts_per_page' => 1,
            'meta_key'       => '_wp_page_template',
            'meta_value'     => $card['page_template'],
        ]);
        if (!empty($pages)) {
            return get_permalink($pages[0]->ID);
        }
    }
    return isset($card['link']) ? (string) $card['link'] : '';
};
?>

<section data-header-theme="dark" class="COM13-cartas-descubre">
    <div class="container">
        <?php if (!empty($title) || !empty($subtitle)) : ?>
            <div class="COM13-cartas-descubre__header">
                <?php if (!empty($title)) : ?>
                    <h2 class="COM13-cartas-descubre__title"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>
                <?php if (!empty($subtitle)) : ?>
                    <p class="COM13-cartas-descubre__subtitle"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="COM13-cartas-descubre__grid" data-header-theme="light">
            <?php foreach ($cards as $card) : ?>
                <?php
                $card_title = $card['title'] ?? '';
                $card_description = $card['description'] ?? '';
                $card_image = $card['image'] ?? '';
                $card_link = $resolve_link($card);
                ?>

                <article class="COM13-cartas-descubre__card" style="background-image: url('<?php echo esc_url($card_image); ?>');">
                    <div class="COM13-cartas-descubre__card-content">
                        <?php if (!empty($card_title)) : ?>
                            <h3 class="COM13-cartas-descubre__card-title"><?php echo esc_html($card_title); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($card_description)) : ?>
                            <p class="COM13-cartas-descubre__card-description"><?php echo esc_html($card_description); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($card_link)) : ?>
                        <a class="COM13-cartas-descubre__card-button" href="<?php echo esc_url($card_link); ?>" aria-label="<?php echo esc_attr($card_title ?: __('Descubrir', 'winduu')); ?>">
                            <svg class="icon-arrow-more" viewBox="0 0 15.48 10.52" xmlns="http://www.w3.org/2000/svg" fill="none">
                                <path d="M0 5.665H15M15 5.665L10.5 1M15 5.665L10.5 10.33" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

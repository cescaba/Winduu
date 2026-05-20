<?php
/**
 * Componente: Tarjeta de Testimonio
 *
 * @param string $args['rating']       Rating (1-5)
 * @param string $args['title']        Título del testimonio
 * @param string $args['description']  Descripción del testimonio
 * @param string $args['long_description'] Descripción larga para el modal
 * @param string $args['long-description'] Alias de long_description
 * @param string $args['card_color']   Color de fondo de la tarjeta
 * @param string $args['card-color']   Alias de card_color
 * @param bool   $args['oscuro']       Variante oscura del botón +
 * @param string $args['author']       Nombre del autor
 * @param string $args['date']         Fecha del testimonio
 */

$rating = floatval($args['rating'] ?? 5);
$title = $args['title'] ?? '';
$description = $args['description'] ?? '';
$long_description = $args['long_description'] ?? ($args['long-description'] ?? $description);
$author = $args['author'] ?? '';
$date = $args['date'] ?? '';
$card_color = trim((string) ($args['card_color'] ?? ($args['card-color'] ?? '')));
$is_dark_button = !empty($args['oscuro']);
$card_style_attr = '';

if ($card_color !== '') {
    $card_style_attr = ' style="--com04-card-bg:' . esc_attr($card_color) . ';"';
}

if (empty($title)) return;

$card_classes = 'COM04-testimonial-card';
if ($is_dark_button) {
    $card_classes .= ' COM04-testimonial-card--oscuro';
}
?>

<article class="<?php echo esc_attr($card_classes); ?>"
    data-rating="<?php echo esc_attr($args['rating'] ?? $rating); ?>"
    data-long-description="<?php echo esc_attr($long_description); ?>"<?php echo $card_style_attr; ?>>
    <div class="COM04-testimonial-card__content">
        <div class="COM04-testimonial-card__header">
            <div class="COM04-testimonial-card__rating">
                    <?php
                    $full = floor($rating);
                    $half = ($rating - $full) >= 0.5 ? 1 : 0;
                    $empty = 5 - $full - $half;

                    // full stars
                    for ($i = 0; $i < $full; $i++) : ?>
                        <span class="COM04-testimonial-card__star COM04-testimonial-card__star--filled star star--filled">
                            <svg width="22" height="22" viewBox="0 0 22 22" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M11 0L13.4697 8.14322H22L15.2651 13.1716L17.7349 21.3148L11 16.2864L4.26512 21.3148L6.73488 13.1716L0 8.14322H8.53035L11 0Z"/></svg>
                        </span>
                    <?php endfor;

                    // half star
                    if ($half) : ?>
                        <span class="COM04-testimonial-card__star star star--half">
                            <span class="star__empty"><svg width="22" height="22" viewBox="0 0 22 22" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M11 0L13.4697 8.14322H22L15.2651 13.1716L17.7349 21.3148L11 16.2864L4.26512 21.3148L6.73488 13.1716L0 8.14322H8.53035L11 0Z"/></svg></span>
                            <span class="star__fill"><svg width="22" height="22" viewBox="0 0 22 22" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M11 0L13.4697 8.14322H22L15.2651 13.1716L17.7349 21.3148L11 16.2864L4.26512 21.3148L6.73488 13.1716L0 8.14322H8.53035L11 0Z"/></svg></span>
                        </span>
                    <?php endif;

                    // empty stars
                    for ($j = 0; $j < $empty; $j++) : ?>
                        <span class="COM04-testimonial-card__star COM04-testimonial-card__star--empty star star--empty">
                            <svg width="22" height="22" viewBox="0 0 22 22" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M11 0L13.4697 8.14322H22L15.2651 13.1716L17.7349 21.3148L11 16.2864L4.26512 21.3148L6.73488 13.1716L0 8.14322H8.53035L11 0Z"/></svg>
                        </span>
                    <?php endfor; ?>
                </div>
                        <div class="COM04-testimonial-card__body">
            <h3 class="COM04-testimonial-card__title"><?php echo esc_html($title); ?></h3>
            <?php if (!empty($description)) : ?>
                <p class="COM04-testimonial-card__description"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </div>
        </div>



        <div class="COM04-testimonial-card__footer">
            <div class="COM04-testimonial-card__footer-left">
                <?php if (!empty($author)) : ?>
                    <span class="COM04-testimonial-card__author"><?php echo esc_html($author); ?></span>
                <?php endif; ?>
                <?php if (!empty($date)) : ?>
                    <span class="COM04-testimonial-card__date"><?php echo esc_html($date); ?></span>
                <?php endif; ?>
            </div>
            <button class="COM04-testimonial-card__button" type="button" aria-label="Ver más">
<svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M8.5 2.88867V13.1109" stroke="currentColor" stroke-linecap="square" stroke-linejoin="round"/>
<path d="M3.06934 8H13.9304" stroke="currentColor" stroke-linecap="square" stroke-linejoin="round"/>
</svg>

            </button>
        </div>
    </div>
</article>

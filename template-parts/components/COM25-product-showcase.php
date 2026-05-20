<?php
// COM11 - Product Showcase
$accent_color = $args['color'] ?? '#C1F945';
$main_title   = $args['title'] ?? 'Manillas';
$main_intro   = $args['intro'] ?? '';
$color_tags   = $args['color_tags'] ?? []; // [['name', 'slug', 'hex', 'text_black']]
$products     = $args['products'] ?? [];   // [['name', 'images' => ['slug' => 'url']]]

$default_color = $color_tags[0]['slug'] ?? '';
$section_style_vars = ['--accent: ' . $accent_color];
?>

<section class="product-showcase" data-header-theme="dark" style="<?php echo esc_attr(implode('; ', $section_style_vars)); ?>;">
    <div class="container">
        <header class="product-showcase__header">
            <h2 class="product-showcase__title"><?php echo esc_html($main_title); ?></h2>
            <p class="product-showcase__intro"><?php echo esc_html($main_intro); ?></p>
        </header>

        <div class="product-showcase__tags-wrapper">
            <span class="product-showcase__label">COLORES</span>
            <div class="product-showcase__tags">
                <?php foreach ($color_tags as $tag) : 
                    $tag_border = (!empty($tag['has_border']) && $tag['has_border']) ? ' tag-color--bordered' : '';
                    $tag_text   = (!empty($tag['text_black']) && $tag['text_black']) ? ' tag-color--text-black' : '';
                ?>
                    <span class="tag-color<?php echo $tag_border . $tag_text; ?>" style="background-color: <?php echo esc_attr($tag['hex']); ?>;">
                        <?php echo esc_html($tag['name']); ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>

        <?php
        $count = count($products);
        $grid_class = ($count >= 3) ? 'product-showcase__grid--3' : 'product-showcase__grid--2';
        ?>

        <div class="product-showcase__grid <?php echo $grid_class; ?>">
            <?php foreach ($products as $product) : ?>
                <div class="product-card">
                    <div class="product-card__gallery">
                      <?php foreach ($product['images'] as $slug => $img_data) : 
                          $is_dark = isset($img_data['badge_dark']) && $img_data['badge_dark'] === true;
                          $badge_class = $is_dark ? ' product-card__badge--dark' : '';
                      ?>
                          <div class="product-card__image" 
                              data-color-view="<?php echo esc_attr($slug); ?>" 
                              style="background-image: url('<?php echo esc_url($img_data['url']); ?>'); <?php echo ($slug !== $default_color) ? 'display:none;' : ''; ?>">
                              
                              <span class="product-card__badge<?php echo $badge_class; ?>">
                                  <?php echo esc_html($product['name']); ?>
                              </span>
                          </div>
                      <?php endforeach; ?>
                  </div>

                    <div class="product-card__controls">
                        <?php foreach ($color_tags as $index => $color) : ?>
                            <button class="dot-btn <?php echo ($index === 0) ? 'is-active' : ''; ?>" 
                                    aria-label="Ver color <?php echo esc_attr($color['name']); ?>"
                                    data-target-color="<?php echo esc_attr($color['slug']); ?>"
                                    style="background-color: <?php echo esc_attr($color['hex']); ?>;">
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
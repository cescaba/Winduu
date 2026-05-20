<?php
// COM12 - Panels Showcase
$accent_color = $args['color'] ?? '#C1F945';
$main_title   = $args['title'] ?? 'Paneles';
$main_intro   = $args['intro'] ?? '';
$categories   = $args['categories'] ?? []; // ['slug' => 'Nombre']
$panels       = $args['panels'] ?? [];     // [['name', 'category_slug', 'category_name', 'img', 'is_standard']]

$section_style_vars = ['--accent: ' . $accent_color];
?>

<section class="panels-showcase" data-header-theme="dark" style="<?php echo esc_attr(implode('; ', $section_style_vars)); ?>;">
    <div class="container contenedor-paddings">
        <header class="panels-showcase__header">
            <h2 class="panels-showcase__title"><?php echo esc_html($main_title); ?></h2>
            <?php if ($main_intro) : ?>
                <p class="panels-showcase__intro"><?php echo esc_html($main_intro); ?></p>
            <?php endif; ?>
        </header>

        <div class="panels-showcase__layout">
            <aside class="panels-showcase__sidebar">
                <div class="filter-menu">
                    <div class="filter-menu__label">CATEGORÍAS</div>
                    <ul class="filter-menu__list">
                        <li class="filter-menu__item"><button class="filter-menu__btn is-active" data-panel-filter="all">Todas</button></li>
                        <?php foreach ($categories as $slug => $name) : ?>
                            <li class="filter-menu__item"><button class="filter-menu__btn" data-panel-filter="<?php echo esc_attr($slug); ?>"><?php echo esc_html($name); ?></button></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>

            <main class="panels-showcase__scroll-area">
                <div class="panels-grid">
                    <?php foreach ($panels as $panel) : ?>
                        <div class="panel-card" data-category="<?php echo esc_attr($panel['category_slug']); ?>">
                            <div class="panel-card__image-container">
                                <img src="<?php echo esc_url($panel['img']); ?>" alt="<?php echo esc_attr($panel['name']); ?>" class="panel-card__img">
                            </div>
                            <div class="panel-card__info">
                                <span class="panel-card__category"><?php echo esc_html($panel['category_name']); ?></span>
                                <h4 class="panel-card__name"><?php echo esc_html($panel['name']); ?></h4>
                                <?php if (!empty($panel['is_standard'])) : ?>
                                    <span class="panel-card__tag">PANEL ESTÁNDAR</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </main>
        </div>
    </div>
</section>
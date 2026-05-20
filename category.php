<?php
get_header();

$current_category = get_queried_object();
?>
<div class="site-content">
	<section class="blog-archive container">
		<main id="primary" class="site-main">
			<header class="blog-archive__header">
				<h1 class="blog-archive__title">
					<?php single_cat_title(); ?>
				</h1>
				<nav class="blog-archive__filters" aria-label="<?php esc_attr_e('Filtros de blog', 'winduu'); ?>">
					<span class="blog-archive__filters-label">Categorías</span>
					<div class="blog-archive__filters-list">
						<a class="blog-archive__filter" href="<?php echo esc_url(get_post_type_archive_link('post') ?: home_url('/')); ?>">TODAS</a>
						<?php foreach (get_categories(['hide_empty' => false]) as $category) : ?>
							<?php $is_active = $current_category && (int) $category->term_id === (int) $current_category->term_id; ?>
							<a class="blog-archive__filter<?php echo $is_active ? ' is-active' : ''; ?>" href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
								<?php echo esc_html($category->name); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</nav>
			</header>

			<?php get_template_part('template-parts/blog/grid'); ?>
		</main>
	</section>
</div>
<?php
get_footer();

<?php
/**
 * The sidebar template for PK Developer theme.
 *
 * Displays the blog sidebar widget area.
 *
 * @package PK_Developer
 */
?>

<aside class="sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Blog Sidebar', 'pk-developer' ); ?>">
	<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>

		<?php dynamic_sidebar( 'blog-sidebar' ); ?>

	<?php else : ?>

		<div class="widget widget_search">
			<h2 class="widget__title"><?php esc_html_e( 'Search', 'pk-developer' ); ?></h2>
			<?php get_search_form(); ?>
		</div>

	<?php endif; ?>
</aside><!-- .sidebar -->

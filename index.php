<?php
/**
 * The main index template for PK Developer theme.
 *
 * This is the fallback template used when no more specific template is available.
 *
 * @package PK_Developer
 */

get_header();
?>

<div class="container">
	<div class="blog-layout">

		<div class="blog-layout__content">
			<?php if ( have_posts() ) : ?>

				<?php if ( is_home() && ! is_front_page() ) : ?>
					<header class="page-header">
						<h1 class="page-header__title"><?php single_post_title(); ?></h1>
					</header>
				<?php endif; ?>

				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content' );
				endwhile;
				?>

				<?php
				the_posts_pagination(
					array(
						'mid_size'           => 2,
						'prev_text'          => esc_html__( '&laquo; Previous', 'pk-developer' ),
						'next_text'          => esc_html__( 'Next &raquo;', 'pk-developer' ),
						'aria_label'         => esc_attr__( 'Posts pagination', 'pk-developer' ),
						'class'              => 'pagination',
					)
				);
				?>

			<?php else : ?>

				<?php get_template_part( 'template-parts/content', 'none' ); ?>

			<?php endif; ?>
		</div><!-- .blog-layout__content -->

		<div class="blog-layout__sidebar">
			<?php get_sidebar(); ?>
		</div><!-- .blog-layout__sidebar -->

	</div><!-- .blog-layout -->
</div><!-- .container -->

<?php
get_footer();

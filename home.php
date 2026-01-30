<?php
/**
 * Blog Posts Index
 * @package PK_Developer
 */

get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php esc_html_e( 'Blog', 'pk-developer' ); ?></h1>
        <p class="page-hero__subtitle"><?php esc_html_e( 'WordPress tips, tutorials, and insights from my development experience.', 'pk-developer' ); ?></p>
    </div>
</section>

<div class="container">
    <div class="blog-layout">
        <div class="blog-layout__content">
            <?php if ( have_posts() ) : ?>
                <div class="blog-grid">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php get_template_part( 'template-parts/content' ); ?>
                    <?php endwhile; ?>
                </div>
                <?php the_posts_pagination( array(
                    'mid_size'   => 2,
                    'prev_text'  => '&larr; ' . esc_html__( 'Previous', 'pk-developer' ),
                    'next_text'  => esc_html__( 'Next', 'pk-developer' ) . ' &rarr;',
                    'aria_label' => esc_html__( 'Posts pagination', 'pk-developer' ),
                ) ); ?>
            <?php else : ?>
                <?php get_template_part( 'template-parts/content-none' ); ?>
            <?php endif; ?>
        </div>
        <div class="blog-layout__sidebar">
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>

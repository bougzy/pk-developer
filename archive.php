<?php
/**
 * Generic Archive Template
 * @package PK_Developer
 */

get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php the_archive_title(); ?></h1>
        <?php if ( get_the_archive_description() ) : ?>
            <div class="page-hero__subtitle"><?php the_archive_description(); ?></div>
        <?php endif; ?>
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
                    'mid_size'  => 2,
                    'prev_text' => '&larr; ' . esc_html__( 'Previous', 'pk-developer' ),
                    'next_text' => esc_html__( 'Next', 'pk-developer' ) . ' &rarr;',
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

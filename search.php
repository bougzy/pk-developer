<?php
/**
 * Search Results Template
 * @package PK_Developer
 */

get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title">
            <?php printf( esc_html__( 'Search Results for: %s', 'pk-developer' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?>
        </h1>
        <p class="page-hero__subtitle">
            <?php
            global $wp_query;
            printf(
                esc_html( _n( '%d result found', '%d results found', $wp_query->found_posts, 'pk-developer' ) ),
                intval( $wp_query->found_posts )
            );
            ?>
        </p>
    </div>
</section>

<div class="container">
    <div class="blog-layout">
        <div class="blog-layout__content">
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php get_template_part( 'template-parts/content-search' ); ?>
                <?php endwhile; ?>
                <?php the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => '&larr; ' . esc_html__( 'Previous', 'pk-developer' ),
                    'next_text' => esc_html__( 'Next', 'pk-developer' ) . ' &rarr;',
                ) ); ?>
            <?php else : ?>
                <div class="no-results">
                    <h2><?php esc_html_e( 'Nothing Found', 'pk-developer' ); ?></h2>
                    <p><?php esc_html_e( 'Sorry, no results matched your search. Try different keywords.', 'pk-developer' ); ?></p>
                    <?php get_search_form(); ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="blog-layout__sidebar">
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>

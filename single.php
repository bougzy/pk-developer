<?php
/**
 * Single Post Template
 * @package PK_Developer
 */

get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
    </div>
</section>

<div class="container">
    <div class="blog-layout">
        <div class="blog-layout__content">
            <?php
            while ( have_posts() ) :
                the_post();
                get_template_part( 'template-parts/content-single' );

                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
            endwhile;
            ?>
        </div>
        <div class="blog-layout__sidebar">
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>

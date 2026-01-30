<?php
/**
 * Front Page Template
 *
 * @package PK_Developer
 */

get_header();
?>

<?php get_template_part( 'template-parts/hero' ); ?>

<?php get_template_part( 'template-parts/stats' ); ?>

<?php get_template_part( 'template-parts/featured-services' ); ?>

<section id="portfolio" class="section" aria-label="<?php esc_attr_e( 'Featured Projects', 'pk-developer' ); ?>">
    <div class="container">
        <div class="section-header" data-animate="fade-up">
            <h2 class="section-header__title"><?php esc_html_e( 'Featured Projects', 'pk-developer' ); ?></h2>
            <p class="section-header__subtitle"><?php esc_html_e( 'A selection of recent work showcasing my WordPress development expertise.', 'pk-developer' ); ?></p>
        </div>
        <div class="grid grid--3">
            <?php
            $projects = new WP_Query( array(
                'post_type'      => 'pk_project',
                'posts_per_page' => 6,
                'no_found_rows'  => true,
            ) );

            if ( $projects->have_posts() ) :
                $delay = 0;
                while ( $projects->have_posts() ) :
                    $projects->the_post();
                    ?>
                    <div data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $delay ); ?>">
                        <?php get_template_part( 'template-parts/project-card' ); ?>
                    </div>
                    <?php
                    $delay += 100;
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <p class="text-lead"><?php esc_html_e( 'Projects coming soon. Check back later!', 'pk-developer' ); ?></p>
            <?php endif; ?>
        </div>
        <div style="text-align: center; margin-top: var(--space-2xl);">
            <a href="<?php echo esc_url( get_post_type_archive_link( 'pk_project' ) ); ?>" class="btn btn--outline">
                <?php esc_html_e( 'View All Projects', 'pk-developer' ); ?>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section>

<?php get_template_part( 'template-parts/testimonials' ); ?>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php get_template_part( 'template-parts/latest-posts' ); ?>

<?php
get_footer();

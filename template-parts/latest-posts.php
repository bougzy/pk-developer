<?php
/**
 * Latest Blog Posts Section
 * @package PK_Developer
 */
$latest_posts = new WP_Query( array(
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'no_found_rows'  => true,
) );

if ( ! $latest_posts->have_posts() ) {
    return;
}
?>
<section class="section" aria-label="<?php esc_attr_e( 'Latest Blog Posts', 'pk-developer' ); ?>">
    <div class="container">
        <div class="section-header" data-animate="fade-up">
            <h2 class="section-header__title"><?php esc_html_e( 'Latest from the Blog', 'pk-developer' ); ?></h2>
            <p class="section-header__subtitle"><?php esc_html_e( 'WordPress tips, tutorials, and insights from my development experience.', 'pk-developer' ); ?></p>
        </div>
        <div class="grid grid--3">
            <?php
            $delay = 0;
            while ( $latest_posts->have_posts() ) :
                $latest_posts->the_post();
                ?>
                <div data-animate="fade-up" data-animate-delay="<?php echo esc_attr( $delay ); ?>">
                    <?php get_template_part( 'template-parts/content' ); ?>
                </div>
                <?php
                $delay += 100;
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
        <div style="text-align: center; margin-top: var(--space-2xl);">
            <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="btn btn--outline">
                <?php esc_html_e( 'View All Posts', 'pk-developer' ); ?>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section>

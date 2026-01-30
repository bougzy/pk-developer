<?php
/**
 * Testimonials Section
 * @package PK_Developer
 */
$testimonials = new WP_Query( array(
    'post_type'      => 'pk_testimonial',
    'posts_per_page' => 6,
    'no_found_rows'  => true,
) );

if ( ! $testimonials->have_posts() ) {
    return;
}
?>
<section class="testimonials section--alt" aria-label="<?php esc_attr_e( 'Client Testimonials', 'pk-developer' ); ?>">
    <div class="container">
        <div class="section-header" data-animate="fade-up">
            <h2 class="section-header__title"><?php esc_html_e( 'What Clients Say', 'pk-developer' ); ?></h2>
            <p class="section-header__subtitle"><?php esc_html_e( 'Feedback from clients I have had the pleasure of working with.', 'pk-developer' ); ?></p>
        </div>
        <div class="testimonials__slider" role="region" aria-label="<?php esc_attr_e( 'Testimonial carousel', 'pk-developer' ); ?>" aria-roledescription="carousel">
            <div class="testimonials__track">
                <?php
                $slide_index = 0;
                while ( $testimonials->have_posts() ) :
                    $testimonials->the_post();
                    ?>
                    <div class="testimonials__slide" role="tabpanel" aria-label="<?php echo esc_attr( sprintf( __( 'Testimonial %d of %d', 'pk-developer' ), $slide_index + 1, $testimonials->post_count ) ); ?>" <?php echo $slide_index > 0 ? 'hidden' : ''; ?>>
                        <?php get_template_part( 'template-parts/testimonial-card' ); ?>
                    </div>
                    <?php
                    $slide_index++;
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
            <?php if ( $testimonials->post_count > 1 ) : ?>
                <div class="testimonials__controls">
                    <button class="testimonials__btn testimonials__btn--prev" aria-label="<?php esc_attr_e( 'Previous testimonial', 'pk-developer' ); ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>
                    <div class="testimonials__dots" role="tablist" aria-label="<?php esc_attr_e( 'Testimonial navigation', 'pk-developer' ); ?>">
                        <?php for ( $i = 0; $i < $testimonials->post_count; $i++ ) : ?>
                            <button class="testimonials__dot <?php echo $i === 0 ? 'testimonials__dot--active' : ''; ?>" role="tab" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Testimonial %d', 'pk-developer' ), $i + 1 ) ); ?>" data-slide="<?php echo esc_attr( $i ); ?>"></button>
                        <?php endfor; ?>
                    </div>
                    <button class="testimonials__btn testimonials__btn--next" aria-label="<?php esc_attr_e( 'Next testimonial', 'pk-developer' ); ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

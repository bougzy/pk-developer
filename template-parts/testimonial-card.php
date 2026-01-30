<?php
/**
 * Testimonial Card
 * @package PK_Developer
 */
$role    = get_post_meta( get_the_ID(), '_pk_testimonial_role', true );
$company = get_post_meta( get_the_ID(), '_pk_testimonial_company', true );
$rating  = get_post_meta( get_the_ID(), '_pk_testimonial_rating', true );
?>
<div class="testimonial-card">
    <div class="testimonial-card__quote" aria-hidden="true">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor"><path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"/></svg>
    </div>
    <div class="testimonial-card__content">
        <?php the_content(); ?>
    </div>
    <?php if ( $rating ) : ?>
        <div class="testimonial-card__rating" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'pk-developer' ), $rating ) ); ?>">
            <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="<?php echo $i <= $rating ? 'var(--color-accent)' : 'var(--color-border)'; ?>" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
    <div class="testimonial-card__author">
        <?php if ( has_post_thumbnail() ) : ?>
            <div class="testimonial-card__avatar">
                <?php the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy' ) ); ?>
            </div>
        <?php endif; ?>
        <div class="testimonial-card__info">
            <strong class="testimonial-card__name"><?php the_title(); ?></strong>
            <?php if ( $role || $company ) : ?>
                <span class="testimonial-card__role">
                    <?php
                    $parts = array_filter( array( $role, $company ) );
                    echo esc_html( implode( ', ', $parts ) );
                    ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</div>

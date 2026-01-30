<?php
/**
 * Call to Action Section
 * @package PK_Developer
 */
$heading    = get_theme_mod( 'pk_cta_heading', 'Ready to Start Your Project?' );
$text       = get_theme_mod( 'pk_cta_text', "Let's collaborate to build something amazing. Whether you need a custom WordPress theme, an e-commerce solution, or a full-stack web application, I'm here to help." );
$btn_text   = get_theme_mod( 'pk_cta_button_text', 'Start Your Project' );
$btn_url    = get_theme_mod( 'pk_cta_button_url', '' );
if ( empty( $btn_url ) || $btn_url === '#contact' ) {
    $contact_page = get_page_by_path( 'contact' );
    $btn_url = $contact_page ? get_permalink( $contact_page ) : home_url( '/contact/' );
}
?>
<section class="cta section section--dark" aria-label="<?php esc_attr_e( 'Call to action', 'pk-developer' ); ?>">
    <div class="container">
        <div class="cta__content" data-animate="fade-up">
            <h2 class="cta__title"><?php echo esc_html( $heading ); ?></h2>
            <p class="cta__text"><?php echo esc_html( $text ); ?></p>
            <?php if ( $btn_text ) : ?>
                <a href="<?php echo esc_url( $btn_url ); ?>" class="btn btn--primary btn--lg"><?php echo esc_html( $btn_text ); ?></a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
/**
 * Hero Section
 * @package PK_Developer
 */
$title       = get_theme_mod( 'pk_hero_title', "Hi, I'm Patrick Ubong Kingsley" );
$subtitle    = get_theme_mod( 'pk_hero_subtitle', 'WordPress Developer & Full-Stack Engineer' );
$description = get_theme_mod( 'pk_hero_description', 'I build high-performance WordPress websites, custom themes, and scalable web applications with 6+ years of professional experience. Let me bring your digital vision to life.' );
$cta_text    = get_theme_mod( 'pk_hero_cta_text', 'View My Work' );
$cta_url     = get_theme_mod( 'pk_hero_cta_url', '' );
$cta2_text   = get_theme_mod( 'pk_hero_cta2_text', 'Get in Touch' );
$cta2_url    = get_theme_mod( 'pk_hero_cta2_url', '' );

if ( empty( $cta_url ) || $cta_url === '#portfolio' ) {
    $portfolio_page = get_page_by_path( 'portfolio' );
    $cta_url = $portfolio_page ? get_permalink( $portfolio_page ) : home_url( '/portfolio/' );
}
if ( empty( $cta2_url ) || $cta2_url === '#contact' ) {
    $contact_page = get_page_by_path( 'contact' );
    $cta2_url = $contact_page ? get_permalink( $contact_page ) : home_url( '/contact/' );
}
$hero_image  = get_theme_mod( 'pk_hero_image', '' );
?>
<section class="hero" id="hero" aria-label="<?php esc_attr_e( 'Introduction', 'pk-developer' ); ?>">
    <div class="hero__overlay"></div>
    <div class="container">
        <div class="hero__content">
            <div class="hero__text" data-animate="fade-right">
                <p class="hero__greeting"><?php echo esc_html( $title ); ?></p>
                <h1 class="hero__title"><?php echo esc_html( $subtitle ); ?></h1>
                <p class="hero__description"><?php echo esc_html( $description ); ?></p>
                <div class="hero__cta">
                    <?php if ( $cta_text ) : ?>
                        <a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--primary btn--lg"><?php echo esc_html( $cta_text ); ?></a>
                    <?php endif; ?>
                    <?php if ( $cta2_text ) : ?>
                        <a href="<?php echo esc_url( $cta2_url ); ?>" class="btn btn--ghost btn--lg"><?php echo esc_html( $cta2_text ); ?></a>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ( $hero_image ) : ?>
                <div class="hero__image" data-animate="fade-left">
                    <img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="500" height="500" loading="eager">
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero__scroll" aria-hidden="true">
        <span class="hero__scroll-text">Scroll Down</span>
        <span class="hero__scroll-arrow">&darr;</span>
    </div>
</section>

<?php
/**
 * Enqueue Styles and Scripts
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function pk_enqueue_styles() {
    $ver = PK_THEME_VERSION;
    $uri = PK_THEME_URI . '/assets/css';

    // Global styles (loaded on every page)
    wp_enqueue_style( 'pk-reset', $uri . '/reset.css', array(), $ver );
    wp_enqueue_style( 'pk-variables', $uri . '/variables.css', array( 'pk-reset' ), $ver );
    wp_enqueue_style( 'pk-typography', $uri . '/typography.css', array( 'pk-variables' ), $ver );
    wp_enqueue_style( 'pk-layout', $uri . '/layout.css', array( 'pk-variables' ), $ver );
    wp_enqueue_style( 'pk-components', $uri . '/components.css', array( 'pk-variables' ), $ver );
    wp_enqueue_style( 'pk-header', $uri . '/header.css', array( 'pk-variables' ), $ver );
    wp_enqueue_style( 'pk-footer', $uri . '/footer.css', array( 'pk-variables' ), $ver );
    wp_enqueue_style( 'pk-accessibility', $uri . '/accessibility.css', array( 'pk-variables' ), $ver );
    wp_enqueue_style( 'pk-animations', $uri . '/animations.css', array( 'pk-variables' ), $ver );
    wp_enqueue_style( 'pk-cookie-consent', $uri . '/cookie-consent.css', array( 'pk-variables' ), $ver );

    // Conditional styles
    if ( is_front_page() ) {
        wp_enqueue_style( 'pk-hero', $uri . '/hero.css', array( 'pk-variables' ), $ver );
        wp_enqueue_style( 'pk-services', $uri . '/services.css', array( 'pk-variables' ), $ver );
        wp_enqueue_style( 'pk-testimonials', $uri . '/testimonials.css', array( 'pk-variables' ), $ver );
    }

    if ( is_page_template( 'page-templates/page-portfolio.php' ) || is_post_type_archive( 'pk_project' ) || is_singular( 'pk_project' ) ) {
        wp_enqueue_style( 'pk-portfolio', $uri . '/portfolio.css', array( 'pk-variables' ), $ver );
    }

    if ( is_page_template( 'page-templates/page-services.php' ) ) {
        wp_enqueue_style( 'pk-services', $uri . '/services.css', array( 'pk-variables' ), $ver );
    }

    if ( is_page_template( 'page-templates/page-skills.php' ) ) {
        wp_enqueue_style( 'pk-skills', $uri . '/skills.css', array( 'pk-variables' ), $ver );
    }

    if ( is_page_template( 'page-templates/page-about.php' ) ) {
        wp_enqueue_style( 'pk-timeline', $uri . '/timeline.css', array( 'pk-variables' ), $ver );
    }

    if ( is_page_template( 'page-templates/page-contact.php' ) ) {
        wp_enqueue_style( 'pk-contact', $uri . '/contact.css', array( 'pk-variables' ), $ver );
    }

    if ( is_home() || is_singular( 'post' ) || is_archive() || is_search() ) {
        wp_enqueue_style( 'pk-blog', $uri . '/blog.css', array( 'pk-variables' ), $ver );
        wp_enqueue_style( 'pk-sidebar', $uri . '/sidebar.css', array( 'pk-variables' ), $ver );
    }

    // WordPress default stylesheet (required by WP)
    wp_enqueue_style( 'pk-developer-style', get_stylesheet_uri(), array(), $ver );
}
add_action( 'wp_enqueue_scripts', 'pk_enqueue_styles' );

function pk_enqueue_scripts() {
    $ver = PK_THEME_VERSION;
    $uri = PK_THEME_URI . '/assets/js';

    // Global scripts
    wp_enqueue_script( 'pk-navigation', $uri . '/navigation.js', array(), $ver, true );
    wp_enqueue_script( 'pk-scroll-animations', $uri . '/scroll-animations.js', array(), $ver, true );
    wp_enqueue_script( 'pk-cookie-consent', $uri . '/cookie-consent.js', array(), $ver, true );
    wp_enqueue_script( 'pk-back-to-top', $uri . '/back-to-top.js', array(), $ver, true );

    // Conditional scripts
    if ( is_front_page() ) {
        wp_enqueue_script( 'pk-stats-counter', $uri . '/stats-counter.js', array(), $ver, true );
        wp_enqueue_script( 'pk-testimonial-slider', $uri . '/testimonial-slider.js', array(), $ver, true );
    }

    if ( is_page_template( 'page-templates/page-portfolio.php' ) || is_post_type_archive( 'pk_project' ) ) {
        wp_enqueue_script( 'pk-portfolio-filter', $uri . '/portfolio-filter.js', array(), $ver, true );
    }

    if ( is_page_template( 'page-templates/page-skills.php' ) ) {
        wp_enqueue_script( 'pk-skill-bars', $uri . '/skill-bars.js', array(), $ver, true );
    }

    if ( is_page_template( 'page-templates/page-contact.php' ) ) {
        wp_enqueue_script( 'pk-contact-form', $uri . '/contact-form.js', array(), $ver, true );
        wp_localize_script( 'pk-contact-form', 'pkContactData', array(
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'pk_contact_nonce' ),
        ) );
    }

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'pk_enqueue_scripts' );

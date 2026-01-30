<?php
/**
 * Theme Setup
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function pk_theme_setup() {
    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable featured images
    add_theme_support( 'post-thumbnails' );

    // Custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // HTML5 markup
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Responsive embeds
    add_theme_support( 'responsive-embeds' );

    // Editor styles
    add_theme_support( 'editor-styles' );

    // Custom background
    add_theme_support( 'custom-background', array(
        'default-color' => 'ffffff',
    ) );

    // Navigation menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Navigation', 'pk-developer' ),
        'footer'  => esc_html__( 'Footer Navigation', 'pk-developer' ),
        'social'  => esc_html__( 'Social Links', 'pk-developer' ),
    ) );

    // Custom image sizes
    add_image_size( 'pk-portfolio-thumb', 600, 400, true );
    add_image_size( 'pk-blog-thumb', 800, 500, true );
    add_image_size( 'pk-hero', 1920, 1080, false );

    // Load text domain
    load_theme_textdomain( 'pk-developer', PK_THEME_DIR . '/languages' );

    // Set content width
    if ( ! isset( $content_width ) ) {
        $content_width = 1200;
    }
}
add_action( 'after_setup_theme', 'pk_theme_setup' );

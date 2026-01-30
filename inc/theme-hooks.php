<?php
/**
 * Theme Hooks — Performance and cleanup filters
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Remove WordPress emoji scripts and styles
 */
function pk_disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'pk_disable_emojis' );

/**
 * Clean up wp_head output
 */
function pk_cleanup_head() {
    // Remove WP version
    remove_action( 'wp_head', 'wp_generator' );

    // Remove RSD link
    remove_action( 'wp_head', 'rsd_link' );

    // Remove WLW manifest link
    remove_action( 'wp_head', 'wlwmanifest_link' );

    // Remove shortlink
    remove_action( 'wp_head', 'wp_shortlink_wp_head' );

    // Remove REST API link
    remove_action( 'wp_head', 'rest_output_link_wp_head' );

    // Remove oEmbed discovery
    remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
}
add_action( 'after_setup_theme', 'pk_cleanup_head' );

/**
 * Add preconnect hints for Google Fonts
 */
function pk_resource_hints( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
            'crossorigin',
        );
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin',
        );
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'pk_resource_hints', 10, 2 );

/**
 * Custom excerpt length
 */
function pk_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'pk_excerpt_length' );

/**
 * Custom excerpt "more" text
 */
function pk_excerpt_more( $more ) {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'pk_excerpt_more' );

/**
 * Disable self-pingbacks
 */
function pk_disable_self_pingbacks( &$links ) {
    $home = home_url();
    foreach ( $links as $i => $link ) {
        if ( strpos( $link, $home ) === 0 ) {
            unset( $links[ $i ] );
        }
    }
}
add_action( 'pre_ping', 'pk_disable_self_pingbacks' );

/**
 * Add loading="lazy" and decoding="async" to content images
 */
function pk_lazy_load_content_images( $content ) {
    if ( is_admin() || is_feed() ) {
        return $content;
    }

    // WordPress 5.5+ handles lazy loading natively, but we add decoding="async"
    $content = str_replace( '<img ', '<img decoding="async" ', $content );

    return $content;
}
add_filter( 'the_content', 'pk_lazy_load_content_images' );

/**
 * Limit post revisions
 */
if ( ! defined( 'WP_POST_REVISIONS' ) ) {
    define( 'WP_POST_REVISIONS', 5 );
}

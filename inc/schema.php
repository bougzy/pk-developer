<?php
/**
 * JSON-LD Schema Markup & Open Graph
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Output JSON-LD structured data
 */
function pk_output_schema() {
    $schemas = array();

    // WebSite schema — all pages
    $schemas[] = array(
        '@context' => 'https://schema.org',
        '@type'    => 'WebSite',
        'name'     => get_bloginfo( 'name' ),
        'url'      => home_url( '/' ),
        'potentialAction' => array(
            '@type'       => 'SearchAction',
            'target'      => home_url( '/?s={search_term_string}' ),
            'query-input' => 'required name=search_term_string',
        ),
    );

    // Person schema — homepage and about page
    if ( is_front_page() || is_page_template( 'page-templates/page-about.php' ) ) {
        $person = array(
            '@context' => 'https://schema.org',
            '@type'    => 'Person',
            'name'     => 'Patrick Ubong Kingsley',
            'url'      => home_url( '/' ),
            'jobTitle' => 'WordPress Developer & Full-Stack Engineer',
            'address'  => array(
                '@type'           => 'PostalAddress',
                'addressLocality' => 'Port Harcourt',
                'addressCountry'  => 'NG',
            ),
        );

        $same_as = array_filter( array(
            get_theme_mod( 'pk_social_github' ),
            get_theme_mod( 'pk_social_linkedin' ),
            get_theme_mod( 'pk_social_twitter' ),
        ) );

        if ( ! empty( $same_as ) ) {
            $person['sameAs'] = array_values( $same_as );
        }

        $schemas[] = $person;
    }

    // Article schema — single blog posts
    if ( is_singular( 'post' ) ) {
        $schemas[] = array(
            '@context'      => 'https://schema.org',
            '@type'         => 'Article',
            'headline'      => get_the_title(),
            'datePublished' => get_the_date( 'c' ),
            'dateModified'  => get_the_modified_date( 'c' ),
            'author'        => array(
                '@type' => 'Person',
                'name'  => get_the_author(),
            ),
            'publisher' => array(
                '@type' => 'Person',
                'name'  => 'Patrick Ubong Kingsley',
            ),
            'image'       => get_the_post_thumbnail_url( null, 'full' ) ?: null,
            'description' => wp_trim_words( get_the_excerpt(), 30, '' ),
            'mainEntityOfPage' => get_permalink(),
        );
    }

    // CreativeWork schema — single projects
    if ( is_singular( 'pk_project' ) ) {
        $schemas[] = array(
            '@context'    => 'https://schema.org',
            '@type'       => 'CreativeWork',
            'name'        => get_the_title(),
            'description' => wp_trim_words( get_the_excerpt(), 30, '' ),
            'url'         => get_post_meta( get_the_ID(), '_pk_project_url', true ) ?: get_permalink(),
            'author'      => array(
                '@type' => 'Person',
                'name'  => 'Patrick Ubong Kingsley',
            ),
            'dateCreated' => get_post_meta( get_the_ID(), '_pk_project_date', true ) ?: get_the_date( 'c' ),
        );
    }

    // Output each schema block
    foreach ( $schemas as $schema ) {
        // Remove null values
        $schema = array_filter( $schema, function ( $v ) {
            return $v !== null;
        } );

        echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
    }
}
add_action( 'wp_head', 'pk_output_schema', 5 );

/**
 * Output Open Graph and Twitter Card meta tags
 * Only if no SEO plugin is active
 */
function pk_output_open_graph() {
    // Skip if Yoast, Rank Math, or AIOSEO is active
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
        return;
    }

    $title       = wp_get_document_title();
    $description = get_bloginfo( 'description' );
    $url         = is_front_page() ? home_url( '/' ) : get_permalink();
    $image       = '';
    $type        = 'website';

    if ( is_singular() ) {
        $description = wp_trim_words( get_the_excerpt(), 30, '' );
        $type        = 'article';

        if ( has_post_thumbnail() ) {
            $image = get_the_post_thumbnail_url( null, 'large' );
        }
    }

    // Open Graph
    echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
    echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";

    if ( $image ) {
        echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
    }

    // Twitter Card
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";

    if ( $image ) {
        echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'pk_output_open_graph', 5 );

<?php
/**
 * Template Tags — Reusable template functions
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Output formatted post date with <time> element
 */
function pk_posted_on() {
    printf(
        '<time class="posted-on" datetime="%1$s">%2$s</time>',
        esc_attr( get_the_date( 'c' ) ),
        esc_html( get_the_date() )
    );
}

/**
 * Output author link
 */
function pk_posted_by() {
    printf(
        '<span class="posted-by">%1$s <a href="%2$s">%3$s</a></span>',
        esc_html__( 'By', 'pk-developer' ),
        esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
        esc_html( get_the_author() )
    );
}

/**
 * Estimate reading time from content
 *
 * @param string $content Post content.
 * @return int Estimated reading time in minutes.
 */
function pk_reading_time( $content = '' ) {
    if ( empty( $content ) ) {
        $content = get_the_content();
    }
    $word_count = str_word_count( wp_strip_all_tags( $content ) );
    return max( 1, ceil( $word_count / 200 ) );
}

/**
 * Get social links from customizer
 *
 * @return array Associative array of platform => URL.
 */
function pk_get_social_links() {
    return array_filter( array(
        'github'   => get_theme_mod( 'pk_social_github', '' ),
        'linkedin' => get_theme_mod( 'pk_social_linkedin', '' ),
        'twitter'  => get_theme_mod( 'pk_social_twitter', '' ),
    ) );
}

/**
 * Output simple breadcrumbs
 */
function pk_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }

    echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'pk-developer' ) . '">';
    echo '<ol class="breadcrumbs__list">';
    echo '<li class="breadcrumbs__item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'pk-developer' ) . '</a></li>';

    if ( is_singular( 'post' ) ) {
        $categories = get_the_category();
        if ( $categories ) {
            echo '<li class="breadcrumbs__item"><a href="' . esc_url( get_category_link( $categories[0] ) ) . '">' . esc_html( $categories[0]->name ) . '</a></li>';
        }
        echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html( get_the_title() ) . '</li>';
    } elseif ( is_singular( 'pk_project' ) ) {
        echo '<li class="breadcrumbs__item"><a href="' . esc_url( get_post_type_archive_link( 'pk_project' ) ) . '">' . esc_html__( 'Projects', 'pk-developer' ) . '</a></li>';
        echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html( get_the_title() ) . '</li>';
    } elseif ( is_page() ) {
        echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html( get_the_title() ) . '</li>';
    } elseif ( is_archive() ) {
        echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html( get_the_archive_title() ) . '</li>';
    } elseif ( is_search() ) {
        echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html__( 'Search Results', 'pk-developer' ) . '</li>';
    } elseif ( is_404() ) {
        echo '<li class="breadcrumbs__item" aria-current="page">' . esc_html__( '404 Not Found', 'pk-developer' ) . '</li>';
    }

    echo '</ol>';
    echo '</nav>';
}

/**
 * Output project meta fields as formatted HTML
 */
function pk_project_meta() {
    $fields = array(
        '_pk_project_client'       => __( 'Client', 'pk-developer' ),
        '_pk_project_date'         => __( 'Completed', 'pk-developer' ),
        '_pk_project_technologies' => __( 'Technologies', 'pk-developer' ),
    );

    echo '<div class="project-meta">';
    foreach ( $fields as $key => $label ) {
        $value = get_post_meta( get_the_ID(), $key, true );
        if ( $value ) {
            if ( $key === '_pk_project_date' ) {
                $value = date_i18n( get_option( 'date_format' ), strtotime( $value ) );
            }
            echo '<div class="project-meta__item">';
            echo '<strong>' . esc_html( $label ) . ':</strong> ';
            echo '<span>' . esc_html( $value ) . '</span>';
            echo '</div>';
        }
    }
    echo '</div>';
}

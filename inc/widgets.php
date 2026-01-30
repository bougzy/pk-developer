<?php
/**
 * Widget Areas
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function pk_register_widgets() {
    register_sidebar( array(
        'name'          => esc_html__( 'Blog Sidebar', 'pk-developer' ),
        'id'            => 'blog-sidebar',
        'description'   => esc_html__( 'Widgets displayed on blog pages.', 'pk-developer' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget__title">',
        'after_title'   => '</h3>',
    ) );

    for ( $i = 1; $i <= 4; $i++ ) {
        register_sidebar( array(
            'name'          => sprintf( esc_html__( 'Footer Column %d', 'pk-developer' ), $i ),
            'id'            => 'footer-' . $i,
            'description'   => sprintf( esc_html__( 'Footer column %d widgets.', 'pk-developer' ), $i ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget__title">',
            'after_title'   => '</h4>',
        ) );
    }
}
add_action( 'widgets_init', 'pk_register_widgets' );

<?php
/**
 * Custom Navigation Walker
 *
 * Adds accessible ARIA attributes and BEM-style classes.
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PK_Nav_Walker extends Walker_Nav_Menu {

    /**
     * Starts the list of after the elements are added.
     */
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $indent  = str_repeat( "\t", $depth );
        $output .= "\n{$indent}<ul class=\"nav__submenu nav__submenu--level-{$depth}\" role=\"menu\">\n";
    }

    /**
     * Ends the list after the elements are added.
     */
    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $indent  = str_repeat( "\t", $depth );
        $output .= "{$indent}</ul>\n";
    }

    /**
     * Starts the element output.
     */
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $indent    = ( $depth ) ? str_repeat( "\t", $depth ) : '';
        $classes   = empty( $item->classes ) ? array() : (array) $item->classes;
        $classes[] = 'nav__item';

        if ( in_array( 'current-menu-item', $classes, true ) ) {
            $classes[] = 'nav__item--active';
        }

        $has_children = in_array( 'menu-item-has-children', $classes, true );
        if ( $has_children ) {
            $classes[] = 'nav__item--has-children';
        }

        $class_names = implode( ' ', array_filter( $classes ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

        $output .= $indent . '<li' . $class_names . ' role="none">';

        $atts           = array();
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target ) ? $item->target : '';
        $atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
        $atts['href']   = ! empty( $item->url ) ? $item->url : '';
        $atts['class']  = 'nav__link';
        $atts['role']   = 'menuitem';

        if ( in_array( 'current-menu-item', (array) $item->classes, true ) ) {
            $atts['aria-current'] = 'page';
        }

        if ( $has_children ) {
            $atts['aria-haspopup'] = 'true';
            $atts['aria-expanded'] = 'false';
        }

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $value       = esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters( 'the_title', $item->title, $item->ID );

        $item_output  = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . $title . $args->link_after;
        $item_output .= '</a>';

        if ( $has_children ) {
            $item_output .= '<button class="nav__toggle" aria-label="' . esc_attr( sprintf( __( 'Expand submenu for %s', 'pk-developer' ), $title ) ) . '" aria-expanded="false">';
            $item_output .= '<svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';
            $item_output .= '</button>';
        }

        $item_output .= $args->after;

        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }
}

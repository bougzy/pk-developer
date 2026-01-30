<?php
/**
 * Customizer Sanitization Callbacks
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function pk_sanitize_text( $input ) {
    return sanitize_text_field( $input );
}

function pk_sanitize_textarea( $input ) {
    return sanitize_textarea_field( $input );
}

function pk_sanitize_url( $input ) {
    return esc_url_raw( $input );
}

function pk_sanitize_email( $input ) {
    return sanitize_email( $input );
}

function pk_sanitize_number( $input ) {
    return absint( $input );
}

function pk_sanitize_checkbox( $input ) {
    return ( isset( $input ) && true == $input ) ? true : false;
}

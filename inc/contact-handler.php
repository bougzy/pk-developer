<?php
/**
 * Contact Form AJAX Handler
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_ajax_pk_contact_form', 'pk_handle_contact_form' );
add_action( 'wp_ajax_nopriv_pk_contact_form', 'pk_handle_contact_form' );

function pk_handle_contact_form() {
    // Verify nonce
    if ( ! check_ajax_referer( 'pk_contact_nonce', 'nonce', false ) ) {
        wp_send_json_error( array(
            'message' => __( 'Security verification failed. Please refresh the page and try again.', 'pk-developer' ),
        ) );
    }

    // Honeypot check
    if ( ! empty( $_POST['website'] ) ) {
        // Silently succeed to not tip off bots
        wp_send_json_success( array(
            'message' => __( 'Thank you! Your message has been sent.', 'pk-developer' ),
        ) );
    }

    // Rate limiting — 3 submissions per IP per hour
    $ip       = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? 'unknown' );
    $ip_hash  = md5( $ip );
    $rate_key = 'pk_contact_' . $ip_hash;
    $attempts = get_transient( $rate_key );

    if ( $attempts !== false && $attempts >= 3 ) {
        wp_send_json_error( array(
            'message' => __( 'Too many submissions. Please try again later.', 'pk-developer' ),
        ) );
    }

    // Sanitize inputs
    $name    = sanitize_text_field( $_POST['name'] ?? '' );
    $email   = sanitize_email( $_POST['email'] ?? '' );
    $subject = sanitize_text_field( $_POST['subject'] ?? '' );
    $phone   = sanitize_text_field( $_POST['phone'] ?? '' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    // Validate required fields
    $errors = array();

    if ( empty( $name ) ) {
        $errors['name'] = __( 'Name is required.', 'pk-developer' );
    }

    if ( empty( $email ) || ! is_email( $email ) ) {
        $errors['email'] = __( 'A valid email address is required.', 'pk-developer' );
    }

    if ( empty( $subject ) ) {
        $errors['subject'] = __( 'Subject is required.', 'pk-developer' );
    }

    if ( empty( $message ) ) {
        $errors['message'] = __( 'Message is required.', 'pk-developer' );
    } elseif ( strlen( $message ) < 10 ) {
        $errors['message'] = __( 'Message must be at least 10 characters.', 'pk-developer' );
    }

    if ( ! empty( $errors ) ) {
        wp_send_json_error( array(
            'message' => __( 'Please fix the errors below.', 'pk-developer' ),
            'errors'  => $errors,
        ) );
    }

    // Build email
    $recipient = get_theme_mod( 'pk_contact_form_recipient', '' );
    if ( empty( $recipient ) || ! is_email( $recipient ) ) {
        $recipient = get_option( 'admin_email' );
    }

    $site_name    = get_bloginfo( 'name' );
    $email_subject = sprintf( '[%s] %s', $site_name, $subject );

    $email_body  = sprintf( "Name: %s\n", $name );
    $email_body .= sprintf( "Email: %s\n", $email );
    if ( $phone ) {
        $email_body .= sprintf( "Phone: %s\n", $phone );
    }
    $email_body .= sprintf( "\nSubject: %s\n", $subject );
    $email_body .= sprintf( "\nMessage:\n%s\n", $message );
    $email_body .= sprintf( "\n---\nSent from %s contact form", $site_name );

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        sprintf( 'Reply-To: %s <%s>', $name, $email ),
    );

    $sent = wp_mail( $recipient, $email_subject, $email_body, $headers );

    if ( $sent ) {
        // Update rate limit
        if ( $attempts === false ) {
            set_transient( $rate_key, 1, HOUR_IN_SECONDS );
        } else {
            set_transient( $rate_key, $attempts + 1, HOUR_IN_SECONDS );
        }

        wp_send_json_success( array(
            'message' => __( 'Thank you! Your message has been sent successfully. I\'ll get back to you within 24 hours.', 'pk-developer' ),
        ) );
    } else {
        wp_send_json_error( array(
            'message' => __( 'Sorry, there was an error sending your message. Please try again or contact me directly via email.', 'pk-developer' ),
        ) );
    }
}

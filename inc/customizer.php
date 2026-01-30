<?php
/**
 * Theme Customizer
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function pk_customize_register( $wp_customize ) {

    // Panel: Theme Options
    $wp_customize->add_panel( 'pk_theme_options', array(
        'title'    => esc_html__( 'PK Developer Options', 'pk-developer' ),
        'priority' => 30,
    ) );

    /* =====================================================
       Section: Hero
       ===================================================== */
    $wp_customize->add_section( 'pk_hero', array(
        'title' => esc_html__( 'Hero Section', 'pk-developer' ),
        'panel' => 'pk_theme_options',
    ) );

    // Hero Title
    $wp_customize->add_setting( 'pk_hero_title', array(
        'default'           => "Hi, I'm Patrick Ubong Kingsley",
        'sanitize_callback' => 'pk_sanitize_text',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'pk_hero_title', array(
        'label'   => esc_html__( 'Hero Title', 'pk-developer' ),
        'section' => 'pk_hero',
        'type'    => 'text',
    ) );

    // Hero Subtitle
    $wp_customize->add_setting( 'pk_hero_subtitle', array(
        'default'           => 'WordPress Developer & Full-Stack Engineer',
        'sanitize_callback' => 'pk_sanitize_text',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'pk_hero_subtitle', array(
        'label'   => esc_html__( 'Hero Subtitle', 'pk-developer' ),
        'section' => 'pk_hero',
        'type'    => 'text',
    ) );

    // Hero Description
    $wp_customize->add_setting( 'pk_hero_description', array(
        'default'           => 'I build high-performance WordPress websites, custom themes, and scalable web applications with 6+ years of professional experience. Let me bring your digital vision to life.',
        'sanitize_callback' => 'pk_sanitize_textarea',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'pk_hero_description', array(
        'label'   => esc_html__( 'Hero Description', 'pk-developer' ),
        'section' => 'pk_hero',
        'type'    => 'textarea',
    ) );

    // Hero CTA Primary
    $wp_customize->add_setting( 'pk_hero_cta_text', array(
        'default'           => 'View My Work',
        'sanitize_callback' => 'pk_sanitize_text',
    ) );
    $wp_customize->add_control( 'pk_hero_cta_text', array(
        'label'   => esc_html__( 'Primary CTA Text', 'pk-developer' ),
        'section' => 'pk_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'pk_hero_cta_url', array(
        'default'           => '',
        'sanitize_callback' => 'pk_sanitize_url',
    ) );
    $wp_customize->add_control( 'pk_hero_cta_url', array(
        'label'   => esc_html__( 'Primary CTA URL', 'pk-developer' ),
        'section' => 'pk_hero',
        'type'    => 'url',
    ) );

    // Hero CTA Secondary
    $wp_customize->add_setting( 'pk_hero_cta2_text', array(
        'default'           => 'Get in Touch',
        'sanitize_callback' => 'pk_sanitize_text',
    ) );
    $wp_customize->add_control( 'pk_hero_cta2_text', array(
        'label'   => esc_html__( 'Secondary CTA Text', 'pk-developer' ),
        'section' => 'pk_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'pk_hero_cta2_url', array(
        'default'           => '',
        'sanitize_callback' => 'pk_sanitize_url',
    ) );
    $wp_customize->add_control( 'pk_hero_cta2_url', array(
        'label'   => esc_html__( 'Secondary CTA URL', 'pk-developer' ),
        'section' => 'pk_hero',
        'type'    => 'url',
    ) );

    // Hero Image
    $wp_customize->add_setting( 'pk_hero_image', array(
        'default'           => '',
        'sanitize_callback' => 'pk_sanitize_url',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'pk_hero_image', array(
        'label'   => esc_html__( 'Hero Portrait Image', 'pk-developer' ),
        'section' => 'pk_hero',
    ) ) );

    /* =====================================================
       Section: Statistics
       ===================================================== */
    $wp_customize->add_section( 'pk_stats', array(
        'title' => esc_html__( 'Statistics', 'pk-developer' ),
        'panel' => 'pk_theme_options',
    ) );

    $stat_defaults = array(
        1 => array( 'number' => '50+', 'label' => 'Projects Completed' ),
        2 => array( 'number' => '30+', 'label' => 'Happy Clients' ),
        3 => array( 'number' => '6+',  'label' => 'Years Experience' ),
        4 => array( 'number' => '95+', 'label' => 'PageSpeed Score' ),
    );

    foreach ( $stat_defaults as $i => $defaults ) {
        $wp_customize->add_setting( "pk_stat_{$i}_number", array(
            'default'           => $defaults['number'],
            'sanitize_callback' => 'pk_sanitize_text',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_control( "pk_stat_{$i}_number", array(
            'label'   => sprintf( esc_html__( 'Stat %d Number', 'pk-developer' ), $i ),
            'section' => 'pk_stats',
            'type'    => 'text',
        ) );

        $wp_customize->add_setting( "pk_stat_{$i}_label", array(
            'default'           => $defaults['label'],
            'sanitize_callback' => 'pk_sanitize_text',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_control( "pk_stat_{$i}_label", array(
            'label'   => sprintf( esc_html__( 'Stat %d Label', 'pk-developer' ), $i ),
            'section' => 'pk_stats',
            'type'    => 'text',
        ) );
    }

    /* =====================================================
       Section: Social Links
       ===================================================== */
    $wp_customize->add_section( 'pk_social', array(
        'title' => esc_html__( 'Social Links', 'pk-developer' ),
        'panel' => 'pk_theme_options',
    ) );

    $socials = array(
        'github'   => esc_html__( 'GitHub URL', 'pk-developer' ),
        'linkedin' => esc_html__( 'LinkedIn URL', 'pk-developer' ),
        'twitter'  => esc_html__( 'Twitter/X URL', 'pk-developer' ),
    );

    foreach ( $socials as $key => $label ) {
        $wp_customize->add_setting( "pk_social_{$key}", array(
            'default'           => '',
            'sanitize_callback' => 'pk_sanitize_url',
        ) );
        $wp_customize->add_control( "pk_social_{$key}", array(
            'label'   => $label,
            'section' => 'pk_social',
            'type'    => 'url',
        ) );
    }

    /* =====================================================
       Section: Contact Info
       ===================================================== */
    $wp_customize->add_section( 'pk_contact_info', array(
        'title' => esc_html__( 'Contact Information', 'pk-developer' ),
        'panel' => 'pk_theme_options',
    ) );

    $wp_customize->add_setting( 'pk_contact_email', array(
        'default'           => 'patrickubongkingsley@gmail.com',
        'sanitize_callback' => 'pk_sanitize_email',
    ) );
    $wp_customize->add_control( 'pk_contact_email', array(
        'label'   => esc_html__( 'Contact Email', 'pk-developer' ),
        'section' => 'pk_contact_info',
        'type'    => 'email',
    ) );

    $wp_customize->add_setting( 'pk_contact_phone', array(
        'default'           => '',
        'sanitize_callback' => 'pk_sanitize_text',
    ) );
    $wp_customize->add_control( 'pk_contact_phone', array(
        'label'   => esc_html__( 'Phone Number', 'pk-developer' ),
        'section' => 'pk_contact_info',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'pk_contact_location', array(
        'default'           => 'Port Harcourt, Nigeria',
        'sanitize_callback' => 'pk_sanitize_text',
    ) );
    $wp_customize->add_control( 'pk_contact_location', array(
        'label'   => esc_html__( 'Location', 'pk-developer' ),
        'section' => 'pk_contact_info',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'pk_contact_form_recipient', array(
        'default'           => '',
        'sanitize_callback' => 'pk_sanitize_email',
    ) );
    $wp_customize->add_control( 'pk_contact_form_recipient', array(
        'label'       => esc_html__( 'Form Recipient Email', 'pk-developer' ),
        'description' => esc_html__( 'Defaults to admin email if empty.', 'pk-developer' ),
        'section'     => 'pk_contact_info',
        'type'        => 'email',
    ) );

    /* =====================================================
       Section: Call to Action
       ===================================================== */
    $wp_customize->add_section( 'pk_cta', array(
        'title' => esc_html__( 'Call to Action', 'pk-developer' ),
        'panel' => 'pk_theme_options',
    ) );

    $wp_customize->add_setting( 'pk_cta_heading', array(
        'default'           => 'Ready to Start Your Project?',
        'sanitize_callback' => 'pk_sanitize_text',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'pk_cta_heading', array(
        'label'   => esc_html__( 'CTA Heading', 'pk-developer' ),
        'section' => 'pk_cta',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'pk_cta_text', array(
        'default'           => "Let's collaborate to build something amazing. Whether you need a custom WordPress theme, an e-commerce solution, or a full-stack web application, I'm here to help.",
        'sanitize_callback' => 'pk_sanitize_textarea',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'pk_cta_text', array(
        'label'   => esc_html__( 'CTA Description', 'pk-developer' ),
        'section' => 'pk_cta',
        'type'    => 'textarea',
    ) );

    $wp_customize->add_setting( 'pk_cta_button_text', array(
        'default'           => 'Start Your Project',
        'sanitize_callback' => 'pk_sanitize_text',
    ) );
    $wp_customize->add_control( 'pk_cta_button_text', array(
        'label'   => esc_html__( 'CTA Button Text', 'pk-developer' ),
        'section' => 'pk_cta',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'pk_cta_button_url', array(
        'default'           => '',
        'sanitize_callback' => 'pk_sanitize_url',
    ) );
    $wp_customize->add_control( 'pk_cta_button_url', array(
        'label'   => esc_html__( 'CTA Button URL', 'pk-developer' ),
        'section' => 'pk_cta',
        'type'    => 'url',
    ) );

    /* =====================================================
       Section: About
       ===================================================== */
    $wp_customize->add_section( 'pk_about', array(
        'title' => esc_html__( 'About / Bio', 'pk-developer' ),
        'panel' => 'pk_theme_options',
    ) );

    $wp_customize->add_setting( 'pk_about_short_bio', array(
        'default'           => 'WordPress Developer & Full-Stack Engineer with 6+ years of experience building high-performance websites, custom themes, plugins, and scalable web applications.',
        'sanitize_callback' => 'pk_sanitize_textarea',
    ) );
    $wp_customize->add_control( 'pk_about_short_bio', array(
        'label'   => esc_html__( 'Short Bio (Footer/Homepage)', 'pk-developer' ),
        'section' => 'pk_about',
        'type'    => 'textarea',
    ) );

    $wp_customize->add_setting( 'pk_cv_file', array(
        'default'           => '',
        'sanitize_callback' => 'pk_sanitize_url',
    ) );
    $wp_customize->add_control( new WP_Customize_Upload_Control( $wp_customize, 'pk_cv_file', array(
        'label'   => esc_html__( 'Downloadable CV/Resume', 'pk-developer' ),
        'section' => 'pk_about',
    ) ) );

    /* =====================================================
       Section: GDPR / Cookie Consent
       ===================================================== */
    $wp_customize->add_section( 'pk_gdpr', array(
        'title' => esc_html__( 'GDPR / Cookie Consent', 'pk-developer' ),
        'panel' => 'pk_theme_options',
    ) );

    $wp_customize->add_setting( 'pk_cookie_message', array(
        'default'           => 'This website uses cookies to ensure you get the best experience. By continuing to browse, you agree to our use of cookies.',
        'sanitize_callback' => 'pk_sanitize_textarea',
    ) );
    $wp_customize->add_control( 'pk_cookie_message', array(
        'label'   => esc_html__( 'Cookie Banner Message', 'pk-developer' ),
        'section' => 'pk_gdpr',
        'type'    => 'textarea',
    ) );
}
add_action( 'customize_register', 'pk_customize_register' );

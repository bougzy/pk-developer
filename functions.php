<?php
/**
 * PK Developer Theme Functions
 *
 * @package PK_Developer
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'PK_THEME_VERSION', '1.0.0' );
define( 'PK_THEME_DIR', get_template_directory() );
define( 'PK_THEME_URI', get_template_directory_uri() );

// Core setup
require_once PK_THEME_DIR . '/inc/theme-setup.php';
require_once PK_THEME_DIR . '/inc/enqueue.php';
require_once PK_THEME_DIR . '/inc/widgets.php';
require_once PK_THEME_DIR . '/inc/walker-nav.php';

// Content types
require_once PK_THEME_DIR . '/inc/custom-post-types.php';
require_once PK_THEME_DIR . '/inc/meta-boxes.php';

// Customizer
require_once PK_THEME_DIR . '/inc/customizer.php';
require_once PK_THEME_DIR . '/inc/customizer-sanitize.php';

// Features
require_once PK_THEME_DIR . '/inc/schema.php';
require_once PK_THEME_DIR . '/inc/contact-handler.php';
require_once PK_THEME_DIR . '/inc/template-tags.php';
require_once PK_THEME_DIR . '/inc/theme-hooks.php';

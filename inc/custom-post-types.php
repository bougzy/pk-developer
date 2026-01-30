<?php
/**
 * Custom Post Types & Taxonomies
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function pk_register_post_types() {

    // Projects
    register_post_type( 'pk_project', array(
        'labels' => array(
            'name'               => esc_html__( 'Projects', 'pk-developer' ),
            'singular_name'      => esc_html__( 'Project', 'pk-developer' ),
            'add_new'            => esc_html__( 'Add New Project', 'pk-developer' ),
            'add_new_item'       => esc_html__( 'Add New Project', 'pk-developer' ),
            'edit_item'          => esc_html__( 'Edit Project', 'pk-developer' ),
            'new_item'           => esc_html__( 'New Project', 'pk-developer' ),
            'view_item'          => esc_html__( 'View Project', 'pk-developer' ),
            'search_items'       => esc_html__( 'Search Projects', 'pk-developer' ),
            'not_found'          => esc_html__( 'No projects found.', 'pk-developer' ),
            'not_found_in_trash' => esc_html__( 'No projects found in Trash.', 'pk-developer' ),
            'all_items'          => esc_html__( 'All Projects', 'pk-developer' ),
        ),
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => array( 'slug' => 'projects' ),
        'menu_icon'     => 'dashicons-portfolio',
        'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest'  => true,
        'menu_position' => 5,
    ) );

    // Services
    register_post_type( 'pk_service', array(
        'labels' => array(
            'name'               => esc_html__( 'Services', 'pk-developer' ),
            'singular_name'      => esc_html__( 'Service', 'pk-developer' ),
            'add_new'            => esc_html__( 'Add New Service', 'pk-developer' ),
            'add_new_item'       => esc_html__( 'Add New Service', 'pk-developer' ),
            'edit_item'          => esc_html__( 'Edit Service', 'pk-developer' ),
            'new_item'           => esc_html__( 'New Service', 'pk-developer' ),
            'view_item'          => esc_html__( 'View Service', 'pk-developer' ),
            'search_items'       => esc_html__( 'Search Services', 'pk-developer' ),
            'not_found'          => esc_html__( 'No services found.', 'pk-developer' ),
            'not_found_in_trash' => esc_html__( 'No services found in Trash.', 'pk-developer' ),
            'all_items'          => esc_html__( 'All Services', 'pk-developer' ),
        ),
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => array( 'slug' => 'services' ),
        'menu_icon'     => 'dashicons-admin-tools',
        'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
        'show_in_rest'  => true,
        'menu_position' => 6,
    ) );

    // Testimonials
    register_post_type( 'pk_testimonial', array(
        'labels' => array(
            'name'               => esc_html__( 'Testimonials', 'pk-developer' ),
            'singular_name'      => esc_html__( 'Testimonial', 'pk-developer' ),
            'add_new'            => esc_html__( 'Add New Testimonial', 'pk-developer' ),
            'add_new_item'       => esc_html__( 'Add New Testimonial', 'pk-developer' ),
            'edit_item'          => esc_html__( 'Edit Testimonial', 'pk-developer' ),
            'new_item'           => esc_html__( 'New Testimonial', 'pk-developer' ),
            'view_item'          => esc_html__( 'View Testimonial', 'pk-developer' ),
            'search_items'       => esc_html__( 'Search Testimonials', 'pk-developer' ),
            'not_found'          => esc_html__( 'No testimonials found.', 'pk-developer' ),
            'not_found_in_trash' => esc_html__( 'No testimonials found in Trash.', 'pk-developer' ),
            'all_items'          => esc_html__( 'All Testimonials', 'pk-developer' ),
        ),
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'rewrite'            => false,
        'menu_icon'          => 'dashicons-format-quote',
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest'       => true,
        'menu_position'      => 7,
    ) );
}
add_action( 'init', 'pk_register_post_types' );

function pk_register_taxonomies() {

    // Project Categories
    register_taxonomy( 'project_category', 'pk_project', array(
        'labels' => array(
            'name'          => esc_html__( 'Project Categories', 'pk-developer' ),
            'singular_name' => esc_html__( 'Project Category', 'pk-developer' ),
            'search_items'  => esc_html__( 'Search Categories', 'pk-developer' ),
            'all_items'     => esc_html__( 'All Categories', 'pk-developer' ),
            'edit_item'     => esc_html__( 'Edit Category', 'pk-developer' ),
            'update_item'   => esc_html__( 'Update Category', 'pk-developer' ),
            'add_new_item'  => esc_html__( 'Add New Category', 'pk-developer' ),
            'new_item_name' => esc_html__( 'New Category Name', 'pk-developer' ),
            'menu_name'     => esc_html__( 'Categories', 'pk-developer' ),
        ),
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array( 'slug' => 'project-category' ),
    ) );
}
add_action( 'init', 'pk_register_taxonomies' );

// Flush rewrite rules on theme activation
function pk_flush_rewrite_rules() {
    pk_register_post_types();
    pk_register_taxonomies();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'pk_flush_rewrite_rules' );

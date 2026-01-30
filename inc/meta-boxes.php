<?php
/**
 * Custom Meta Boxes
 *
 * @package PK_Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function pk_register_meta_boxes() {

    // Project Details
    add_meta_box(
        'pk_project_details',
        esc_html__( 'Project Details', 'pk-developer' ),
        'pk_project_meta_box_callback',
        'pk_project',
        'normal',
        'high'
    );

    // Service Details
    add_meta_box(
        'pk_service_details',
        esc_html__( 'Service Details', 'pk-developer' ),
        'pk_service_meta_box_callback',
        'pk_service',
        'normal',
        'high'
    );

    // Testimonial Details
    add_meta_box(
        'pk_testimonial_details',
        esc_html__( 'Testimonial Details', 'pk-developer' ),
        'pk_testimonial_meta_box_callback',
        'pk_testimonial',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'pk_register_meta_boxes' );

/* ---------- Project Meta Box ---------- */

function pk_project_meta_box_callback( $post ) {
    wp_nonce_field( 'pk_project_meta', 'pk_project_meta_nonce' );

    $url          = get_post_meta( $post->ID, '_pk_project_url', true );
    $github       = get_post_meta( $post->ID, '_pk_project_github', true );
    $client       = get_post_meta( $post->ID, '_pk_project_client', true );
    $date         = get_post_meta( $post->ID, '_pk_project_date', true );
    $technologies = get_post_meta( $post->ID, '_pk_project_technologies', true );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="pk_project_url"><?php esc_html_e( 'Live URL', 'pk-developer' ); ?></label></th>
            <td><input type="url" id="pk_project_url" name="_pk_project_url" value="<?php echo esc_url( $url ); ?>" class="regular-text" placeholder="https://example.com"></td>
        </tr>
        <tr>
            <th><label for="pk_project_github"><?php esc_html_e( 'GitHub URL', 'pk-developer' ); ?></label></th>
            <td><input type="url" id="pk_project_github" name="_pk_project_github" value="<?php echo esc_url( $github ); ?>" class="regular-text" placeholder="https://github.com/..."></td>
        </tr>
        <tr>
            <th><label for="pk_project_client"><?php esc_html_e( 'Client Name', 'pk-developer' ); ?></label></th>
            <td><input type="text" id="pk_project_client" name="_pk_project_client" value="<?php echo esc_attr( $client ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="pk_project_date"><?php esc_html_e( 'Completion Date', 'pk-developer' ); ?></label></th>
            <td><input type="date" id="pk_project_date" name="_pk_project_date" value="<?php echo esc_attr( $date ); ?>"></td>
        </tr>
        <tr>
            <th><label for="pk_project_technologies"><?php esc_html_e( 'Technologies', 'pk-developer' ); ?></label></th>
            <td>
                <input type="text" id="pk_project_technologies" name="_pk_project_technologies" value="<?php echo esc_attr( $technologies ); ?>" class="large-text" placeholder="WordPress, PHP, WooCommerce, React">
                <p class="description"><?php esc_html_e( 'Comma-separated list of technologies used.', 'pk-developer' ); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

/* ---------- Service Meta Box ---------- */

function pk_service_meta_box_callback( $post ) {
    wp_nonce_field( 'pk_service_meta', 'pk_service_meta_nonce' );

    $icon     = get_post_meta( $post->ID, '_pk_service_icon', true );
    $features = get_post_meta( $post->ID, '_pk_service_features', true );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="pk_service_icon"><?php esc_html_e( 'Icon (Dashicon class)', 'pk-developer' ); ?></label></th>
            <td>
                <input type="text" id="pk_service_icon" name="_pk_service_icon" value="<?php echo esc_attr( $icon ); ?>" class="regular-text" placeholder="dashicons-admin-site-alt3">
                <p class="description"><?php esc_html_e( 'Enter a Dashicon class name. See: developer.wordpress.org/resource/dashicons/', 'pk-developer' ); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="pk_service_features"><?php esc_html_e( 'Key Features', 'pk-developer' ); ?></label></th>
            <td>
                <textarea id="pk_service_features" name="_pk_service_features" rows="5" class="large-text" placeholder="Feature 1&#10;Feature 2&#10;Feature 3"><?php echo esc_textarea( $features ); ?></textarea>
                <p class="description"><?php esc_html_e( 'One feature per line.', 'pk-developer' ); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

/* ---------- Testimonial Meta Box ---------- */

function pk_testimonial_meta_box_callback( $post ) {
    wp_nonce_field( 'pk_testimonial_meta', 'pk_testimonial_meta_nonce' );

    $role    = get_post_meta( $post->ID, '_pk_testimonial_role', true );
    $company = get_post_meta( $post->ID, '_pk_testimonial_company', true );
    $rating  = get_post_meta( $post->ID, '_pk_testimonial_rating', true );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="pk_testimonial_role"><?php esc_html_e( 'Role / Title', 'pk-developer' ); ?></label></th>
            <td><input type="text" id="pk_testimonial_role" name="_pk_testimonial_role" value="<?php echo esc_attr( $role ); ?>" class="regular-text" placeholder="CEO, CTO, Project Manager..."></td>
        </tr>
        <tr>
            <th><label for="pk_testimonial_company"><?php esc_html_e( 'Company', 'pk-developer' ); ?></label></th>
            <td><input type="text" id="pk_testimonial_company" name="_pk_testimonial_company" value="<?php echo esc_attr( $company ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="pk_testimonial_rating"><?php esc_html_e( 'Rating (1-5)', 'pk-developer' ); ?></label></th>
            <td><input type="number" id="pk_testimonial_rating" name="_pk_testimonial_rating" value="<?php echo esc_attr( $rating ); ?>" min="1" max="5" step="1"></td>
        </tr>
    </table>
    <?php
}

/* ---------- Save Meta Boxes ---------- */

function pk_save_meta_boxes( $post_id ) {
    // Skip autosave
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Project meta
    if ( isset( $_POST['pk_project_meta_nonce'] ) && wp_verify_nonce( $_POST['pk_project_meta_nonce'], 'pk_project_meta' ) ) {
        if ( current_user_can( 'edit_post', $post_id ) ) {
            $url_fields = array( '_pk_project_url', '_pk_project_github' );
            foreach ( $url_fields as $field ) {
                if ( isset( $_POST[ $field ] ) ) {
                    update_post_meta( $post_id, $field, esc_url_raw( $_POST[ $field ] ) );
                }
            }

            $text_fields = array( '_pk_project_client', '_pk_project_date', '_pk_project_technologies' );
            foreach ( $text_fields as $field ) {
                if ( isset( $_POST[ $field ] ) ) {
                    update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
                }
            }
        }
    }

    // Service meta
    if ( isset( $_POST['pk_service_meta_nonce'] ) && wp_verify_nonce( $_POST['pk_service_meta_nonce'], 'pk_service_meta' ) ) {
        if ( current_user_can( 'edit_post', $post_id ) ) {
            if ( isset( $_POST['_pk_service_icon'] ) ) {
                update_post_meta( $post_id, '_pk_service_icon', sanitize_text_field( $_POST['_pk_service_icon'] ) );
            }
            if ( isset( $_POST['_pk_service_features'] ) ) {
                update_post_meta( $post_id, '_pk_service_features', sanitize_textarea_field( $_POST['_pk_service_features'] ) );
            }
        }
    }

    // Testimonial meta
    if ( isset( $_POST['pk_testimonial_meta_nonce'] ) && wp_verify_nonce( $_POST['pk_testimonial_meta_nonce'], 'pk_testimonial_meta' ) ) {
        if ( current_user_can( 'edit_post', $post_id ) ) {
            if ( isset( $_POST['_pk_testimonial_role'] ) ) {
                update_post_meta( $post_id, '_pk_testimonial_role', sanitize_text_field( $_POST['_pk_testimonial_role'] ) );
            }
            if ( isset( $_POST['_pk_testimonial_company'] ) ) {
                update_post_meta( $post_id, '_pk_testimonial_company', sanitize_text_field( $_POST['_pk_testimonial_company'] ) );
            }
            if ( isset( $_POST['_pk_testimonial_rating'] ) ) {
                update_post_meta( $post_id, '_pk_testimonial_rating', absint( $_POST['_pk_testimonial_rating'] ) );
            }
        }
    }
}
add_action( 'save_post', 'pk_save_meta_boxes' );

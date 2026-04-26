<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * AJAX — Create Template
 */
function fleexkit_ajax_create_template() {
    check_ajax_referer( 'fleexkit_admin_nonce', 'nonce' );

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'Unauthorized.' );
    }

    $name    = sanitize_text_field( wp_unslash( $_POST['name']    ?? '' ) );
    $type    = sanitize_key(        wp_unslash( $_POST['type']    ?? '' ) );
    $builder = sanitize_key(        wp_unslash( $_POST['builder'] ?? 'theme' ) );

    if ( ! $name || ! $type ) {
        wp_send_json_error( 'Name and type are required.' );
    }

    $post_type = ( $builder === 'popup' ) ? 'fleexkit_popup' : 'fleexkit_theme';
    $doc_type  = ( $builder === 'popup' ) ? 'fleexkit-popup' : 'fleexkit-theme';

    $post_id = wp_insert_post( [
        'post_title'  => $name,
        'post_status' => 'publish',
        'post_type'   => $post_type,
    ] );

    if ( is_wp_error( $post_id ) ) {
        wp_send_json_error( $post_id->get_error_message() );
    }

    // ── Elementor required meta ───────────────────────────────────────────────
    // We set these late to ensure they aren't overwritten by any default hooks
    update_post_meta( $post_id, '_elementor_template_type', $doc_type );
    update_post_meta( $post_id, '_elementor_edit_mode',     'builder' );
    update_post_meta( $post_id, '_wp_page_template',        'elementor_canvas' );

    // ── FleexKit meta ─────────────────────────────────────────────────────────
    update_post_meta( $post_id, '_fleexkit_template_type', $type );
    update_post_meta( $post_id, '_fleexkit_conditions', [
        [ 'rule' => 'entire_site', 'sub_rule' => '', 'sub_value' => '' ],
    ] );

    wp_send_json_success( [
        'id'       => $post_id,
        'name'     => $name,
        'type'     => $type,
        'edit_url' => add_query_arg(
            [ 'post' => $post_id, 'action' => 'elementor' ],
            admin_url( 'post.php' )
        ),
    ] );
}
add_action( 'wp_ajax_fleexkit_create_template', 'fleexkit_ajax_create_template' );

/**
 * AJAX — Delete Template
 */
function fleexkit_ajax_delete_template() {
    check_ajax_referer( 'fleexkit_admin_nonce', 'nonce' );

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'Unauthorized.' );
    }

    $post_id = absint( $_POST['id'] ?? 0 );

    if ( ! $post_id ) {
        wp_send_json_error( 'Invalid ID.' );
    }

    $deleted = wp_delete_post( $post_id, true );

    if ( ! $deleted ) {
        wp_send_json_error( 'Could not delete template.' );
    }

    wp_send_json_success();
}
add_action( 'wp_ajax_fleexkit_delete_template', 'fleexkit_ajax_delete_template' );

/**
 * AJAX — Get Conditions
 */
function fleexkit_ajax_get_conditions() {
    check_ajax_referer( 'fleexkit_admin_nonce', 'nonce' );

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'Unauthorized.' );
    }

    $post_id    = absint( $_POST['id'] ?? 0 );
    $conditions = get_post_meta( $post_id, '_fleexkit_conditions', true );

    if ( ! is_array( $conditions ) || empty( $conditions ) ) {
        $conditions = [ [ 'rule' => 'entire_site', 'sub_rule' => '', 'sub_value' => '' ] ];
    }

    wp_send_json_success( $conditions );
}
add_action( 'wp_ajax_fleexkit_get_conditions', 'fleexkit_ajax_get_conditions' );

/**
 * AJAX — Save Conditions
 *
 * Condition object shape:
 *   { rule: string, sub_rule: string, sub_value: string }
 */
function fleexkit_ajax_save_conditions() {
    check_ajax_referer( 'fleexkit_admin_nonce', 'nonce' );

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'Unauthorized.' );
    }

    $post_id = absint( $_POST['id'] ?? 0 );

    if ( ! $post_id ) {
        wp_send_json_error( 'Invalid ID.' );
    }

    $raw        = wp_unslash( $_POST['conditions'] ?? '[]' );
    $conditions = json_decode( $raw, true );

    if ( ! is_array( $conditions ) ) {
        wp_send_json_error( 'Invalid conditions data.' );
    }

    $clean = [];
    foreach ( $conditions as $cond ) {
        $rule      = sanitize_key( $cond['rule']      ?? '' );
        $sub_rule  = sanitize_key( $cond['sub_rule']  ?? '' );
        $sub_value = sanitize_text_field( $cond['sub_value'] ?? '' );

        if ( ! $rule ) continue;

        $clean[] = [
            'rule'      => $rule,
            'sub_rule'  => $sub_rule,
            'sub_value' => $sub_value,
        ];
    }

    update_post_meta( $post_id, '_fleexkit_conditions', $clean );
    wp_send_json_success();
}
add_action( 'wp_ajax_fleexkit_save_conditions', 'fleexkit_ajax_save_conditions' );

/**
 * AJAX: Save Active Widgets
 */
function fleexkit_ajax_save_widgets() {
    check_ajax_referer( 'fleexkit_admin_nonce', 'nonce' );

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'Unauthorized' );
    }

    $widgets = isset( $_POST['widgets'] ) ? json_decode( stripslashes( $_POST['widgets'] ), true ) : [];

    if ( ! is_array( $widgets ) ) {
        wp_send_json_error( 'Invalid data' );
    }

    update_option( 'fleexkit_active_widgets', $widgets );
    wp_send_json_success();
}
add_action( 'wp_ajax_fleexkit_save_widgets', 'fleexkit_ajax_save_widgets' );

/**
 * AJAX: Save Active Modules
 */
function fleexkit_ajax_save_modules() {
    check_ajax_referer( 'fleexkit_admin_nonce', 'nonce' );

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'Unauthorized' );
    }

    $modules = isset( $_POST['modules'] ) ? json_decode( stripslashes( $_POST['modules'] ), true ) : [];

    if ( ! is_array( $modules ) ) {
        wp_send_json_error( 'Invalid data' );
    }

    update_option( 'fleexkit_active_modules', $modules );
    wp_send_json_success();
}
add_action( 'wp_ajax_fleexkit_save_modules', 'fleexkit_ajax_save_modules' );

/**
 * AJAX: Search Posts/Pages for Conditions
 */
function fleexkit_ajax_search_posts() {
    check_ajax_referer( 'fleexkit_admin_nonce', 'nonce' );

    $search    = sanitize_text_field( $_POST['search'] ?? '' );
    $post_type = sanitize_text_field( $_POST['post_type'] ?? 'post' );

    $query = new WP_Query( [
        's'              => $search,
        'post_type'      => $post_type,
        'posts_per_page' => 10,
        'post_status'    => 'publish',
    ] );

    $results = [];
    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $results[] = [
                'id'   => get_the_ID(),
                'text' => get_the_title(),
            ];
        }
    }
    wp_reset_postdata();

    wp_send_json_success( $results );
}
add_action( 'wp_ajax_fleexkit_search_posts', 'fleexkit_ajax_search_posts' );

/**
 * AJAX: Get Post Title by ID
 */
function fleexkit_ajax_get_post_title() {
    check_ajax_referer( 'fleexkit_admin_nonce', 'nonce' );

    $post_id = absint( $_POST['id'] ?? 0 );
    if ( ! $post_id ) {
        wp_send_json_error( 'Invalid ID' );
    }

    $title = get_the_title( $post_id );
    wp_send_json_success( $title );
}
add_action( 'wp_ajax_fleexkit_get_post_title', 'fleexkit_ajax_get_post_title' );

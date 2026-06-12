<?php
/**
 * Post meta for hiding page titles
 *
 * Adds a meta box with a checkbox to hide the page title on the frontend.
 * Uses proper nonce verification, capability checks, and sanitized input.
 * The underscore prefix on the meta key keeps it hidden from the Custom Fields UI.
 *
 * @package BBH-Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Returns whether the title should be hidden for the given post.
 *
 * @param int|null $post_id Post ID. Defaults to current post.
 * @return bool True if title should be hidden.
 */
function bbh_lite_should_hide_title( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    if ( ! $post_id ) {
        return false;
    }

    return (bool) get_post_meta( $post_id, '_bbh_lite_hide_title', true );
}

add_action( 'add_meta_boxes', 'bbh_lite_add_title_meta_box' );

/**
 * Registers the "Page Title" meta box for pages.
 */
function bbh_lite_add_title_meta_box() {
    add_meta_box(
        'bbh_lite_page_title_box',
        esc_html__( 'Page Title', 'bbh-lite' ),
        'bbh_lite_title_meta_box_html',
        'page',
        'side',
        'default'
    );
}

/**
 * Renders the meta box HTML.
 *
 * @param WP_Post $post The current post object.
 */
function bbh_lite_title_meta_box_html( $post ) {
    wp_nonce_field( 'bbh_lite_save_title_meta', 'bbh_lite_title_nonce' );

    $hide_title = (bool) get_post_meta( $post->ID, '_bbh_lite_hide_title', true );
    ?>
    <label>
        <input type="checkbox" name="bbh_lite_hide_title" value="1" <?php checked( $hide_title ); ?>>
        <?php esc_html_e( 'Hide page title', 'bbh-lite' ); ?>
    </label>
    <p class="description"><?php esc_html_e( 'Check this to hide the title on the front end.', 'bbh-lite' ); ?></p>
    <?php
}

add_action( 'save_post_page', 'bbh_lite_save_title_meta', 10, 3 );

/**
 * Saves the hide-title meta value.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 * @param bool    $update  Whether this is an existing post being updated.
 */
function bbh_lite_save_title_meta( $post_id, $post, $update ) {
    if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
        return;
    }

    if ( ! isset( $_POST['bbh_lite_title_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce( wp_unslash( $_POST['bbh_lite_title_nonce'] ), 'bbh_lite_save_title_meta' ) ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( ! empty( $_POST['bbh_lite_hide_title'] ) ) {
        update_post_meta( $post_id, '_bbh_lite_hide_title', '1' );
    } else {
        delete_post_meta( $post_id, '_bbh_lite_hide_title' );
    }
}

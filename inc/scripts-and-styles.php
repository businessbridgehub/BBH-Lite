<?php
/**
 * Enqueue scripts and styles
 *
 * @package BBH-Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_enqueue_scripts', 'bbh_lite_enqueue_scripts' );

function bbh_lite_enqueue_scripts() {
    $theme_version = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'bbh-lite-style',
        get_stylesheet_uri(),
        array(),
        $theme_version
    );

    wp_style_add_data( 'bbh-lite-style', 'rtl', 'replace' );

    wp_enqueue_script(
        'bbh-lite-navigation',
        BBH_LITE_URI . '/assets/js/main.js',
        array(),
        $theme_version,
        true
    );

    wp_localize_script(
        'bbh-lite-navigation',
        'bbhLiteNav',
        array(
            'openLabel'  => esc_html__( 'Open child menu', 'bbh-lite' ),
            'closeLabel' => esc_html__( 'Close child menu', 'bbh-lite' ),
        )
    );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }

    do_action( 'bbh_lite_after_enqueue_scripts' );
}

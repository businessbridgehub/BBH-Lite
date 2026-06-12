<?php
/**
 * Theme hooks and filters for extensibility
 *
 * @package BBH-Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function bbh_lite_header_before() {
    do_action( 'bbh_lite_header_before' );
}

function bbh_lite_header_after() {
    do_action( 'bbh_lite_header_after' );
}

function bbh_lite_content_before() {
    do_action( 'bbh_lite_content_before' );
}

function bbh_lite_content_after() {
    do_action( 'bbh_lite_content_after' );
}

function bbh_lite_footer_before() {
    do_action( 'bbh_lite_footer_before' );
}

function bbh_lite_footer_after() {
    do_action( 'bbh_lite_footer_after' );
}

add_filter( 'excerpt_length', 'bbh_lite_excerpt_length', 999 );

function bbh_lite_excerpt_length( $length ) {
    return apply_filters( 'bbh_lite_excerpt_length', 15 );
}

add_filter( 'excerpt_more', 'bbh_lite_excerpt_more' );

function bbh_lite_excerpt_more( $more ) {
    return apply_filters( 'bbh_lite_excerpt_more', ' &hellip;' );
}

add_filter( 'wp_trim_excerpt', 'bbh_lite_clean_excerpt', 10, 2 );

function bbh_lite_clean_excerpt( $text, $raw_excerpt ) {
    if ( empty( $raw_excerpt ) ) {
        $text = strip_shortcodes( $text );
        $text = str_replace( ']]>', ']]&gt;', $text );
    }
    return $text;
}

add_filter( 'body_class', 'bbh_lite_body_classes' );

function bbh_lite_body_classes( $classes ) {
    if ( is_active_sidebar( 'sidebar-1' ) ) {
        $classes[] = 'has-sidebar';
    }
    if ( is_multi_author() ) {
        $classes[] = 'group-blog';
    }
    if ( has_post_thumbnail() ) {
        $classes[] = 'has-featured-image';
    }
    if ( is_singular( 'page' ) && bbh_lite_should_hide_title() ) {
        $classes[] = 'bbh-hide-title';
    }
    return apply_filters( 'bbh_lite_body_classes', $classes );
}

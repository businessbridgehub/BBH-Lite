<?php
/**
 * Accessibility enhancements
 *
 * @package BBH-Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function bbh_lite_skip_link() {
    echo '<a class="skip-link screen-reader-text" href="#content">' . esc_html__( 'Skip to content', 'bbh-lite' ) . '</a>';
}
add_action( 'wp_body_open', 'bbh_lite_skip_link' );

function bbh_lite_aria_current_menu_item( $atts, $item, $args ) {
    if ( in_array( 'current-menu-item', $item->classes, true ) ) {
        $atts['aria-current'] = 'page';
    }
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'bbh_lite_aria_current_menu_item', 10, 3 );

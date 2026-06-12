<?php
/**
 * Plugin compatibility (Elementor, Gutenberg, WooCommerce, etc.)
 *
 * @package BBH-Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'elementor/loaded', 'bbh_lite_elementor_compat' );

function bbh_lite_elementor_compat() {
    add_theme_support( 'elementor' );

    add_action( 'elementor/theme/register_locations', function( $elementor_theme_manager ) {
        $elementor_theme_manager->register_location( 'header' );
        $elementor_theme_manager->register_location( 'footer' );
        $elementor_theme_manager->register_location( 'single' );
        $elementor_theme_manager->register_location( 'archive' );
    } );
}

add_filter( 'should_load_separate_core_block_assets', '__return_true' );

add_action( 'plugins_loaded', 'bbh_lite_woocommerce_compat' );

function bbh_lite_woocommerce_compat() {
    if ( class_exists( 'WooCommerce' ) ) {
        add_theme_support( 'woocommerce' );
        add_theme_support( 'wc-product-gallery-zoom' );
        add_theme_support( 'wc-product-gallery-lightbox' );
        add_theme_support( 'wc-product-gallery-slider' );
    }
}

do_action( 'bbh_lite_plugin_compatibility_loaded' );

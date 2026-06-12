<?php
/**
 * Theme setup and default configuration
 *
 * @package BBH-Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'after_setup_theme', 'bbh_lite_theme_setup' );

function bbh_lite_theme_setup() {
    load_theme_textdomain( 'bbh-lite', BBH_LITE_DIR . '/languages' );

    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'block-templates' );
    add_theme_support( 'block-styles' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'style.css' );

    add_theme_support( 'custom-background', array(
        'default-color' => 'ffffff',
    ) );

    add_theme_support( 'align-wide' );
    add_theme_support( 'custom-units', array( 'px', 'em', 'rem', 'vh', 'vw' ) );
    add_theme_support( 'custom-spacing' );
    add_theme_support( 'appearance-tools' );

    add_theme_support( 'wp-block-styles' );

    add_theme_support( 'custom-header' );

    add_post_type_support( 'page', 'editor' );

    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'bbh-lite' ),
        'footer'  => esc_html__( 'Footer Menu', 'bbh-lite' ),
    ) );

    global $content_width;
    if ( ! isset( $content_width ) ) {
        $content_width = 1200;
    }

    do_action( 'bbh_lite_after_theme_setup' );
}

add_action( 'init', 'bbh_lite_register_block_features' );

function bbh_lite_register_block_features() {
    if ( ! function_exists( 'register_block_style' ) ) {
        return;
    }

    register_block_style( 'core/paragraph', array(
        'name'  => 'bbh-lite-lead',
        'label' => esc_html__( 'Lead', 'bbh-lite' ),
    ) );

    if ( ! function_exists( 'register_block_pattern' ) ) {
        return;
    }

    register_block_pattern( 'bbh-lite/simple-hero', array(
        'title'       => esc_html__( 'Simple Hero', 'bbh-lite' ),
        'description' => esc_html__( 'A simple hero section with heading and paragraph.', 'bbh-lite' ),
        'categories'  => array( 'text' ),
        'content'     => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"primary","textColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"3rem"}}} -->
<h2 class="wp-block-heading has-text-align-center" style="font-size:3rem">' . esc_html__( 'Welcome to Our Site', 'bbh-lite' ) . '</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"1.25rem"}}} -->
<p class="has-text-align-center" style="font-size:1.25rem">' . esc_html__( 'A brief introduction to your organization, services, or mission statement.', 'bbh-lite' ) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->',
    ) );
}

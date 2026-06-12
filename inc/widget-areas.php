<?php
/**
 * Widget area registration
 *
 * @package BBH-Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'widgets_init', 'bbh_lite_register_sidebars' );

function bbh_lite_register_sidebars() {
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'bbh-lite' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here to appear in your sidebar.', 'bbh-lite' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 1', 'bbh-lite' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Add widgets to the first footer column.', 'bbh-lite' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 2', 'bbh-lite' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Add widgets to the second footer column.', 'bbh-lite' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 3', 'bbh-lite' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Add widgets to the third footer column.', 'bbh-lite' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 4', 'bbh-lite' ),
        'id'            => 'footer-4',
        'description'   => esc_html__( 'Add widgets to the fourth footer column.', 'bbh-lite' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    do_action( 'bbh_lite_widgets_registered' );
}

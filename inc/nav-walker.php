<?php
/**
 * Custom Walker for multi-level navigation dropdowns
 *
 * @package BBH-Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'BBH_Lite_Walker_Nav_Menu' ) ) {

    class BBH_Lite_Walker_Nav_Menu extends Walker_Nav_Menu {

        private $has_dropdown = false;

        public function start_lvl( &$output, $depth = 0, $args = null ) {
            if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
                $t = '';
                $n = '';
            } else {
                $t = "\t";
                $n = "\n";
            }
            $indent = str_repeat( $t, $depth );

            $aria_label = isset( $args->aria_label ) ? $args->aria_label : esc_html__( 'Submenu', 'bbh-lite' );

            $output .= sprintf( "%s<ul class=\"sub-menu\" role=\"menu\" aria-label=\"%s\">%s", $indent, esc_attr( $aria_label ), $n );
        }

        public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
            if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
                $t = '';
                $n = '';
                $q = '';
            } else {
                $t = "\t";
                $n = "\n";
                $q = '"';
            }
            $indent = ( $depth ) ? str_repeat( $t, $depth ) : '';

            $classes   = empty( $item->classes ) ? array() : (array) $item->classes;
            $classes[] = 'menu-item-' . $item->ID;

            if ( $args->walker->has_children ) {
                $classes[] = 'menu-item-has-children';
            }

            $class_names = implode( ' ', array_filter( $classes ) );
            $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

            $output .= $indent . '<li' . $class_names . '>';

            $atts           = array();
            $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
            $atts['target'] = ! empty( $item->target ) ? $item->target : '';
            if ( '_blank' === $item->target && empty( $item->xfn ) ) {
                $atts['rel'] = 'noopener noreferrer';
            } else {
                $atts['rel'] = $item->xfn;
            }
            $atts['href']         = ! empty( $item->url ) ? $item->url : '';
            $atts['aria-current'] = in_array( 'current-menu-item', $classes, true ) ? 'page' : '';

            if ( $args->walker->has_children && $depth > 0 ) {
                $atts['aria-haspopup'] = 'true';
                $atts['aria-expanded'] = 'false';
            }

            $atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

            $attributes = '';
            foreach ( $atts as $attr => $value ) {
                if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
                    $value        = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                    $attributes  .= ' ' . $attr . '=' . $q . $value . $q;
                }
            }

            $title = apply_filters( 'the_title', $item->title, $item->ID );
            $title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

            $item_output  = isset( $args->before ) ? $args->before : '';
            $item_output .= '<a' . $attributes . '>';
            $item_output .= isset( $args->link_before ) ? $args->link_before : '';
            $item_output .= $title;
            $item_output .= isset( $args->link_after ) ? $args->link_after : '';
            $item_output .= '</a>';
            $item_output .= isset( $args->after ) ? $args->after : '';

            $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
        }
    }
}

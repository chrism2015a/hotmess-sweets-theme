<?php
/**
 * Custom nav walker adding ARIA support to menus.
 *
 * @package Hotmess_Sweets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extends the default walker with aria attributes.
 */
class Hotmess_Sweets_Walker_Nav extends Walker_Nav_Menu {

	/**
	 * Starts the list before the elements are added.
	 *
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= "\n<ul class=\"sub-menu sub-menu-depth-" . (int) $depth . "\">";
	}

	/**
	 * Starts the element output.
	 *
	 * @param string   $output Used to append additional content.
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 * @param int      $id     Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . (int) $item->ID;

		if ( in_array( 'menu-item-has-children', $classes, true ) ) {
			$classes[] = 'hs-has-children';
		}

		$class_names = implode( ' ', array_filter( array_map( 'sanitize_html_class', $classes ) ) );

		$attributes  = 'id="menu-item-' . (int) $item->ID . '"';
		$attributes .= ' class="' . esc_attr( $class_names ) . '"';

		$title = apply_filters( 'the_title', $item->title, $item->ID );

		$output .= '<li"' . $attributes . '>';
		$output .= '<a href="' . esc_url( $item->url ) . '"' . ( $args->target ? ' target="' . esc_attr( $args->target ) . '"' : '' ) . '>';
		$output .= esc_html( $title );
		$output .= '</a>';
	}
}
<?php
defined( 'ABSPATH' ) || exit;

// Header menu only: add the classes the template's CSS expects.
add_filter( 'nav_menu_css_class', function ( $classes, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$classes[] = 'nav-item';
		if ( in_array( 'menu-item-has-children', $classes, true ) ) {
			$classes[] = 'submenu';
		}
	}
	return $classes;
}, 10, 3 );

add_filter( 'nav_menu_link_attributes', function ( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$atts['class'] = 'nav-link';
	}
	return $atts;
}, 10, 3 );

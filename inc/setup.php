<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'script', 'style' ) );
	register_nav_menus( array(
		'primary'  => 'Header Menu',
		'footer_1' => 'Footer: Quick Links',
		'footer_2' => 'Footer: Our Services',
		'footer_3' => 'Footer: Bottom Links',
	) );
} );

// Templates depend on ACF; show a clear message instead of a PHP error.
add_filter( 'template_include', function ( $template ) {
	if ( ! function_exists( 'get_field' ) ) {
		wp_die( 'The Avenix theme needs the ACF PRO plugin. Please activate it.' );
	}
	return $template;
} );

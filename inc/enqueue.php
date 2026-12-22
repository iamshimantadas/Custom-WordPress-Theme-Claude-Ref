<?php
defined( 'ABSPATH' ) || exit;

function avenix_asset_ver( $path ) {
	$file = get_template_directory() . '/assets/' . $path;
	return is_file( $file ) ? (string) filemtime( $file ) : null;
}

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri() . '/assets/';

	wp_enqueue_style( 'avenix-fonts', 'https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap', array(), null );

	$styles = array( 'bootstrap.min', 'slicknav.min', 'swiper-bundle.min', 'all', 'animate', 'magnific-popup', 'mousecursor', 'plyr', 'custom' );
	foreach ( $styles as $name ) {
		wp_enqueue_style( 'avenix-' . $name, $uri . 'css/' . $name . '.css', array(), avenix_asset_ver( 'css/' . $name . '.css' ) );
	}

	// The template scripts use the global "$", which WordPress jQuery does not define.
	wp_enqueue_script( 'jquery' );
	wp_add_inline_script( 'jquery-core', 'window.$ = window.jQuery;' );

	$scripts = array( 'bootstrap.min', 'validator.min', 'jquery.slicknav', 'swiper-bundle.min', 'jquery.waypoints.min', 'counter.min', 'jquery.magnific-popup.min', 'lenis.min', 'parallaxie', 'gsap.min', 'magiccursor', 'SplitText.min', 'ScrollTrigger.min', 'jquery.mb.YTPlayer.min', 'plyr', 'wow', 'function' );
	$previous = 'jquery';
	foreach ( $scripts as $name ) {
		$handle = 'avenix-' . str_replace( '.', '-', $name );
		wp_enqueue_script( $handle, $uri . 'js/' . $name . '.js', array( $previous ), avenix_asset_ver( 'js/' . $name . '.js' ), true );
		$previous = $handle;
	}
} );

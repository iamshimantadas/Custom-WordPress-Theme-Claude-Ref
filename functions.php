<?php
/**
 * Avenix theme.
 *
 * @package Avenix
 */

defined( 'ABSPATH' ) || exit;

foreach ( array( 'setup', 'helpers', 'enqueue', 'menus', 'demo-loader' ) as $avenix_file ) {
	require get_template_directory() . '/inc/' . $avenix_file . '.php';
}

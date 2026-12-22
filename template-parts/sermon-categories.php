<?php
defined( 'ABSPATH' ) || exit;
$terms = get_the_terms( (int) $args['id'], 'sermon_category' );
if ( is_array( $terms ) ) {
	echo esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) );
}

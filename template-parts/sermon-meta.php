<?php
/** "Aug 03 - on 7:00 am - 11:00 am" for one sermon. Args: id. */
defined( 'ABSPATH' ) || exit;
$av_id    = (int) $args['id'];
$stamp = strtotime( avenix_str( get_field( 'sermon_date', $av_id, false ) ) );
echo esc_html( implode( ' - ', array_filter( array(
	$stamp ? gmdate( 'M d', $stamp ) : '',
	avenix_str( get_field( 'time_text', $av_id ) ),
) ) ) );

<?php
/**
 * Output helpers. Every one accepts empty, missing or unexpected values.
 */
defined( 'ABSPATH' ) || exit;

function avenix_str( $value ) {
	return is_scalar( $value ) ? trim( (string) $value ) : '';
}

function avenix_text( $value ) {
	echo esc_html( avenix_str( $value ) );
}

/** Text that may contain simple markup such as <span>. */
function avenix_html( $value ) {
	echo wp_kses_post( avenix_str( $value ) );
}

/** WYSIWYG content. */
function avenix_content( $value ) {
	$value = avenix_str( $value );
	if ( '' !== $value ) {
		echo do_shortcode( wp_kses_post( wpautop( $value ) ) );
	}
}

function avenix_shortcode( $value ) {
	$value = avenix_str( $value );
	if ( '' !== $value ) {
		echo do_shortcode( $value ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

function avenix_img_url( $value ) {
	if ( is_array( $value ) ) {
		$value = isset( $value['ID'] ) ? $value['ID'] : ( isset( $value['url'] ) ? $value['url'] : '' );
	}
	if ( is_numeric( $value ) ) {
		return (string) wp_get_attachment_url( (int) $value );
	}
	return avenix_str( $value );
}

function avenix_img( $value, $alt = '' ) {
	$url = avenix_img_url( $value );
	if ( '' === $url ) {
		return;
	}
	if ( '' === $alt && is_numeric( $value ) ) {
		$alt = avenix_str( get_post_meta( (int) $value, '_wp_attachment_image_alt', true ) );
	}
	printf( '<img src="%s" alt="%s">', esc_url( $url ), esc_attr( $alt ) );
}

/** Anchor from an ACF link field. $wrap puts the label in a <span>. */
function avenix_button( $link, $class = '', $wrap = false ) {
	if ( ! is_array( $link ) || empty( $link['url'] ) || empty( $link['title'] ) ) {
		return;
	}
	$label = esc_html( $link['title'] );
	printf(
		'<a href="%s" class="%s"%s>%s</a>',
		esc_url( $link['url'] ),
		esc_attr( $class ),
		empty( $link['target'] ) ? '' : ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"',
		$wrap ? '<span>' . $label . '</span>' : $label
	);
}

function avenix_url( $link ) {
	return is_array( $link ) && ! empty( $link['url'] ) ? $link['url'] : '#';
}

/** data-wow-delay attribute for the n-th item of a grid. */
function avenix_delay( $index, $step = 0.25 ) {
	if ( $index > 0 ) {
		printf( ' data-wow-delay="%ss"', esc_attr( (string) round( $index * $step, 2 ) ) );
	}
}

function avenix_bg( $value ) {
	$url = avenix_img_url( $value );
	if ( '' !== $url ) {
		printf( ' style="background-image:url(\'%s\')"', esc_url( $url ) );
	}
}

/** Published post IDs from a Post Object value. */
function avenix_ids( $value ) {
	$ids = array();
	foreach ( (array) $value as $item ) {
		$id = $item instanceof WP_Post ? $item->ID : (int) $item;
		if ( $id && 'publish' === get_post_status( $id ) ) {
			$ids[] = $id;
		}
	}
	return $ids;
}

/** Selected IDs, or every published entry of the type when nothing is selected. */
function avenix_selected_or_all( $value, $post_type ) {
	$ids = avenix_ids( $value );
	if ( $ids ) {
		return $ids;
	}
	return get_posts( array(
		'post_type'   => $post_type,
		'numberposts' => -1,
		'fields'      => 'ids',
		'orderby'     => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	) );
}

function avenix_part( $name, $args = array() ) {
	get_template_part( 'template-parts/' . $name, null, $args );
}

/** Numbered pagination in the template's markup. */
function avenix_pagination( $total, $current ) {
	if ( $total < 2 ) {
		return;
	}
	echo '<div class="col-lg-12"><div class="page-pagination wow fadeInUp" data-wow-delay="0.5s"><ul class="pagination">';
	if ( $current > 1 ) {
		printf( '<li><a href="%s"><i class="fa-solid fa-arrow-left-long"></i></a></li>', esc_url( get_pagenum_link( $current - 1 ) ) );
	}
	for ( $i = 1; $i <= $total; $i++ ) {
		printf( '<li%s><a href="%s">%d</a></li>', $i === $current ? ' class="active"' : '', esc_url( get_pagenum_link( $i ) ), (int) $i );
	}
	if ( $current < $total ) {
		printf( '<li><a href="%s"><i class="fa-solid fa-arrow-right-long"></i></a></li>', esc_url( get_pagenum_link( $current + 1 ) ) );
	}
	echo '</ul></div></div>';
}

/** Paged grid of one post type, rendered with a card part. */
function avenix_listing( $post_type, $per_page, $card, $col ) {
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	$query = new WP_Query( array(
		'post_type'      => $post_type,
		'post_status'    => 'publish',
		'posts_per_page' => $per_page > 0 ? (int) $per_page : 6,
		'paged'          => $paged,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	) );
	$index = 0;
	foreach ( $query->posts as $post ) {
		echo '<div class="' . esc_attr( $col ) . '">';
		avenix_part( $card, array( 'id' => $post->ID, 'index' => $index++ ) );
		echo '</div>';
	}
	avenix_pagination( (int) $query->max_num_pages, $paged );
}

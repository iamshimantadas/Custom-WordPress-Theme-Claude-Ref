<?php
/** Scrolling ticker. Args: field. The list is printed twice for a seamless loop. */
defined( 'ABSPATH' ) || exit;
$field = isset( $args['field'] ) ? $args['field'] : 'ticker_items';
?>
<div class="scrolling-ticker-box">
	<?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
		<div class="scrolling-content">
			<?php while ( have_rows( $field, get_queried_object_id() ) ) : the_row(); ?>
				<span><?php avenix_img( get_sub_field( 'icon' ) ); ?><?php avenix_text( get_sub_field( 'text' ) ); ?></span>
			<?php endwhile; ?>
		</div>
	<?php endfor; ?>
</div>

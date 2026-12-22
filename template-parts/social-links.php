<?php
defined( 'ABSPATH' ) || exit;
$link_class = isset( $args['class'] ) ? $args['class'] : '';
?>
<ul>
	<?php while ( have_rows( 'social_links', 'option' ) ) : the_row(); ?>
		<li><a href="<?php echo esc_url( avenix_str( get_sub_field( 'url' ) ) ?: '#' ); ?>" class="<?php echo esc_attr( $link_class ); ?>"><i class="<?php echo esc_attr( avenix_str( get_sub_field( 'icon' ) ) ); ?>"></i></a></li>
	<?php endwhile; ?>
</ul>

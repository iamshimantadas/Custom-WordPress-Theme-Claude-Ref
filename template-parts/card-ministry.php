<?php
defined( 'ABSPATH' ) || exit;
$av_id = (int) $args['id'];
?>
<div class="ministries-item wow fadeInUp"<?php avenix_delay( (int) $args['index'] ); ?>>
	<div class="ministries-image" data-cursor-text="View">
		<a href="<?php echo esc_url( get_permalink( $av_id ) ); ?>">
			<figure><?php avenix_img( get_field( 'card_image', $av_id ) ); ?></figure>
		</a>
	</div>
	<div class="ministries-content">
		<h3><?php echo esc_html( get_the_title( $av_id ) ); ?></h3>
	</div>
	<div class="ministries-btn">
		<a href="<?php echo esc_url( get_permalink( $av_id ) ); ?>" class="readmore-btn"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/arrow-white.svg" alt=""></a>
	</div>
</div>

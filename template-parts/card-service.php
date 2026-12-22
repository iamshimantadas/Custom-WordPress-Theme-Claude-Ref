<?php
defined( 'ABSPATH' ) || exit;
$av_id   = (int) $args['id'];
$step = isset( $args['step'] ) ? $args['step'] : 0.25;
?>
<div class="service-item wow fadeInUp"<?php avenix_delay( (int) $args['index'], $step ); ?>>
	<div class="icon-box"><?php avenix_img( get_field( 'card_icon', $av_id ) ); ?></div>
	<div class="service-body">
		<p><?php avenix_text( get_field( 'card_text', $av_id ) ); ?></p>
	</div>
	<div class="service-footer">
		<div class="service-content">
			<h3><?php echo esc_html( get_the_title( $av_id ) ); ?></h3>
		</div>
		<div class="service-btn">
			<a href="<?php echo esc_url( get_permalink( $av_id ) ); ?>" class="readmore-btn"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/arrow-white.svg" alt=""></a>
		</div>
	</div>
</div>

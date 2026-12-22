<?php
defined( 'ABSPATH' ) || exit;
$av_id      = (int) $args['id'];
$url     = get_permalink( $av_id );
$percent = (int) get_field( 'card_percent', $av_id );
?>
<div class="campaign-item wow fadeInUp"<?php avenix_delay( (int) $args['index'] ); ?>>
	<div class="campaign-image">
		<figure>
			<a href="<?php echo esc_url( $url ); ?>" class="image-anime" data-cursor-text="View"><?php avenix_img( get_field( 'card_image', $av_id ) ); ?></a>
		</figure>
	</div>
	<div class="campaign-body">
		<div class="campaign-content">
			<h2><?php echo esc_html( get_the_title( $av_id ) ); ?></h2>
			<p><?php avenix_text( get_field( 'card_text', $av_id ) ); ?></p>
		</div>
		<div class="campaign-btn">
			<a href="<?php echo esc_url( $url ); ?>" class="read-more-btn">donate</a>
		</div>
		<div class="skills-progress-bar">
			<div class="skillbar" data-percent="<?php echo (int) $percent; ?>%">
				<div class="skill-data">
					<div class="skill-title"><span><?php avenix_text( get_field( 'card_current', $av_id ) ); ?></span> of <?php avenix_text( get_field( 'card_target', $av_id ) ); ?></div>
					<div class="skill-no"><span><?php echo (int) $percent; ?>%</span> Donations</div>
				</div>
				<div class="skill-progress">
					<div class="count-bar"></div>
				</div>
			</div>
		</div>
	</div>
</div>

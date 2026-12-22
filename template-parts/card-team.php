<?php
defined( 'ABSPATH' ) || exit;
$av_id   = (int) $args['id'];
$step = isset( $args['step'] ) ? $args['step'] : 0.25;
?>
<div class="team-member-item wow fadeInUp"<?php avenix_delay( (int) $args['index'], $step ); ?>>
	<div class="team-image">
		<figure class="image-anime"><?php avenix_img( get_field( 'photo', $av_id ), get_the_title( $av_id ) ); ?></figure>
		<div class="team-social-icon">
			<ul>
				<?php while ( have_rows( 'socials', $av_id ) ) : the_row(); ?>
					<li><a href="<?php echo esc_url( avenix_str( get_sub_field( 'url' ) ) ?: '#' ); ?>" class="social-icon"><i class="<?php echo esc_attr( avenix_str( get_sub_field( 'icon' ) ) ); ?>"></i></a></li>
				<?php endwhile; ?>
			</ul>
		</div>
	</div>
	<div class="team-content">
		<h3><?php echo esc_html( get_the_title( $av_id ) ); ?></h3>
		<p><?php avenix_text( get_field( 'role', $av_id ) ); ?></p>
	</div>
</div>

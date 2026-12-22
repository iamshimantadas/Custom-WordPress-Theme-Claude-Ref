<?php
/* Template Name: Contact */
defined( 'ABSPATH' ) || exit;
get_header();
$av_id = get_queried_object_id();
avenix_part( 'page-header' );
?>

<div class="page-contact-us">
	<div class="container">
		<div class="row align-items-center">
			<!-- Contact info -->
			<div class="col-lg-6">
				<div class="contact-information">
					<div class="section-title">
						<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'contact_subtitle', $av_id ) ); ?></h3>
						<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'contact_title', $av_id ) ); ?></h2>
						<p class="wow fadeInUp" data-wow-delay="0.25s"><?php avenix_text( get_field( 'contact_text', $av_id ) ); ?></p>
					</div>
					<div class="contact-info-list">
						<?php $i = 1; while ( have_rows( 'contact_items', $av_id ) ) : the_row(); ?>
							<div class="contact-info-item wow fadeInUp"<?php avenix_delay( $i++ ); ?>>
								<div class="icon-box"><?php avenix_img( get_sub_field( 'icon' ) ); ?></div>
								<div class="contact-info-content">
									<p><?php avenix_text( get_sub_field( 'label' ) ); ?></p>
									<h3><?php avenix_text( get_sub_field( 'value' ) ); ?></h3>
								</div>
							</div>
						<?php endwhile; ?>
					</div>
				</div>
			</div>
			<!-- Form -->
			<div class="col-lg-6">
				<div class="contact-us-form wow fadeInUp" data-wow-delay="0.25s">
					<?php avenix_shortcode( get_field( 'contact_form', $av_id ) ); ?>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Map -->
<?php $map = avenix_str( get_field( 'map_url', $av_id ) ); if ( $map ) : ?>
	<div class="google-map">
		<div class="container-fluid">
			<div class="row no-gutter">
				<div class="col-lg-12">
					<div class="google-map-iframe">
						<iframe src="<?php echo esc_url( $map ); ?>" title="Map" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>

<?php
get_footer();

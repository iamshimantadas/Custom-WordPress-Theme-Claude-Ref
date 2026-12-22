<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$av_id = get_the_ID();
	avenix_part( 'page-header', array(
		'title'  => esc_html( get_the_title() ),
		'parent' => get_field( 'campaigns_page', 'option' ),
	) );
	?>
	<div class="page-campaign-single">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
					<div class="campaign-single-content">
						<div class="campaign-featured-image">
							<figure class="image-anime reveal"><?php avenix_img( get_field( 'card_image', $av_id ) ); ?></figure>
						</div>

						<!-- Progress -->
						<div class="campaign-donate-box">
							<div class="skills-progress-bar">
								<div class="skillbar" data-percent="<?php echo (int) get_field( 'percent', $av_id ); ?>%">
									<div class="skill-progress"><div class="count-bar"></div></div>
								</div>
							</div>
							<div class="campaign-donate-content">
								<?php foreach ( array( 'raised' => 'campaign-raised', 'donations' => 'campaign-donations', 'goal' => 'campaign-goal' ) as $field => $class ) : ?>
									<div class="campaign-donate-item <?php echo esc_attr( $class ); ?>">
										<h3>$<span class="counter"><?php avenix_text( get_field( $field, $av_id ) ); ?></span></h3>
										<p><?php echo esc_html( $field ); ?></p>
									</div>
								<?php endforeach; ?>
							</div>
						</div>

						<!-- Content -->
						<div class="campaign-entry">
							<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'entry_title', $av_id ) ); ?></h2>
							<?php avenix_content( get_field( 'entry_content', $av_id ) ); ?>
							<?php $gallery = array_values( array_filter( (array) get_field( 'entry_gallery', $av_id ) ) ); if ( $gallery ) : ?>
								<div class="campaign-entry-gallery">
									<div class="row gallery-items">
										<?php foreach ( $gallery as $i => $image ) : ?>
											<div class="col-lg-3 col-6">
												<div class="campaign-gallery wow fadeInUp" data-wow-delay="<?php echo esc_attr( (string) round( ( $i + 1 ) * 0.2, 1 ) ); ?>s" data-cursor-text="View">
													<a href="<?php echo esc_url( avenix_img_url( $image ) ); ?>"><figure class="image-anime"><?php avenix_img( $image ); ?></figure></a>
												</div>
											</div>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<!-- FAQs -->
						<div class="campaign-single-faqs">
							<div class="section-title">
								<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_text( get_field( 'core_single_heading', 'option' ) ); ?></h2>
							</div>
							<?php avenix_part( 'faqs', array( 'id' => $av_id ) ); ?>
						</div>
						<?php avenix_part( 'share' ); ?>
					</div>
				</div>

				<!-- Sidebar -->
				<div class="col-lg-4">
					<div class="campaign-single-sidebar">
						<div class="campaign-sidebar-title">
							<h3 class="wow fadeInUp"><?php avenix_html( get_field( 'give_title', 'option' ) ); ?></h3>
							<p class="wow fadeInUp" data-wow-delay="0.25s"><?php avenix_text( get_field( 'give_text', 'option' ) ); ?></p>
						</div>
						<div class="campaign-donate-form">
							<?php avenix_shortcode( get_field( 'campaign_form', 'option' ) ); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
endwhile;
get_footer();

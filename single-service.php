<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$av_id = get_the_ID();
	avenix_part( 'page-header', array(
		'title'  => avenix_str( get_field( 'header_title', $av_id ) ) ?: esc_html( get_the_title() ),
		'parent' => get_field( 'services_page', 'option' ),
	) );
	?>
	<div class="page-service-single">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
					<div class="service-single-content">
						<!-- Slider -->
						<?php if ( have_rows( 'slides', $av_id ) ) : ?>
							<div class="service-single-slider">
								<div class="swiper">
									<div class="swiper-wrapper">
										<?php while ( have_rows( 'slides', $av_id ) ) : the_row(); ?>
											<div class="swiper-slide">
												<div class="service-slider-image"><figure><?php avenix_img( get_sub_field( 'image' ) ); ?></figure></div>
											</div>
										<?php endwhile; ?>
									</div>
									<div class="service-single-btn">
										<div class="service-single-button-prev"></div>
										<div class="service-single-button-next"></div>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<!-- Content -->
						<div class="service-entry">
							<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'entry_title', $av_id ) ); ?></h2>
							<?php avenix_content( get_field( 'entry_content', $av_id ) ); ?>
						</div>

						<!-- FAQs -->
						<div class="service-single-faqs">
							<div class="section-title">
								<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_text( get_field( 'core_single_heading', 'option' ) ); ?></h2>
							</div>
							<?php avenix_part( 'faqs', array( 'id' => $av_id ) ); ?>
						</div>
					</div>
				</div>

				<!-- Sidebar -->
				<div class="col-lg-4">
					<div class="service-sidebar">
						<div class="service-catagery-list wow fadeInUp">
							<h3><?php avenix_text( get_field( 'service_sidebar_title', 'option' ) ); ?></h3>
							<ul>
								<?php foreach ( avenix_selected_or_all( get_field( 'service_sidebar_list', 'option' ), 'service' ) as $item ) : ?>
									<li><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.25s">
							<div class="cta-contact-item">
								<div class="icon-box"><?php avenix_img( get_field( 'service_cta_icon', 'option' ) ); ?></div>
								<div class="cta-contact-content">
									<h2><?php avenix_text( get_field( 'service_cta_title', 'option' ) ); ?></h2>
									<p><?php avenix_text( get_field( 'service_cta_text', 'option' ) ); ?></p>
								</div>
								<div class="cta-contact-btn">
									<?php avenix_button( get_field( 'service_cta_button', 'option' ), 'btn-default btn-highlighted' ); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
endwhile;
get_footer();

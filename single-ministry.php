<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$av_id = get_the_ID();
	avenix_part( 'page-header', array(
		'title'  => avenix_str( get_field( 'header_title', $av_id ) ) ?: esc_html( get_the_title() ),
		'parent' => get_field( 'ministries_page', 'option' ),
	) );
	?>
	<div class="page-ministry-single">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
					<div class="ministry-single-content">
						<!-- Slider -->
						<?php if ( have_rows( 'slides', $av_id ) ) : ?>
							<div class="ministry-single-slider">
								<div class="swiper">
									<div class="swiper-wrapper">
										<?php while ( have_rows( 'slides', $av_id ) ) : the_row(); ?>
											<div class="swiper-slide">
												<div class="ministry-slider-image"><figure class="image-anime"><?php avenix_img( get_sub_field( 'image' ) ); ?></figure></div>
											</div>
										<?php endwhile; ?>
									</div>
									<div class="swiper-pagination"></div>
								</div>
							</div>
						<?php endif; ?>

						<!-- Content -->
						<div class="ministry-entry">
							<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'entry_title', $av_id ) ); ?></h2>
							<?php avenix_content( get_field( 'entry_content', $av_id ) ); ?>
							<?php if ( have_rows( 'entry_images', $av_id ) ) : ?>
								<div class="ministry-entry-image">
									<div class="row">
										<?php $i = 1; while ( have_rows( 'entry_images', $av_id ) ) : the_row(); ?>
											<div class="col-md-6 col-12">
												<div class="ministry-entry-img-<?php echo (int) ( $i++ % 2 ? 1 : 2 ); ?>">
													<figure class="image-anime reveal"><?php avenix_img( get_sub_field( 'image' ) ); ?></figure>
												</div>
											</div>
										<?php endwhile; ?>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<!-- FAQs -->
						<div class="ministry-single-faqs">
							<div class="section-title">
								<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_text( get_field( 'core_single_heading', 'option' ) ); ?></h2>
							</div>
							<?php avenix_part( 'faqs', array( 'id' => $av_id ) ); ?>
						</div>
					</div>
				</div>

				<!-- Sidebar -->
				<div class="col-lg-4">
					<div class="ministry-single-sidebar wow fadeInUp" data-wow-delay="0.25s">
						<?php
						$boxes = array(
							'meeting_times' => array( 'fa-regular fa-clock', 'times_title' ),
							'schedule'      => array( 'fa-solid fa-calendar-days', 'schedule_title' ),
							'location'      => array( 'fa-solid fa-location-dot', 'location_title' ),
						);
						foreach ( $boxes as $field => $box ) :
							if ( ! have_rows( $field, $av_id ) ) {
								continue;
							}
							?>
							<div class="ministry-single-box">
								<div class="ministry-single-info">
									<div class="icon-box"><i class="<?php echo esc_attr( $box[0] ); ?>"></i></div>
									<div class="ministry-single-info-content">
										<h3><?php avenix_text( get_field( $box[1], 'option' ) ); ?></h3>
									</div>
								</div>
								<div class="ministry-single-info-list">
									<ul>
										<?php while ( have_rows( $field, $av_id ) ) : the_row(); ?>
											<li><?php avenix_text( get_sub_field( 'text' ) ); ?></li>
										<?php endwhile; ?>
									</ul>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
endwhile;
get_footer();

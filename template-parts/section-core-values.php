<?php defined( 'ABSPATH' ) || exit; ?>
<div class="core-value">
	<div class="container">
		<div class="row align-items-center section-row">
			<div class="col-lg-12">
				<div class="section-title">
					<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'core_subtitle', 'option' ) ); ?></h3>
					<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'core_title', 'option' ) ); ?></h2>
				</div>
			</div>
		</div>
		<div class="row align-items-center">
			<div class="col-lg-6">
				<?php avenix_part( 'faqs' ); ?>
			</div>
			<div class="col-lg-6">
				<div class="core-value-slider">
					<div class="swiper">
						<div class="swiper-wrapper">
							<?php while ( have_rows( 'core_slides', 'option' ) ) : the_row(); ?>
								<div class="swiper-slide">
									<div class="core-value-slider-img">
										<figure class="image-anime"><?php avenix_img( get_sub_field( 'image' ) ); ?></figure>
									</div>
								</div>
							<?php endwhile; ?>
						</div>
						<div class="core-value-btn">
							<div class="core-value-button-prev"></div>
							<div class="core-value-button-next"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$av_id = get_the_ID();
	avenix_part( 'page-header', array(
		'title'  => esc_html( get_the_title() ),
		'parent' => get_field( 'sermons_page', 'option' ),
	) );
	?>
	<div class="page-sermons-single">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
					<div class="sermons-single-content">
						<!-- Audio -->
						<?php $audio = avenix_str( get_field( 'audio_url', $av_id ) ); if ( $audio ) : ?>
							<div class="sermons-audio-player">
								<audio id="player" controls><source src="<?php echo esc_url( $audio ); ?>" type="audio/mpeg"></audio>
							</div>
						<?php endif; ?>
						<div class="sermons-featured-image">
							<figure class="image-anime reveal"><?php avenix_img( get_field( 'card_image', $av_id ) ); ?></figure>
						</div>

						<!-- Content -->
						<div class="sermons-entry">
							<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'entry_title', $av_id ) ); ?></h2>
							<?php avenix_content( get_field( 'entry_content', $av_id ) ); ?>
						</div>
						<?php avenix_part( 'share' ); ?>
					</div>
				</div>

				<!-- Sidebar -->
				<div class="col-lg-4">
					<div class="sermons-sidebar wow fadeInUp" data-wow-delay="0.25s">
						<div class="about-sermons-sidebar">
							<div class="about-sermons-title">
								<h3><?php avenix_text( get_field( 'sermon_about_title', 'option' ) ); ?></h3>
							</div>
							<div class="about-sermons-item">
								<div class="icon-box"><i class="fa-solid fa-user"></i></div>
								<div class="about-sermons-content">
									<h3><?php avenix_text( get_field( 'sermon_from_label', 'option' ) ); ?></h3>
									<p><?php avenix_text( get_field( 'speaker', $av_id ) ); ?></p>
								</div>
							</div>
							<div class="about-sermons-item">
								<div class="icon-box"><i class="fa-solid fa-tag"></i></div>
								<div class="about-sermons-content">
									<h3><?php avenix_text( get_field( 'sermon_category_label', 'option' ) ); ?></h3>
									<p><?php avenix_part( 'sermon-categories', array( 'id' => $av_id ) ); ?></p>
								</div>
							</div>
							<div class="about-sermons-item">
								<div class="icon-box"><i class="fa-solid fa-calendar-days"></i></div>
								<div class="about-sermons-content">
									<h3><?php avenix_text( get_field( 'sermon_date_label', 'option' ) ); ?></h3>
									<p><?php avenix_part( 'sermon-meta', array( 'id' => $av_id ) ); ?></p>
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

<?php
/* Template Name: Home */
defined( 'ABSPATH' ) || exit;
get_header();
$av_id  = get_queried_object_id();
$uri = get_template_directory_uri() . '/assets/images/';
?>

<!-- Hero -->
<div class="hero hero-video">
	<div class="hero-bg-video">
		<?php $video = avenix_str( get_field( 'hero_video', $av_id ) ); if ( $video ) : ?>
			<video autoplay muted loop playsinline id="myVideo"><source src="<?php echo esc_url( $video ); ?>"></video>
		<?php endif; ?>
	</div>
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-12">
				<div class="hero-content">
					<div class="section-title">
						<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'hero_subtitle', $av_id ) ); ?></h3>
						<h1 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'hero_title', $av_id ) ); ?></h1>
						<p class="wow fadeInUp" data-wow-delay="0.25s"><?php avenix_text( get_field( 'hero_text', $av_id ) ); ?></p>
					</div>
					<div class="hero-content-body wow fadeInUp" data-wow-delay="0.5s">
						<?php while ( have_rows( 'hero_buttons', $av_id ) ) : the_row(); ?>
							<?php avenix_button( get_sub_field( 'button' ), get_sub_field( 'highlighted' ) ? 'btn-default btn-highlighted' : 'btn-default', true ); ?>
						<?php endwhile; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="down-arrow">
		<a href="#home-about"><i class="fa-solid fa-arrow-down-long"></i></a>
	</div>
</div>

<!-- Ticker -->
<div class="our-scrolling-ticker">
	<?php avenix_part( 'ticker', array( 'field' => 'ticker_items' ) ); ?>
</div>

<!-- About -->
<?php avenix_part( 'section-about', array( 'id' => 'home-about', 'button' => get_field( 'home_about_button', $av_id ) ) ); ?>

<!-- Worship -->
<div class="join-worship">
	<div class="container">
		<div class="row section-row">
			<div class="col-lg-12">
				<div class="section-title">
					<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'worship_subtitle', $av_id ) ); ?></h3>
					<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'worship_title', $av_id ) ); ?></h2>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-6">
				<?php $link = get_field( 'worship_feature_link', $av_id ); ?>
				<div class="highlighted-worship-item wow fadeInUp">
					<div class="highlighted-worship-image">
						<figure>
							<a href="<?php echo esc_url( avenix_url( $link ) ); ?>" class="image-anime" data-cursor-text="View"><?php avenix_img( get_field( 'worship_feature_image', $av_id ) ); ?></a>
						</figure>
					</div>
					<div class="highlighted-worship-body">
						<div class="highlighted-worship-content">
							<h3><?php avenix_text( get_field( 'worship_feature_title', $av_id ) ); ?></h3>
							<p><?php avenix_text( get_field( 'worship_feature_text', $av_id ) ); ?></p>
						</div>
						<div class="highlighted-worship-btn">
							<a href="<?php echo esc_url( avenix_url( $link ) ); ?>" class="readmore-btn"><img src="<?php echo esc_url( $uri . 'arrow-white.svg' ); ?>" alt=""></a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="worship-box">
					<?php $i = 1; while ( have_rows( 'worship_items', $av_id ) ) : the_row(); $link = get_sub_field( 'link' ); ?>
						<div class="worship-item wow fadeInUp"<?php avenix_delay( $i++ ); ?>>
							<div class="worship-image">
								<figure>
									<a href="<?php echo esc_url( avenix_url( $link ) ); ?>" class="image-anime" data-cursor-text="View"><?php avenix_img( get_sub_field( 'image' ) ); ?></a>
								</figure>
							</div>
							<div class="worship-body">
								<div class="worship-content">
									<h3><?php avenix_text( get_sub_field( 'title' ) ); ?></h3>
									<p><?php avenix_text( get_sub_field( 'text' ) ); ?></p>
								</div>
								<div class="worship-btn">
									<a href="<?php echo esc_url( avenix_url( $link ) ); ?>" class="readmore-btn"><img src="<?php echo esc_url( $uri . 'arrow-white.svg' ); ?>" alt=""></a>
								</div>
							</div>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Counters -->
<?php avenix_part( 'section-counters' ); ?>

<!-- Mission -->
<div class="our-mission">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-6">
				<div class="mission-content">
					<div class="section-title">
						<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'mission_subtitle', $av_id ) ); ?></h3>
						<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'mission_title', $av_id ) ); ?></h2>
					</div>
					<div class="mission-content-body">
						<h3 class="wow fadeInUp" data-wow-delay="0.25s"><?php avenix_text( get_field( 'mission_lead', $av_id ) ); ?></h3>
						<p class="wow fadeInUp" data-wow-delay="0.5s"><?php avenix_text( get_field( 'mission_text', $av_id ) ); ?></p>
					</div>
					<div class="mission-content-footer wow fadeInUp" data-wow-delay="0.75s">
						<?php avenix_button( get_field( 'mission_button', $av_id ), 'btn-default' ); ?>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="mission-image">
					<div class="mission-img">
						<figure class="image-anime reveal"><?php avenix_img( get_field( 'mission_image', $av_id ) ); ?></figure>
					</div>
					<div class="mission-life-circle"><?php avenix_img( get_field( 'mission_circle', $av_id ) ); ?></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Services -->
<div class="our-services">
	<div class="container">
		<div class="row section-row">
			<div class="section-title">
				<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'services_subtitle', $av_id ) ); ?></h3>
				<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'services_title', $av_id ) ); ?></h2>
			</div>
		</div>
		<div class="row">
			<?php foreach ( avenix_ids( get_field( 'home_services', $av_id ) ) as $i => $item ) : ?>
				<div class="col-lg-3 col-md-6"><?php avenix_part( 'card-service', array( 'id' => $item, 'index' => $i ) ); ?></div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<!-- Second ticker -->
<div class="service-ticker">
	<div class="scrolling-ticker">
		<?php avenix_part( 'ticker', array( 'field' => 'ticker2_items' ) ); ?>
	</div>
</div>

<!-- Ministries -->
<div class="our-ministries">
	<div class="container">
		<div class="row section-row">
			<div class="section-title">
				<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'ministries_subtitle', $av_id ) ); ?></h3>
				<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'ministries_title', $av_id ) ); ?></h2>
			</div>
		</div>
		<div class="row">
			<?php foreach ( avenix_ids( get_field( 'home_ministries', $av_id ) ) as $i => $item ) : ?>
				<div class="col-md-4"><?php avenix_part( 'card-ministry', array( 'id' => $item, 'index' => $i ) ); ?></div>
			<?php endforeach; ?>
			<div class="col-lg-12">
				<div class="our-ministries-footer wow fadeInUp" data-wow-delay="0.75s">
					<p><?php avenix_text( get_field( 'ministries_footer_text', $av_id ) ); ?> <?php avenix_button( get_field( 'ministries_footer_link', $av_id ) ); ?></p>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Sermons -->
<div class="our-sermons">
	<div class="container">
		<div class="row section-row">
			<div class="section-title">
				<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'sermons_subtitle', $av_id ) ); ?></h3>
				<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'sermons_title', $av_id ) ); ?></h2>
			</div>
		</div>
		<div class="row">
			<?php foreach ( avenix_ids( get_field( 'home_sermons', $av_id ) ) as $i => $item ) : ?>
				<div class="col-lg-4 col-md-6"><?php avenix_part( 'card-sermon', array( 'id' => $item, 'index' => $i ) ); ?></div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<!-- Verse -->
<div class="verse-church"<?php avenix_bg( get_field( 'verse_bg', $av_id ) ); ?>>
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="verse-church-content">
					<div class="section-title">
						<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'verse_subtitle', $av_id ) ); ?></h3>
						<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'verse_title', $av_id ) ); ?></h2>
						<p class="wow fadeInUp" data-wow-delay="0.25s"><?php avenix_text( get_field( 'verse_text', $av_id ) ); ?></p>
					</div>
					<div class="verse-church-btn wow fadeInUp" data-wow-delay="0.5s">
						<?php avenix_button( get_field( 'verse_button', $av_id ), 'btn-default' ); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Call to action -->
<div class="cta-box">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-md-9">
				<div class="cta-box-content">
					<div class="section-title">
						<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'cta_title', $av_id ) ); ?></h2>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="cta-box-btn wow fadeInUp">
					<?php avenix_button( get_field( 'cta_button', $av_id ), 'btn-default btn-highlighted' ); ?>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Event -->
<div class="our-event">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-6">
				<div class="event-image">
					<figure class="image-anime reveal"><?php avenix_img( get_field( 'event_image', $av_id ) ); ?></figure>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="event-content">
					<div class="section-title">
						<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'event_subtitle', $av_id ) ); ?></h3>
						<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'event_title', $av_id ) ); ?></h2>
					</div>
					<div class="event-body">
						<?php $i = 0; while ( have_rows( 'event_details', $av_id ) ) : the_row(); ?>
							<div class="event-item wow fadeInUp"<?php avenix_delay( $i++ ); ?>>
								<div class="icon-box"><i class="<?php echo esc_attr( avenix_str( get_sub_field( 'icon' ) ) ); ?>"></i></div>
								<div class="event-item-content">
									<p><?php avenix_text( get_sub_field( 'text' ) ); ?></p>
								</div>
							</div>
						<?php endwhile; ?>
					</div>
					<div class="event-footer">
						<p class="wow fadeInUp" data-wow-delay="0.5s"><?php avenix_text( get_field( 'event_text', $av_id ) ); ?></p>
					</div>
					<div class="event-btn wow fadeInUp" data-wow-delay="0.75s">
						<?php avenix_button( get_field( 'event_button', $av_id ), 'btn-default' ); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Donate -->
<div class="donate-now parallaxie"<?php avenix_bg( get_field( 'donate_bg', $av_id ) ); ?>>
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-6 col-md-4">
				<?php $video = avenix_str( get_field( 'donate_video', $av_id ) ); if ( $video ) : ?>
					<div class="intro-video-box">
						<div class="video-play-button">
							<a href="<?php echo esc_url( $video ); ?>" class="popup-video" data-cursor-text="Play"><i class="fa-solid fa-play"></i></a>
						</div>
					</div>
				<?php endif; ?>
			</div>
			<div class="col-lg-6 col-md-8">
				<div class="donate-box">
					<div class="section-title">
						<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'donate_subtitle', $av_id ) ); ?></h3>
						<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'donate_title', $av_id ) ); ?></h2>
						<p class="wow fadeInUp" data-wow-delay="0.25s"><?php avenix_text( get_field( 'donate_text', $av_id ) ); ?></p>
					</div>
					<div class="donate-form wow fadeInUp" data-wow-delay="0.5s">
						<?php avenix_shortcode( get_field( 'donate_form', $av_id ) ); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Blog -->
<div class="our-blog">
	<div class="container">
		<div class="row section-row">
			<div class="col-lg-12">
				<div class="section-title">
					<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'blog_subtitle', $av_id ) ); ?></h3>
					<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'blog_title', $av_id ) ); ?></h2>
				</div>
			</div>
		</div>
		<div class="row">
			<?php foreach ( avenix_ids( get_field( 'home_posts', $av_id ) ) as $i => $item ) : ?>
				<div class="col-lg-4 col-md-6"><?php avenix_part( 'card-post', array( 'id' => $item, 'index' => $i ) ); ?></div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<!-- Newsletter -->
<div class="subscribe-newsletter parallaxie"<?php avenix_bg( get_field( 'newsletter_bg', $av_id ) ); ?>>
	<div class="container">
		<div class="row section-row">
			<div class="col-lg-12">
				<div class="section-title">
					<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'newsletter_subtitle', $av_id ) ); ?></h3>
					<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'newsletter_title', $av_id ) ); ?></h2>
					<p class="wow fadeInUp" data-wow-delay="0.25s"><?php avenix_text( get_field( 'newsletter_text', $av_id ) ); ?></p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">
				<div class="subscribe-newsletter-form wow fadeInUp" data-wow-delay="0.5s">
					<?php avenix_shortcode( get_field( 'newsletter_form', $av_id ) ); ?>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();

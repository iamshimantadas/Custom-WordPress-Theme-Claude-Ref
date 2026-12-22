<?php
/* Template Name: About */
defined( 'ABSPATH' ) || exit;
get_header();
$av_id = get_queried_object_id();
avenix_part( 'page-header' );
?>

<!-- About -->
<?php avenix_part( 'section-about', array( 'class' => 'page-about-us' ) ); ?>

<!-- Vision & Mission -->
<div class="vision-mission">
	<div class="container">
		<div class="row section-row">
			<div class="col-lg-12">
				<div class="section-title">
					<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'vm_subtitle', $av_id ) ); ?></h3>
					<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'vm_title', $av_id ) ); ?></h2>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12">
				<div class="vision-mission-nav wow fadeInUp" data-wow-delay="0.25s">
					<ul class="nav nav-tabs" id="myTab" role="tablist">
						<?php $i = 0; while ( have_rows( 'vm_tabs', $av_id ) ) : the_row(); ?>
							<li class="nav-item" role="presentation">
								<button class="nav-link<?php echo $i ? '' : ' active'; ?>" id="vm-nav-<?php echo (int) $i; ?>" data-bs-toggle="tab" data-bs-target="#vm-<?php echo (int) $i; ?>" type="button" role="tab" aria-selected="<?php echo $i ? 'false' : 'true'; ?>"><?php avenix_text( get_sub_field( 'tab_label' ) ); ?></button>
							</li>
							<?php $i++; ?>
						<?php endwhile; ?>
					</ul>
				</div>
				<div class="vision-mission-box tab-content" id="myTabContent">
					<?php $i = 0; while ( have_rows( 'vm_tabs', $av_id ) ) : the_row(); ?>
						<div class="<?php echo 2 === $i ? 'our-mission-item' : 'our-vision-item'; ?> tab-pane fade<?php echo $i ? '' : ' show active'; ?>" id="vm-<?php echo (int) $i; ?>" role="tabpanel">
							<div class="row align-items-center">
								<div class="col-lg-6">
									<div class="vision-mission-content">
										<div class="section-title">
											<h3<?php echo $i ? '' : ' class="wow fadeInUp"'; ?>><?php avenix_text( get_sub_field( 'subtitle' ) ); ?></h3>
											<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_sub_field( 'title' ) ); ?></h2>
										</div>
										<div class="vision-mission-body">
											<h3<?php echo $i ? '' : ' class="wow fadeInUp" data-wow-delay="0.25s"'; ?>><?php avenix_text( get_sub_field( 'lead' ) ); ?></h3>
											<p<?php echo $i ? '' : ' class="wow fadeInUp" data-wow-delay="0.5s"'; ?>><?php avenix_text( get_sub_field( 'text' ) ); ?></p>
										</div>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="vision-mission-image">
										<figure class="image-anime reveal"><?php avenix_img( get_sub_field( 'image' ) ); ?></figure>
									</div>
								</div>
							</div>
						</div>
						<?php $i++; ?>
					<?php endwhile; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Counters -->
<?php avenix_part( 'section-counters' ); ?>

<!-- What we do -->
<div class="what-we-do">
	<div class="container">
		<div class="row section-row">
			<div class="col-lg-12">
				<div class="section-title">
					<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'wwd_subtitle', $av_id ) ); ?></h3>
					<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'wwd_title', $av_id ) ); ?></h2>
				</div>
			</div>
		</div>
		<div class="row">
			<?php $i = 0; while ( have_rows( 'wwd_items', $av_id ) ) : the_row(); ?>
				<div class="col-lg-4 col-md-6">
					<div class="what-we-item wow fadeInUp"<?php avenix_delay( $i++ ); ?>>
						<div class="icon-box"><?php avenix_img( get_sub_field( 'icon' ) ); ?></div>
						<div class="what-we-content">
							<h3><?php avenix_text( get_sub_field( 'title' ) ); ?></h3>
							<p><?php avenix_text( get_sub_field( 'text' ) ); ?></p>
						</div>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>

<!-- Team -->
<div class="our-team">
	<div class="container">
		<div class="row align-items-center section-row">
			<div class="col-lg-12">
				<div class="section-title">
					<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'team_subtitle', $av_id ) ); ?></h3>
					<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'team_title', $av_id ) ); ?></h2>
				</div>
			</div>
		</div>
		<div class="row">
			<?php foreach ( avenix_ids( get_field( 'team_members', $av_id ) ) as $i => $item ) : ?>
				<div class="col-lg-3 col-md-6"><?php avenix_part( 'card-team', array( 'id' => $item, 'index' => $i ) ); ?></div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<!-- Pastor's message -->
<div class="pastors-message">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-6">
				<div class="pastors-image">
					<figure class="image-anime reveal"><?php avenix_img( get_field( 'pm_image', $av_id ) ); ?></figure>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="pastors-content">
					<div class="section-title">
						<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'pm_subtitle', $av_id ) ); ?></h3>
						<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'pm_title', $av_id ) ); ?></h2>
					</div>
					<div class="pastors-content-body">
						<h3 class="wow fadeInUp" data-wow-delay="0.25s"><?php avenix_text( get_field( 'pm_lead', $av_id ) ); ?></h3>
						<p class="wow fadeInUp" data-wow-delay="0.5s"><?php avenix_text( get_field( 'pm_text', $av_id ) ); ?></p>
					</div>
					<div class="pastors-signature">
						<div class="pastors-signature-img"><?php avenix_img( get_field( 'pm_signature', $av_id ) ); ?></div>
						<div class="pastors-signature-content">
							<p><?php avenix_text( get_field( 'pm_role', $av_id ) ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Core values -->
<?php
avenix_part( 'section-core-values' );
get_footer();

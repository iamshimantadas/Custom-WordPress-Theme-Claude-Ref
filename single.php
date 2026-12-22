<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="page-header parallaxie">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="page-header-box">
						<h1 class="text-anime-style-2" data-cursor="-opaque"><?php echo esc_html( get_the_title() ); ?></h1>
						<div class="post-single-meta wow fadeInUp">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><i class="fa-regular fa-user"></i> <?php echo esc_html( get_the_author() ); ?></li>
								<li class="breadcrumb-item"><i class="fa-regular fa-clock"></i> <?php echo esc_html( get_the_date( 'j F Y' ) ); ?></li>
							</ol>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="page-single-post">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="post-image">
							<figure class="image-anime reveal"><?php avenix_img( get_post_thumbnail_id(), get_the_title() ); ?></figure>
						</div>
					<?php endif; ?>
					<div class="post-content">
						<div class="post-entry"><?php the_content(); ?></div>
						<div class="post-tag-links">
							<div class="row align-items-center">
								<div class="col-lg-8">
									<div class="post-tags wow fadeInUp" data-wow-delay="0.5s">
										<?php the_tags( '<span class="tag-links">Tags: ', ' ', '</span>' ); ?>
									</div>
								</div>
								<div class="col-lg-4">
									<div class="post-social-sharing wow fadeInUp" data-wow-delay="0.5s">
										<?php avenix_part( 'social-links' ); ?>
									</div>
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

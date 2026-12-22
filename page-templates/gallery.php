<?php
/* Template Name: Gallery */
defined( 'ABSPATH' ) || exit;
get_header();
avenix_part( 'page-header' );
?>

<!-- Gallery -->
<div class="page-gallery">
	<div class="container">
		<div class="row gallery-items page-gallery-box">
			<?php foreach ( array_values( array_filter( (array) get_field( 'gallery', get_queried_object_id() ) ) ) as $i => $image ) : ?>
				<div class="col-lg-4 col-6">
					<div class="photo-gallery wow fadeInUp"<?php avenix_delay( $i, 0.2 ); ?> data-cursor-text="View">
						<a href="<?php echo esc_url( avenix_img_url( $image ) ); ?>">
							<figure class="image-anime"><?php avenix_img( $image ); ?></figure>
						</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<?php
get_footer();

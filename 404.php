<?php
defined( 'ABSPATH' ) || exit;
get_header();
$title = avenix_str( get_field( 'error_header_title', 'option' ) ) ?: 'Page Not Found';
avenix_part( 'page-header', array( 'title' => $title, 'crumb' => avenix_str( get_field( 'error_crumb', 'option' ) ) ?: '404 error' ) );
?>
<div class="error-page">
	<div class="container">
		<div class="row">
			<div class="error-page-image wow fadeInUp" data-wow-delay="0.25s">
				<?php avenix_img( get_field( 'error_image', 'option' ) ); ?>
			</div>
			<div class="error-page-content">
				<div class="error-page-content-heading">
					<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'error_title', 'option' ) ); ?></h2>
				</div>
				<div class="error-page-content-body">
					<p class="wow fadeInUp" data-wow-delay="0.25s"><?php avenix_text( get_field( 'error_text', 'option' ) ); ?></p>
					<?php avenix_button( get_field( 'error_button', 'option' ), 'btn-default wow fadeInUp' ); ?>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
get_footer();

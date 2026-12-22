<?php
/* Template Name: Campaigns */
defined( 'ABSPATH' ) || exit;
get_header();
avenix_part( 'page-header' );
?>

<!-- Campaigns -->
<div class="page-campaign">
	<div class="container">
		<div class="row">
			<?php avenix_listing( 'campaign', (int) get_field( 'campaigns_per_page', get_queried_object_id() ), 'card-campaign', 'col-lg-4 col-md-6' ); ?>
		</div>
	</div>
</div>

<?php
get_footer();

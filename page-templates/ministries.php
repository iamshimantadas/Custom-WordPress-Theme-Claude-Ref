<?php
/* Template Name: Ministries */
defined( 'ABSPATH' ) || exit;
get_header();
avenix_part( 'page-header' );
?>

<!-- Ministries -->
<div class="page-ministries">
	<div class="container">
		<div class="row">
			<?php avenix_listing( 'ministry', (int) get_field( 'ministries_per_page', get_queried_object_id() ), 'card-ministry', 'col-md-4' ); ?>
		</div>
	</div>
</div>

<?php
get_footer();

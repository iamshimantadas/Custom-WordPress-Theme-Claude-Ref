<?php
/* Template Name: Sermons */
defined( 'ABSPATH' ) || exit;
get_header();
avenix_part( 'page-header' );
?>

<!-- Sermons -->
<div class="page-sermons">
	<div class="container">
		<div class="row">
			<?php avenix_listing( 'sermon', (int) get_field( 'sermons_per_page', get_queried_object_id() ), 'card-sermon', 'col-lg-4 col-md-6' ); ?>
		</div>
	</div>
</div>

<?php
get_footer();

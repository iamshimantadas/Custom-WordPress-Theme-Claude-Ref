<?php
/* Template Name: Services */
defined( 'ABSPATH' ) || exit;
get_header();
avenix_part( 'page-header' );
?>

<!-- Services -->
<div class="page-services">
	<div class="container">
		<div class="row">
			<?php foreach ( avenix_selected_or_all( get_field( 'services_list', get_queried_object_id() ), 'service' ) as $i => $item ) : ?>
				<div class="col-lg-3 col-md-6"><?php avenix_part( 'card-service', array( 'id' => $item, 'index' => $i, 'step' => 0.2 ) ); ?></div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<!-- Core values -->
<?php
avenix_part( 'section-core-values' );
get_footer();

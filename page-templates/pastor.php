<?php
/* Template Name: Pastor */
defined( 'ABSPATH' ) || exit;
get_header();
avenix_part( 'page-header' );
?>

<!-- Team -->
<div class="page-team">
	<div class="container">
		<div class="row">
			<?php foreach ( avenix_selected_or_all( get_field( 'pastor_list', get_queried_object_id() ), 'team_member' ) as $i => $item ) : ?>
				<div class="col-lg-3 col-md-6"><?php avenix_part( 'card-team', array( 'id' => $item, 'index' => $i, 'step' => 0.2 ) ); ?></div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<?php
get_footer();

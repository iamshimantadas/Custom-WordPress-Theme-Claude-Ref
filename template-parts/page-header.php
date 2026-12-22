<?php
/**
 * Page banner and breadcrumbs.
 * Args: title, parent (page ID), crumb, class.
 */
defined( 'ABSPATH' ) || exit;

$page_id = (int) get_queried_object_id();
$title   = isset( $args['title'] ) ? $args['title'] : ( avenix_str( get_field( 'header_title', $page_id ) ) ?: get_the_title( $page_id ) );
$crumb   = isset( $args['crumb'] ) ? $args['crumb'] : get_the_title( $page_id );
$parent  = isset( $args['parent'] ) ? avenix_ids( $args['parent'] ) : array();
?>
<div class="page-header">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-12">
				<div class="page-header-box">
					<h1 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( $title ); ?></h1>
					<nav class="wow fadeInUp">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php avenix_text( get_field( 'breadcrumb_home_label', 'option' ) ?: 'home' ); ?></a></li>
							<?php if ( $parent ) : ?>
								<li class="breadcrumb-item"><a href="<?php echo esc_url( get_permalink( $parent[0] ) ); ?>"><?php echo esc_html( get_the_title( $parent[0] ) ); ?></a></li>
							<?php endif; ?>
							<li class="breadcrumb-item active" aria-current="page"><?php echo esc_html( wp_strip_all_tags( $crumb ) ); ?></li>
						</ol>
					</nav>
				</div>
			</div>
		</div>
	</div>
</div>

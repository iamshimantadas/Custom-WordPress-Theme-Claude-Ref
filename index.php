<?php
/** Blog, archive and search listing. */
defined( 'ABSPATH' ) || exit;
get_header();

if ( is_home() ) {
	$posts_page = (int) get_option( 'page_for_posts' );
	avenix_part( 'page-header', $posts_page ? array() : array( 'title' => 'Blog', 'crumb' => 'Blog' ) );
} else {
	$heading = is_search() ? 'Search: ' . get_search_query() : wp_strip_all_tags( get_the_archive_title() );
	avenix_part( 'page-header', array( 'title' => esc_html( $heading ), 'crumb' => $heading ) );
}
?>
<div class="page-blog">
	<div class="container">
		<div class="row">
			<?php $i = 0; while ( have_posts() ) : the_post(); ?>
				<div class="col-lg-4 col-md-6">
					<?php avenix_part( 'card-post', array( 'id' => get_the_ID(), 'index' => $i++ ) ); ?>
				</div>
			<?php endwhile; ?>
			<?php if ( ! $i ) : ?>
				<div class="col-lg-12"><p>Nothing found.</p></div>
			<?php endif; ?>
			<?php avenix_pagination( (int) $GLOBALS['wp_query']->max_num_pages, max( 1, (int) get_query_var( 'paged' ) ) ); ?>
		</div>
	</div>
</div>
<?php
get_footer();

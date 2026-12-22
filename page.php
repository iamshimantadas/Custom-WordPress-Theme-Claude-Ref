<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	avenix_part( 'page-header' );
	?>
	<div class="page-single-post">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="post-content">
						<div class="post-entry"><?php the_content(); ?></div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
endwhile;
get_footer();

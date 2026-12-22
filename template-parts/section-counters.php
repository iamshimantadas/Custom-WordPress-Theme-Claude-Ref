<?php defined( 'ABSPATH' ) || exit; ?>
<div class="our-counter">
	<div class="container">
		<div class="row counter-box">
			<?php while ( have_rows( 'counters', 'option' ) ) : the_row(); ?>
				<div class="col-lg-3 col-md-6">
					<div class="counter-item">
						<div class="counter-title">
							<h2><span class="counter"><?php avenix_text( get_sub_field( 'number' ) ); ?></span><?php avenix_text( get_sub_field( 'suffix' ) ); ?></h2>
						</div>
						<div class="counter-content">
							<h3><?php avenix_text( get_sub_field( 'title' ) ); ?></h3>
							<p><?php avenix_text( get_sub_field( 'text' ) ); ?></p>
						</div>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>

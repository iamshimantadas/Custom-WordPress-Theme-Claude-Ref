<?php defined( 'ABSPATH' ) || exit; ?>
<div class="sermons-social-sharing wow fadeInUp" data-wow-delay="0.5s">
	<div class="sermons-social-sharing-title">
		<h3><?php avenix_text( get_field( 'share_title', 'option' ) ); ?></h3>
	</div>
	<div class="sermons-social-sharing-list">
		<?php avenix_part( 'social-links' ); ?>
	</div>
</div>

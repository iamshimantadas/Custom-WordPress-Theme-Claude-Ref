<?php
defined( 'ABSPATH' ) || exit;
$av_id  = (int) $args['id'];
$url = get_permalink( $av_id );
?>
<div class="blog-item wow fadeInUp"<?php avenix_delay( (int) $args['index'] ); ?>>
	<div class="post-featured-image" data-cursor-text="View">
		<figure>
			<a href="<?php echo esc_url( $url ); ?>" class="image-anime"><?php avenix_img( get_post_thumbnail_id( $av_id ), get_the_title( $av_id ) ); ?></a>
		</figure>
	</div>
	<div class="post-item-body">
		<h2><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( get_the_title( $av_id ) ); ?></a></h2>
	</div>
	<div class="post-item-footer">
		<a href="<?php echo esc_url( $url ); ?>" class="read-more-btn">read more</a>
	</div>
</div>

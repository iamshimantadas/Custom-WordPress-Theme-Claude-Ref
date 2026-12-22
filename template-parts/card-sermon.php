<?php
defined( 'ABSPATH' ) || exit;
$av_id    = (int) $args['id'];
$url   = get_permalink( $av_id );
$stamp = strtotime( avenix_str( get_field( 'sermon_date', $av_id, false ) ) );
?>
<div class="sermons-item wow fadeInUp"<?php avenix_delay( (int) $args['index'] ); ?>>
	<div class="sermons-image">
		<figure>
			<a href="<?php echo esc_url( $url ); ?>" class="image-anime" data-cursor-text="View"><?php avenix_img( get_field( 'card_image', $av_id ) ); ?></a>
		</figure>
		<?php if ( $stamp ) : ?>
			<div class="sermons-meta">
				<h3><?php echo esc_html( gmdate( 'd', $stamp ) ); ?></h3>
				<p><?php echo esc_html( strtolower( gmdate( 'M', $stamp ) ) ); ?></p>
			</div>
		<?php endif; ?>
		<div class="sermons-audio-icon">
			<a href="<?php echo esc_url( $url ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/audio-play-icon.svg" alt="Play"></a>
		</div>
	</div>
	<div class="sermons-body">
		<div class="sermons-title">
			<h2><?php echo esc_html( get_the_title( $av_id ) ); ?></h2>
		</div>
		<div class="sermons-list">
			<ul>
				<li><i class="fa-solid fa-user"></i><?php avenix_text( get_field( 'sermon_from_label', 'option' ) ); ?> : <span><?php avenix_text( get_field( 'speaker', $av_id ) ); ?></span></li>
				<li><i class="fa-solid fa-tag"></i><?php avenix_text( get_field( 'sermon_category_label', 'option' ) ); ?> : <span><?php avenix_part( 'sermon-categories', array( 'id' => $av_id ) ); ?></span></li>
				<li><i class="fa-regular fa-calendar-days"></i><?php avenix_text( get_field( 'sermon_date_label', 'option' ) ); ?> : <span><?php avenix_part( 'sermon-meta', array( 'id' => $av_id ) ); ?></span></li>
			</ul>
		</div>
	</div>
</div>

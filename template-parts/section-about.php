<?php
/** Common About block. Args: class, id, button. */
defined( 'ABSPATH' ) || exit;
$class  = isset( $args['class'] ) ? $args['class'] : '';
$av_id     = isset( $args['id'] ) ? $args['id'] : '';
$button = isset( $args['button'] ) ? $args['button'] : null;
?>
<div class="about-us <?php echo esc_attr( $class ); ?>"<?php echo $av_id ? ' id="' . esc_attr( $av_id ) . '"' : ''; ?>>
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-6">
				<div class="about-image">
					<div class="about-img-1">
						<figure class="image-anime reveal"><?php avenix_img( get_field( 'about_image_1', 'option' ) ); ?></figure>
					</div>
					<div class="about-img-2">
						<figure class="image-anime reveal"><?php avenix_img( get_field( 'about_image_2', 'option' ) ); ?></figure>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="about-content">
					<div class="section-title">
						<h3 class="wow fadeInUp"><?php avenix_text( get_field( 'about_subtitle', 'option' ) ); ?></h3>
						<h2 class="text-anime-style-2" data-cursor="-opaque"><?php avenix_html( get_field( 'about_title', 'option' ) ); ?></h2>
						<?php $i = 1; while ( have_rows( 'about_paragraphs', 'option' ) ) : the_row(); ?>
							<p class="wow fadeInUp"<?php avenix_delay( $i++ ); ?>><?php avenix_html( get_sub_field( 'text' ) ); ?></p>
						<?php endwhile; ?>
					</div>
					<div class="about-content-body">
						<?php $i = 0; while ( have_rows( 'about_items', 'option' ) ) : the_row(); ?>
							<div class="about-list-item wow fadeInUp"<?php avenix_delay( $i++ ); ?>>
								<div class="icon-box"><?php avenix_img( get_sub_field( 'icon' ) ); ?></div>
								<div class="about-list-item-content">
									<h3><?php avenix_text( get_sub_field( 'title' ) ); ?></h3>
								</div>
							</div>
						<?php endwhile; ?>
					</div>
					<?php if ( is_array( $button ) && ! empty( $button['url'] ) ) : ?>
						<div class="about-us-footer wow fadeInUp" data-wow-delay="1s"><?php avenix_button( $button, 'btn-default' ); ?></div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

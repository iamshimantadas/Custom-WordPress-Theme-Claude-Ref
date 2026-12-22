<?php
/** FAQ accordion: the entry's own FAQs, otherwise the common ones. Args: id. */
defined( 'ABSPATH' ) || exit;

$field  = 'faqs';
$source = isset( $args['id'] ) ? (int) $args['id'] : 0;
if ( ! $source || ! have_rows( $field, $source ) ) {
	$field  = 'core_faqs';
	$source = 'option';
}
?>
<div class="core-value-faqs-accordion" id="accordion">
	<?php $i = 0; while ( have_rows( $field, $source ) ) : the_row(); ?>
		<div class="accordion-item wow fadeInUp"<?php avenix_delay( $i ); ?>>
			<h2 class="accordion-header" id="heading<?php echo (int) $i; ?>">
				<button class="accordion-button<?php echo $i ? ' collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo (int) $i; ?>" aria-expanded="<?php echo $i ? 'false' : 'true'; ?>" aria-controls="collapse<?php echo (int) $i; ?>">
					<?php avenix_text( get_sub_field( 'question' ) ); ?>
				</button>
			</h2>
			<div id="collapse<?php echo (int) $i; ?>" class="accordion-collapse collapse<?php echo $i ? '' : ' show'; ?>" aria-labelledby="heading<?php echo (int) $i; ?>" data-bs-parent="#accordion">
				<div class="accordion-body">
					<p><?php avenix_html( get_sub_field( 'answer' ) ); ?></p>
				</div>
			</div>
		</div>
		<?php $i++; ?>
	<?php endwhile; ?>
</div>

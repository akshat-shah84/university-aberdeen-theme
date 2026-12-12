<?php
/**
 * Reusable overlapping CTA banner component ("Ready to Move Forward?" / "Feeling Inspired?").
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section_id = isset( $args['section_id'] ) ? $args['section_id'] : 'cta-banner';
$heading    = isset( $args['heading'] ) ? $args['heading'] : '';
$text       = isset( $args['text'] ) ? $args['text'] : '';
$image_id   = isset( $args['image_id'] ) ? (int) $args['image_id'] : 0;
$btn_label  = isset( $args['btn_label'] ) ? $args['btn_label'] : __( 'Enquire Now', 'aberdeen' );

if ( ! $heading && ! $text ) {
	return;
}
?>
<section class="section section--white cta-section" id="<?php echo esc_attr( $section_id ); ?>" aria-labelledby="<?php echo esc_attr( $section_id ); ?>-heading">
	<div class="container">
		<div class="cta-panel">
			<?php if ( $image_id ) : ?>
				<div class="cta-panel__media">
					<?php
					echo aberdeen_get_attachment_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						$image_id,
						'aberdeen-card',
						array(
							'class'   => 'cta-panel__img',
							'loading' => 'lazy',
							'sizes'   => '(max-width: 767px) 100vw, 320px',
						)
					);
					?>
				</div>
			<?php endif; ?>

			<div class="cta-panel__content">
				<?php if ( $heading ) : ?>
					<h2 id="<?php echo esc_attr( $section_id ); ?>-heading" class="cta-panel__title"><?php echo esc_html( $heading ); ?></h2>
					<div class="rule rule--muted"></div>
				<?php endif; ?>

				<?php if ( $text ) : ?>
					<p class="cta-panel__text"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>

				<?php if ( $btn_label ) : ?>
					<button type="button" class="btn btn--yellow js-open-enquiry">
						<?php echo esc_html( $btn_label ); ?>
					</button>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

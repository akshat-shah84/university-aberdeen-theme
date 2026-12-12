<?php
/**
 * Careers and Employability split section on pale blue-grey background.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id    = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_queried_object_id();
$heading    = aberdeen_get_field( 'careers_heading', $post_id, __( 'Careers and Employability', 'aberdeen' ) );
$image_id   = (int) aberdeen_get_field( 'careers_image', $post_id, 0 );
$text_1     = aberdeen_get_field( 'careers_text_1', $post_id, '' );
$text_2     = aberdeen_get_field( 'careers_text_2', $post_id, '' );
$link_label = aberdeen_get_field( 'careers_link_label', $post_id, __( 'See More', 'aberdeen' ) );
$link_url   = aberdeen_get_field( 'careers_link_url', $post_id, home_url( '/study/' ) );

if ( ! $heading && ! $image_id && ! $text_1 ) {
	return;
}
?>
<section class="section section--pale careers" id="careers" aria-labelledby="careers-heading">
	<div class="container">
		<?php if ( $heading ) : ?>
			<header class="section__header">
				<h2 id="careers-heading" class="section__title"><?php echo esc_html( $heading ); ?></h2>
				<div class="rule rule--olive"></div>
			</header>
		<?php endif; ?>

		<div class="split-layout">
			<?php if ( $image_id ) : ?>
				<div class="split-layout__media">
					<?php
					echo aberdeen_get_attachment_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						$image_id,
						'aberdeen-split',
						array(
							'class'   => 'split-layout__img',
							'loading' => 'lazy',
							'sizes'   => '(max-width: 767px) 100vw, 585px',
						)
					);
					?>
				</div>
			<?php endif; ?>

			<div class="split-layout__content">
				<?php if ( $text_1 ) : ?>
					<p><?php echo esc_html( $text_1 ); ?></p>
				<?php endif; ?>
				<?php if ( $text_2 ) : ?>
					<p><?php echo esc_html( $text_2 ); ?></p>
				<?php endif; ?>
				<?php if ( $link_url && $link_label ) : ?>
					<a class="btn btn--yellow" href="<?php echo esc_url( $link_url ); ?>">
						<?php echo esc_html( $link_label ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

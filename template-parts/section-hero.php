<?php
/**
 * Hero slider section template.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slides = get_posts(
	array(
		'post_type'      => 'aberdeen_slide',
		'posts_per_page' => 5,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

if ( empty( $slides ) ) {
	return;
}

$slide_count = count( $slides );
?>
<section
	class="hero"
	aria-roledescription="carousel"
	aria-label="<?php esc_attr_e( 'University of Aberdeen Highlights', 'aberdeen' ); ?>"
>
	<div class="hero__viewport">
		<div class="hero__slides" data-hero-slides>
			<?php
			foreach ( $slides as $index => $slide ) :
				$is_first  = ( 0 === $index );
				$thumb_id  = get_post_thumbnail_id( $slide->ID );
				$link_url  = aberdeen_get_field( 'card_link_url', $slide->ID, '#programmes' );
				$title     = get_the_title( $slide );
				$excerpt   = has_excerpt( $slide ) ? get_the_excerpt( $slide ) : '';
				$tag       = $is_first ? 'h1' : 'h2';
				$slide_cls = 'hero__slide' . ( $is_first ? ' is-active' : '' );
				?>
				<article
					class="<?php echo esc_attr( $slide_cls ); ?>"
					data-slide-index="<?php echo esc_attr( $index ); ?>"
					aria-hidden="<?php echo $is_first ? 'false' : 'true'; ?>"
				>
					<div class="hero__media">
						<?php
						if ( $thumb_id ) {
							echo aberdeen_get_attachment_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								$thumb_id,
								'aberdeen-hero',
								array(
									'class'         => 'hero__img',
									'loading'       => $is_first ? 'eager' : 'lazy',
									'fetchpriority' => $is_first ? 'high' : 'low',
									'sizes'         => '100vw',
								)
							);
						}
						?>
					</div>

					<div class="container hero__body">
						<a
							class="hero__link"
							href="<?php echo esc_url( $link_url ); ?>"
							<?php echo $is_first ? '' : 'tabindex="-1"'; ?>
						>
							<<?php echo esc_attr( $tag ); ?> class="hero__title">
								<?php echo esc_html( $title ); ?>
							</<?php echo esc_attr( $tag ); ?>>

							<?php if ( $excerpt ) : ?>
								<p class="hero__subtitle">
									<span><?php echo esc_html( $excerpt ); ?></span>
									<svg class="hero__arrow-inline" width="18" height="14" viewBox="0 0 18 14" fill="none" aria-hidden="true">
										<path d="M1 7H16.5M11 1.5L16.5 7L11 12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</p>
							<?php endif; ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<?php if ( $slide_count > 1 ) : ?>
			<button
				type="button"
				class="hero__nav hero__nav--prev"
				data-hero-prev
				aria-label="<?php esc_attr_e( 'Previous slide', 'aberdeen' ); ?>"
			>
				<svg width="14" height="24" viewBox="0 0 14 24" fill="none" aria-hidden="true">
					<path d="M12 2L2 12L12 22" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</button>

			<button
				type="button"
				class="hero__nav hero__nav--next"
				data-hero-next
				aria-label="<?php esc_attr_e( 'Next slide', 'aberdeen' ); ?>"
			>
				<svg width="14" height="24" viewBox="0 0 14 24" fill="none" aria-hidden="true">
					<path d="M2 2L12 12L2 22" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</button>
		<?php endif; ?>
	</div>

	<?php if ( $slide_count > 1 ) : ?>
		<div class="hero__dots" role="tablist" aria-label="<?php esc_attr_e( 'Slide pagination', 'aberdeen' ); ?>">
			<?php for ( $i = 0; $i < $slide_count; $i++ ) : ?>
				<button
					type="button"
					class="hero__dot<?php echo 0 === $i ? ' is-active' : ''; ?>"
					data-hero-dot="<?php echo esc_attr( $i ); ?>"
					aria-label="<?php echo esc_attr( sprintf( __( 'Go to slide %d', 'aberdeen' ), $i + 1 ) ); ?>"
					aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>"
				></button>
			<?php endfor; ?>
		</div>
	<?php endif; ?>
</section>

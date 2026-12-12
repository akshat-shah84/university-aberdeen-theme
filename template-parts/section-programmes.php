<?php
/**
 * Our Programmes section on navy background.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_queried_object_id();
$heading = aberdeen_get_field( 'programmes_heading', $post_id, __( 'Our Programmes', 'aberdeen' ) );

$programmes = get_posts(
	array(
		'post_type'      => 'aberdeen_programme',
		'posts_per_page' => 6,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

if ( empty( $programmes ) && ! $heading ) {
	return;
}
?>
<section class="section section--navy programmes" id="programmes" aria-labelledby="programmes-heading">
	<div class="container">
		<?php if ( $heading ) : ?>
			<header class="section__header section__header--center">
				<h2 id="programmes-heading" class="section__title section__title--yellow"><?php echo esc_html( $heading ); ?></h2>
				<div class="rule rule--muted rule--center"></div>
			</header>
		<?php endif; ?>

		<?php if ( ! empty( $programmes ) ) : ?>
			<div class="grid grid--2">
				<?php
				foreach ( $programmes as $programme ) :
					$thumb_id   = get_post_thumbnail_id( $programme->ID );
					$excerpt    = has_excerpt( $programme ) ? get_the_excerpt( $programme ) : '';
					$link_url   = aberdeen_get_field( 'card_link_url', $programme->ID, home_url( '/study/' ) );
					$link_label = aberdeen_get_field( 'card_link_label', $programme->ID, __( 'See More', 'aberdeen' ) );
					?>
					<article class="card card--navy programme-card">
						<?php if ( $thumb_id ) : ?>
							<div class="card__media">
								<?php
								echo aberdeen_get_attachment_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									$thumb_id,
									'aberdeen-card',
									array(
										'class'   => 'card__img',
										'loading' => 'lazy',
										'sizes'   => '(max-width: 767px) 100vw, 585px',
									)
								);
								?>
							</div>
						<?php endif; ?>

						<div class="card__body programme-card__body">
							<h3 class="programme-card__title"><?php echo esc_html( get_the_title( $programme ) ); ?></h3>
							<div class="rule rule--muted"></div>
							<?php if ( $excerpt ) : ?>
								<p class="programme-card__text"><?php echo esc_html( $excerpt ); ?></p>
							<?php endif; ?>

							<?php if ( $link_url ) : ?>
								<a class="programme-card__link" href="<?php echo esc_url( $link_url ); ?>">
									<span><?php echo esc_html( $link_label ); ?></span>
									<svg width="18" height="14" viewBox="0 0 18 14" fill="none" aria-hidden="true">
										<path d="M1 7H16.5M11 1.5L16.5 7L11 12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

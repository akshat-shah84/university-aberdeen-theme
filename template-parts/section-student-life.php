<?php
/**
 * Students Life at Aberdeen 2x2 section on white background.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id    = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_queried_object_id();
$heading    = aberdeen_get_field( 'life_heading', $post_id, __( 'Students Life at Aberdeen', 'aberdeen' ) );
$intro      = aberdeen_get_field( 'life_intro', $post_id, __( 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!', 'aberdeen' ) );
$more_label = aberdeen_get_field( 'life_more_label', $post_id, __( 'See More', 'aberdeen' ) );
$more_url   = aberdeen_get_field( 'life_more_url', $post_id, home_url( '/about-us/' ) );

$cards = get_posts(
	array(
		'post_type'      => 'aberdeen_life',
		'posts_per_page' => 6,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

if ( empty( $cards ) && ! $heading ) {
	return;
}
?>
<section class="section section--white student-life" id="student-life" aria-labelledby="student-life-heading">
	<div class="container">
		<?php if ( $heading ) : ?>
			<header class="section__header section__header--center">
				<h2 id="student-life-heading" class="section__title"><?php echo esc_html( $heading ); ?></h2>
				<div class="rule rule--yellow rule--center"></div>
				<?php if ( $intro ) : ?>
					<p class="section__intro"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</header>
		<?php endif; ?>

		<?php if ( ! empty( $cards ) ) : ?>
			<div class="grid grid--2">
				<?php
				foreach ( $cards as $card ) :
					$thumb_id = get_post_thumbnail_id( $card->ID );
					$excerpt  = has_excerpt( $card ) ? get_the_excerpt( $card ) : '';
					?>
					<article class="card card--navy life-card">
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

						<div class="card__body">
							<h3 class="life-card__title"><?php echo esc_html( get_the_title( $card ) ); ?></h3>
							<div class="rule rule--muted"></div>
							<?php if ( $excerpt ) : ?>
								<p class="life-card__text"><?php echo esc_html( $excerpt ); ?></p>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $more_label && $more_url ) : ?>
			<div class="student-life__more">
				<a class="btn btn--yellow" href="<?php echo esc_url( $more_url ); ?>">
					<?php echo esc_html( $more_label ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>

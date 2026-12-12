<?php
/**
 * Why Choose Aberdeen section on pale blue-grey background.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_queried_object_id();
$heading = aberdeen_get_field( 'why_heading', $post_id, __( 'Why Choose Aberdeen', 'aberdeen' ) );
$intro   = aberdeen_get_field( 'why_intro', $post_id, __( 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!', 'aberdeen' ) );

$cards = get_posts(
	array(
		'post_type'      => 'aberdeen_why',
		'posts_per_page' => 9,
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
<section class="section section--pale why-choose" id="why-choose" aria-labelledby="why-choose-heading">
	<div class="container">
		<?php if ( $heading ) : ?>
			<header class="section__header section__header--center">
				<h2 id="why-choose-heading" class="section__title"><?php echo esc_html( $heading ); ?></h2>
				<div class="rule rule--olive rule--center"></div>
				<?php if ( $intro ) : ?>
					<p class="section__intro"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</header>
		<?php endif; ?>

		<?php if ( ! empty( $cards ) ) : ?>
			<div class="grid grid--3">
				<?php
				foreach ( $cards as $card ) :
					$thumb_id = get_post_thumbnail_id( $card->ID );
					$excerpt  = has_excerpt( $card ) ? get_the_excerpt( $card ) : '';
					?>
					<article class="card card--cream why-card">
						<?php if ( $thumb_id ) : ?>
							<div class="card__media">
								<?php
								echo aberdeen_get_attachment_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									$thumb_id,
									'aberdeen-card',
									array(
										'class'   => 'card__img',
										'loading' => 'lazy',
										'sizes'   => '(max-width: 767px) 100vw, 380px',
									)
								);
								?>
							</div>
						<?php endif; ?>

						<div class="card__body">
							<h3 class="why-card__title"><?php echo esc_html( get_the_title( $card ) ); ?></h3>
							<div class="rule rule--yellow"></div>
							<?php if ( $excerpt ) : ?>
								<p class="why-card__text"><?php echo esc_html( $excerpt ); ?></p>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

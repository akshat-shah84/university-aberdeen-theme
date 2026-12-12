<?php
/**
 * Stats cards section on navy background.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$stats = get_posts(
	array(
		'post_type'      => 'aberdeen_stat',
		'posts_per_page' => 6,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

if ( empty( $stats ) ) {
	return;
}
?>
<section class="section section--navy stats" aria-label="<?php esc_attr_e( 'University Rankings and Statistics', 'aberdeen' ); ?>">
	<div class="container">
		<div class="grid grid--3">
			<?php
			foreach ( $stats as $stat ) :
				$thumb_id = get_post_thumbnail_id( $stat->ID );
				$excerpt  = has_excerpt( $stat ) ? get_the_excerpt( $stat ) : '';
				?>
				<article class="card card--navy stat-card">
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
						<h2 class="stat-card__title"><?php echo esc_html( get_the_title( $stat ) ); ?></h2>
						<div class="rule rule--yellow"></div>
						<?php if ( $excerpt ) : ?>
							<p class="stat-card__text"><?php echo esc_html( $excerpt ); ?></p>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

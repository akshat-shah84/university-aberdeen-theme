<?php
/**
 * Latest News section: sticky/newest featured post left + 4 thumbnail posts right.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_queried_object_id();
$heading = aberdeen_get_field( 'news_heading', $post_id, __( 'Latest News', 'aberdeen' ) );

$sticky_ids    = get_option( 'sticky_posts', array() );
$featured_post = null;

if ( ! empty( $sticky_ids ) ) {
	$sticky_query = get_posts(
		array(
			'post_type'           => 'post',
			'post__in'            => array_map( 'absint', $sticky_ids ),
			'posts_per_page'      => 1,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( ! empty( $sticky_query ) ) {
		$featured_post = $sticky_query[0];
	}
}

$recent_args = array(
	'post_type'           => 'post',
	'posts_per_page'      => $featured_post ? 4 : 5,
	'orderby'             => 'date',
	'order'               => 'DESC',
	'post_status'         => 'publish',
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

if ( $featured_post ) {
	$recent_args['post__not_in'] = array( $featured_post->ID );
}

$list_posts = get_posts( $recent_args );

if ( ! $featured_post && ! empty( $list_posts ) ) {
	$featured_post = array_shift( $list_posts );
}

if ( ! $featured_post && empty( $list_posts ) ) {
	return;
}
?>
<section class="section section--white news" id="news" aria-labelledby="news-heading">
	<div class="container">
		<?php if ( $heading ) : ?>
			<header class="section__header section__header--center">
				<h2 id="news-heading" class="section__title"><?php echo esc_html( $heading ); ?></h2>
				<div class="rule rule--yellow rule--center"></div>
			</header>
		<?php endif; ?>

		<div class="news-layout">
			<?php if ( $featured_post ) : ?>
				<?php
				$feat_thumb   = get_post_thumbnail_id( $featured_post->ID );
				$feat_excerpt = has_excerpt( $featured_post ) ? get_the_excerpt( $featured_post ) : wp_trim_words( wp_strip_all_tags( $featured_post->post_content ), 36 );
				$feat_title   = get_the_title( $featured_post );
				$feat_url     = get_permalink( $featured_post );
				?>
				<article class="card card--cream news-featured">
					<?php if ( $feat_thumb ) : ?>
						<div class="card__media">
							<?php
							echo aberdeen_get_attachment_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								$feat_thumb,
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

					<div class="card__body news-featured__body">
						<h3 class="news-featured__title">
							<a href="<?php echo esc_url( $feat_url ); ?>"><?php echo esc_html( $feat_title ); ?></a>
						</h3>
						<div class="rule rule--yellow"></div>
						<?php if ( $feat_excerpt ) : ?>
							<p class="news-featured__excerpt"><?php echo esc_html( $feat_excerpt ); ?></p>
						<?php endif; ?>

						<a class="news-featured__link" href="<?php echo esc_url( $feat_url ); ?>">
							<span><?php echo esc_html( sprintf( __( 'Read more about the %s', 'aberdeen' ), str_replace( 'New ', '', $feat_title ) ) ); ?></span>
							<svg width="18" height="14" viewBox="0 0 18 14" fill="none" aria-hidden="true">
								<path d="M1 7H16.5M11 1.5L16.5 7L11 12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</a>
					</div>
				</article>
			<?php endif; ?>

			<?php if ( ! empty( $list_posts ) ) : ?>
				<div class="news-list">
					<?php
					foreach ( $list_posts as $item ) :
						$item_thumb = get_post_thumbnail_id( $item->ID );
						$item_url   = get_permalink( $item );
						?>
						<article class="news-item">
							<?php if ( $item_thumb ) : ?>
								<a class="news-item__media" href="<?php echo esc_url( $item_url ); ?>" tabindex="-1" aria-hidden="true">
									<?php
									echo aberdeen_get_attachment_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										$item_thumb,
										'aberdeen-thumb',
										array(
											'class'   => 'news-item__img',
											'loading' => 'lazy',
											'sizes'   => '170px',
										)
									);
									?>
								</a>
							<?php endif; ?>

							<h3 class="news-item__title">
								<a href="<?php echo esc_url( $item_url ); ?>">
									<?php echo esc_html( get_the_title( $item ) ); ?>
								</a>
							</h3>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

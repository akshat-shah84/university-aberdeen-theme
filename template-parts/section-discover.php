<?php
/**
 * Discover Aberdeen Mumbai section with click-to-load YouTube facade.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id      = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_queried_object_id();
$heading      = aberdeen_get_field( 'discover_heading', $post_id, __( 'Discover Aberdeen Mumbai', 'aberdeen' ) );
$mobile_intro = aberdeen_get_field( 'discover_mobile_intro', $post_id, __( "Rooted in the spirit of innovation that defines the Granite City, our Mumbai campus extends this legacy to the heart of India. We're committed to fostering global collaboration and delivering world-class education.", 'aberdeen' ) );
$body_text    = aberdeen_get_field( 'discover_text', $post_id, __( 'At the core of the Aberdeen Mumbai campus is the Graduate Research Hub, dedicated to nurturing the next generation of scholars. We provide a stimulating, interdisciplinary environment where students can hone their research skills and tackle pressing global issues. Our comprehensive support system and cutting-edge resources empower you to excel in your field and make a lasting impact. Discover how our tailored programs can help you achieve your academic and professional aspirations.', 'aberdeen' ) );
$poster_id    = (int) aberdeen_get_field( 'discover_poster', $post_id, 0 );
$video_url    = aberdeen_get_field( 'discover_video_url', $post_id, 'https://www.youtube.com/watch?v=bV7w4hQ4W3A' );

$youtube_id = '';
if ( $video_url && preg_match( '~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $video_url, $matches ) ) {
	$youtube_id = $matches[1];
}
?>
<section class="section section--white discover" id="discover" aria-labelledby="discover-heading">
	<div class="container">
		<?php if ( $heading ) : ?>
			<div class="section__header section__header--center">
				<h2 id="discover-heading" class="section__title"><?php echo esc_html( $heading ); ?></h2>
				<div class="rule rule--yellow rule--center rule--big"></div>
			</div>
		<?php endif; ?>

		<?php if ( $mobile_intro ) : ?>
			<p class="discover__mobile-intro"><?php echo esc_html( $mobile_intro ); ?></p>
		<?php endif; ?>

		<?php if ( $body_text ) : ?>
			<p class="discover__text"><?php echo esc_html( $body_text ); ?></p>
		<?php endif; ?>

		<?php if ( $poster_id || $youtube_id ) : ?>
			<div
				class="discover__video"
				<?php if ( $youtube_id ) : ?>
					data-youtube-id="<?php echo esc_attr( $youtube_id ); ?>"
					data-video-title="<?php echo esc_attr( $heading ); ?>"
				<?php endif; ?>
			>
				<?php
				if ( $poster_id ) {
					echo aberdeen_get_attachment_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						$poster_id,
						'aberdeen-wide',
						array(
							'class'   => 'discover__poster',
							'loading' => 'lazy',
							'sizes'   => '(max-width: 767px) 100vw, 1200px',
						)
					);
				}
				?>

				<?php if ( $youtube_id ) : ?>
					<button
						type="button"
						class="discover__play"
						data-video-play
						aria-label="<?php esc_attr_e( 'Play Discover Aberdeen Mumbai video', 'aberdeen' ); ?>"
					>
						<svg width="68" height="48" viewBox="0 0 68 48" fill="none" aria-hidden="true">
							<path d="M66.52 7.74C65.73 4.78 63.4 2.45 60.44 1.66C55.08 0.22 34 0.22 34 0.22C34 0.22 12.92 0.22 7.56 1.66C4.6 2.45 2.27 4.78 1.48 7.74C0.04 13.1 0.04 24.22 0.04 24.22C0.04 24.22 0.04 35.34 1.48 40.7C2.27 43.66 4.6 45.99 7.56 46.78C12.92 48.22 34 48.22 34 48.22C34 48.22 55.08 48.22 60.44 46.78C63.4 45.99 65.73 43.66 66.52 40.7C67.96 35.34 67.96 24.22 67.96 24.22C67.96 24.22 67.96 13.1 66.52 7.74Z" fill="#FF0000"/>
							<path d="M27.2 34.5L45 24.22L27.2 13.94V34.5Z" fill="#FFFFFF"/>
						</svg>
					</button>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
/**
 * Single news post template.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content" class="site-main">
	<section class="section section--white">
		<div class="container content-narrow">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-entry' ); ?>>
					<header class="single-entry__header">
						<h1 class="section__title"><?php the_title(); ?></h1>
						<div class="rule rule--yellow"></div>
						<p class="single-entry__meta">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
						</p>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="single-entry__media">
							<?php
							echo aberdeen_get_attachment_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								get_post_thumbnail_id(),
								'large',
								array(
									'loading'       => 'eager',
									'fetchpriority' => 'high',
									'sizes'         => '(max-width: 768px) 100vw, 840px',
								)
							);
							?>
						</div>
					<?php endif; ?>

					<div class="single-entry__content">
						<?php the_content(); ?>
					</div>
				</article>
				<?php
			endwhile;
			?>
		</div>
	</section>
</main>
<?php
get_footer();

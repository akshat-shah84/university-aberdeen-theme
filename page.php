<?php
/**
 * Standard page template.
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
					</header>

					<div class="single-entry__content">
						<?php the_content(); ?>
					</div>

					<div class="single-entry__cta">
						<button type="button" class="btn btn--yellow js-open-enquiry">
							<?php esc_html_e( 'Register Your Interest', 'aberdeen' ); ?>
						</button>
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

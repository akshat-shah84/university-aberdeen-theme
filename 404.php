<?php
/**
 * 404 Not Found template.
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
		<div class="container content-narrow text-center">
			<h1 class="section__title"><?php esc_html_e( 'Page Not Found', 'aberdeen' ); ?></h1>
			<div class="rule rule--yellow rule--center"></div>
			<p class="section__intro">
				<?php esc_html_e( 'Sorry, the page you are looking for could not be found. Return to the University of Aberdeen Mumbai homepage or register your interest below.', 'aberdeen' ); ?>
			</p>
			<div class="error-404__actions">
				<a class="btn btn--yellow" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to Homepage', 'aberdeen' ); ?>
				</a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();

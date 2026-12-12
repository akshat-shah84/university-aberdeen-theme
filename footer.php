<?php
/**
 * Theme footer template and accessible enquiry modal.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$address   = aberdeen_get_mod( 'aberdeen_footer_address', "The University of Aberdeen\nIndia Location,\nMumbai" );
$phone     = aberdeen_get_mod( 'aberdeen_footer_phone', '+91-1212121212' );
$phone_tel = preg_replace( '/[^0-9+]/', '', $phone );
$copyright = aberdeen_get_mod( 'aberdeen_footer_copyright', '© University of Aberdeen' );

$social_x   = aberdeen_get_mod( 'aberdeen_social_x', 'https://x.com/aberdeenuni' );
$social_ig  = aberdeen_get_mod( 'aberdeen_social_instagram', 'https://www.instagram.com/uniofaberdeen/' );
$social_li  = aberdeen_get_mod( 'aberdeen_social_linkedin', 'https://www.linkedin.com/school/university-of-aberdeen/' );
?>

<footer class="site-footer" id="site-footer">
	<div class="site-footer__main">
		<div class="container site-footer__grid">
			<div class="site-footer__social">
				<p class="site-footer__social-heading"><?php esc_html_e( 'Connect With Us', 'aberdeen' ); ?></p>
				<div class="social-links">
					<?php if ( $social_x ) : ?>
						<a class="social-links__item" href="<?php echo esc_url( $social_x ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'University of Aberdeen on X', 'aberdeen' ); ?>">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
								<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
							</svg>
						</a>
					<?php endif; ?>

					<?php if ( $social_ig ) : ?>
						<a class="social-links__item" href="<?php echo esc_url( $social_ig ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'University of Aberdeen on Instagram', 'aberdeen' ); ?>">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
								<rect x="2.5" y="2.5" width="19" height="19" rx="5"/>
								<circle cx="12" cy="12" r="4.2"/>
								<circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
							</svg>
						</a>
					<?php endif; ?>

					<?php if ( $social_li ) : ?>
						<a class="social-links__item" href="<?php echo esc_url( $social_li ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'University of Aberdeen on LinkedIn', 'aberdeen' ); ?>">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
								<path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93zM6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37z"/>
							</svg>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<div class="site-footer__info">
				<div class="site-footer__logo">
					<?php aberdeen_site_logo( 'site-logo site-logo--footer', 'lazy' ); ?>
				</div>

				<?php if ( $address ) : ?>
					<address class="site-footer__address">
						<?php echo nl2br( esc_html( $address ) ); ?>
					</address>
				<?php endif; ?>

				<?php if ( $phone ) : ?>
					<p class="site-footer__tel">
						<span class="site-footer__tel-label"><?php esc_html_e( 'Tel:', 'aberdeen' ); ?></span>
						<a class="site-footer__pill-link" href="tel:<?php echo esc_attr( $phone_tel ); ?>">
							<?php echo esc_html( $phone ); ?>
						</a>
					</p>
				<?php endif; ?>

				<nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'aberdeen' ); ?>">
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'container'      => false,
								'menu_class'     => 'footer-links',
								'depth'          => 1,
							)
						);
					} else {
						?>
						<ul class="footer-links">
							<li><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'aberdeen' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/student-policies/' ) ); ?>"><?php esc_html_e( 'Student Policies', 'aberdeen' ); ?></a></li>
						</ul>
						<?php
					}
					?>
				</nav>
			</div>
		</div>
	</div>

	<div class="site-footer__bottom">
		<div class="container site-footer__bottom-inner">
			<nav class="legal-nav" aria-label="<?php esc_attr_e( 'Legal Navigation', 'aberdeen' ); ?>">
				<?php
				if ( has_nav_menu( 'legal' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'legal',
							'container'      => false,
							'menu_class'     => 'legal-nav__list',
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="legal-nav__list">
						<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'aberdeen' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/accessibility/' ) ); ?>"><?php esc_html_e( 'Accessibility', 'aberdeen' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/cookies/' ) ); ?>"><?php esc_html_e( 'Cookies', 'aberdeen' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</nav>
			<p class="site-footer__copyright"><?php echo esc_html( $copyright ); ?></p>
		</div>
	</div>
</footer>

<?php get_template_part( 'template-parts/modal', 'enquiry' ); ?>

<?php wp_footer(); ?>
</body>
</html>

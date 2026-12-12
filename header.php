<?php
/**
 * Theme header template.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$uk_label    = aberdeen_get_mod( 'aberdeen_uk_link_label', __( 'University of Aberdeen UK', 'aberdeen' ) );
$uk_url      = aberdeen_get_mod( 'aberdeen_uk_link_url', 'https://www.abdn.ac.uk/' );
$apply_label = aberdeen_get_mod( 'aberdeen_apply_cta_label', __( 'Apply Now', 'aberdeen' ) );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link visually-hidden" href="#main-content">
	<?php esc_html_e( 'Skip to main content', 'aberdeen' ); ?>
</a>

<header class="site-header" id="top">
	<div class="site-header__top">
		<div class="container site-header__row">
			<div class="site-header__brand">
				<?php aberdeen_site_logo( 'site-logo' ); ?>
			</div>

			<div class="site-header__desktop">
				<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'aberdeen' ); ?>">
					<?php
					if ( has_nav_menu( 'primary' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'menu_class'     => 'primary-nav__list',
								'depth'          => 1,
							)
						);
					} else {
						?>
						<ul class="primary-nav__list">
							<li><a href="#programmes"><?php esc_html_e( 'Study', 'aberdeen' ); ?></a></li>
							<li><a href="#why-choose"><?php esc_html_e( 'Admission', 'aberdeen' ); ?></a></li>
							<li><a href="#discover"><?php esc_html_e( 'About Us', 'aberdeen' ); ?></a></li>
							<li><a href="#alumni"><?php esc_html_e( 'Alumni', 'aberdeen' ); ?></a></li>
							<li><a href="#site-footer"><?php esc_html_e( 'Contact Us', 'aberdeen' ); ?></a></li>
						</ul>
						<?php
					}
					?>
				</nav>

				<button type="button" class="btn btn--yellow site-header__cta js-open-enquiry">
					<?php echo esc_html( $apply_label ); ?>
				</button>
			</div>

			<button
				type="button"
				class="nav-toggle"
				aria-expanded="false"
				aria-controls="mobile-nav"
				aria-label="<?php esc_attr_e( 'Open navigation menu', 'aberdeen' ); ?>"
			>
				<svg class="nav-toggle__icon nav-toggle__icon--open" width="22" height="16" viewBox="0 0 22 16" fill="none" aria-hidden="true">
					<path d="M1 1.5H21M1 8H21M1 14.5H21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
				</svg>
				<svg class="nav-toggle__icon nav-toggle__icon--close" width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
					<path d="M3 3L17 17M17 3L3 17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
				</svg>
			</button>
		</div>
	</div>

	<div class="site-header__subbar">
		<div class="container site-header__subbar-inner">
			<a class="uk-campus-link" href="<?php echo esc_url( $uk_url ); ?>" target="_blank" rel="noopener noreferrer">
				<?php echo esc_html( $uk_label ); ?>
			</a>
		</div>
	</div>

	<div id="mobile-nav" class="mobile-nav" hidden>
		<div class="container mobile-nav__inner">
			<nav aria-label="<?php esc_attr_e( 'Mobile Navigation', 'aberdeen' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'mobile-nav__list',
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="mobile-nav__list">
						<li><a href="#programmes"><?php esc_html_e( 'Study', 'aberdeen' ); ?></a></li>
						<li><a href="#why-choose"><?php esc_html_e( 'Admission', 'aberdeen' ); ?></a></li>
						<li><a href="#discover"><?php esc_html_e( 'About Us', 'aberdeen' ); ?></a></li>
						<li><a href="#alumni"><?php esc_html_e( 'Alumni', 'aberdeen' ); ?></a></li>
						<li><a href="#site-footer"><?php esc_html_e( 'Contact Us', 'aberdeen' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</nav>
			<div class="mobile-nav__actions">
				<button type="button" class="btn btn--yellow mobile-nav__cta js-open-enquiry">
					<?php echo esc_html( $apply_label ); ?>
				</button>
				<a class="uk-campus-link" href="<?php echo esc_url( $uk_url ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html( $uk_label ); ?>
				</a>
			</div>
		</div>
	</div>
</header>

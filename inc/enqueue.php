<?php
/**
 * Enqueue compiled production CSS and deferred JavaScript with filemtime versioning.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue theme stylesheet and script.
 */
function aberdeen_enqueue_assets() {
	$css_rel  = '/assets/dist/main.min.css';
	$css_path = ABERDEEN_DIR . $css_rel;
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : ABERDEEN_VERSION;

	if ( file_exists( $css_path ) ) {
		wp_enqueue_style(
			'aberdeen-main',
			ABERDEEN_URI . $css_rel,
			array(),
			$css_ver
		);
	}

	$js_rel  = '/assets/dist/main.min.js';
	$js_path = ABERDEEN_DIR . $js_rel;
	$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : ABERDEEN_VERSION;

	if ( file_exists( $js_path ) ) {
		wp_enqueue_script(
			'aberdeen-main',
			ABERDEEN_URI . $js_rel,
			array(),
			$js_ver,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_localize_script(
			'aberdeen-main',
			'aberdeenConfig',
			array(
				'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
				'nonce'           => wp_create_nonce( 'aberdeen_enquiry_nonce' ),
				'programmesMap'   => aberdeen_get_programmes_options(),
				'citiesMap'       => aberdeen_get_cities_options(),
				'thankYouTitle'   => aberdeen_get_mod( 'aberdeen_thankyou_title', __( 'Thank you for registering your interest', 'aberdeen' ) ),
				'thankYouMessage' => aberdeen_get_mod( 'aberdeen_thankyou_message', __( "We'll send you helpful information and updates about this programme, the application process, and more.", 'aberdeen' ) ),
				'i18n'            => array(
					'selectOption'  => __( 'Select an option', 'aberdeen' ),
					'selectLevel'   => __( 'Select a level first', 'aberdeen' ),
					'selectCountry' => __( 'Select a country first', 'aberdeen' ),
					'submitting'    => __( 'Submitting...', 'aberdeen' ),
					'submit'        => __( 'Submit', 'aberdeen' ),
					'genericError'  => __( 'Please check the highlighted fields and try again.', 'aberdeen' ),
					'networkError'  => __( 'Unable to submit right now. Please try again in a moment.', 'aberdeen' ),
					'playVideo'     => __( 'Play Discover Aberdeen Mumbai video', 'aberdeen' ),
				),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'aberdeen_enqueue_assets' );

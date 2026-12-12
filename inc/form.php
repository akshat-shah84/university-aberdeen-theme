<?php
/**
 * Enquiry modal options and secure AJAX submission handler.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return selectable options for "I am enquiring as".
 *
 * @return array
 */
function aberdeen_get_enquirer_options() {
	return array(
		'Prospective Student' => __( 'Prospective Student', 'aberdeen' ),
		'Parent / Guardian'   => __( 'Parent / Guardian', 'aberdeen' ),
		'Education Counsellor'=> __( 'Education Counsellor', 'aberdeen' ),
		'Corporate Partner'   => __( 'Corporate Partner', 'aberdeen' ),
	);
}

/**
 * Return selectable options for "Level of interest".
 *
 * @return array
 */
function aberdeen_get_level_options() {
	return array(
		'Undergraduate' => __( 'Undergraduate', 'aberdeen' ),
		'Postgraduate'  => __( 'Postgraduate', 'aberdeen' ),
	);
}

/**
 * Return programmes grouped by level of interest.
 *
 * @return array
 */
function aberdeen_get_programmes_options() {
	return array(
		'Undergraduate' => array(
			'BSc (Hons) Computing Science & AI',
			'BSc (Hons) Business Management & Finance',
			'BSc (Hons) Data Science & Analytics',
			'BA (Hons) Economics & International Relations',
		),
		'Postgraduate'  => array(
			'MSc Artificial Intelligence',
			'MSc International Business Management',
			'MSc Data Science',
			'MBA Global Leadership',
		),
	);
}

/**
 * Return selectable countries.
 *
 * @return array
 */
function aberdeen_get_country_options() {
	return array(
		'India',
		'United Kingdom',
		'United Arab Emirates',
		'Singapore',
		'Other',
	);
}

/**
 * Return cities grouped by country.
 *
 * @return array
 */
function aberdeen_get_cities_options() {
	return array(
		'India'                => array( 'Mumbai', 'Delhi NCR', 'Bengaluru', 'Pune', 'Hyderabad', 'Chennai', 'Ahmedabad', 'Kolkata', 'Other' ),
		'United Kingdom'       => array( 'Aberdeen', 'London', 'Edinburgh', 'Manchester', 'Birmingham', 'Other' ),
		'United Arab Emirates' => array( 'Dubai', 'Abu Dhabi', 'Sharjah', 'Other' ),
		'Singapore'            => array( 'Singapore' ),
		'Other'                => array( 'Other' ),
	);
}

/**
 * Handle AJAX submission for the Register Your Interest modal form.
 */
function aberdeen_handle_enquiry_submission() {
	if ( ! check_ajax_referer( 'aberdeen_enquiry_nonce', 'nonce', false ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Security check failed. Please refresh the page and try again.', 'aberdeen' ),
			),
			403
		);
	}

	// Honeypot check: bots often fill hidden trap fields.
	$honeypot = isset( $_POST['company_website'] ) ? trim( wp_unslash( $_POST['company_website'] ) ) : '';
	if ( '' !== $honeypot ) {
		wp_send_json_success(
			array(
				'title'   => aberdeen_get_mod( 'aberdeen_thankyou_title', __( 'Thank you for registering your interest', 'aberdeen' ) ),
				'message' => aberdeen_get_mod( 'aberdeen_thankyou_message', __( "We'll send you helpful information and updates about this programme, the application process, and more.", 'aberdeen' ) ),
			)
		);
	}

	$raw_fields = array(
		'enquiring_as' => isset( $_POST['enquiring_as'] ) ? sanitize_text_field( wp_unslash( $_POST['enquiring_as'] ) ) : '',
		'level'        => isset( $_POST['level'] ) ? sanitize_text_field( wp_unslash( $_POST['level'] ) ) : '',
		'programme'    => isset( $_POST['programme'] ) ? sanitize_text_field( wp_unslash( $_POST['programme'] ) ) : '',
		'first_name'   => isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '',
		'last_name'    => isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '',
		'country'      => isset( $_POST['country'] ) ? sanitize_text_field( wp_unslash( $_POST['country'] ) ) : '',
		'city'         => isset( $_POST['city'] ) ? sanitize_text_field( wp_unslash( $_POST['city'] ) ) : '',
		'phone'        => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
		'email'        => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
	);

	$errors = array();

	$valid_enquirers = array_keys( aberdeen_get_enquirer_options() );
	if ( '' === $raw_fields['enquiring_as'] || ! in_array( $raw_fields['enquiring_as'], $valid_enquirers, true ) ) {
		$errors['enquiring_as'] = __( 'Please select who you are enquiring as.', 'aberdeen' );
	}

	$programmes_map = aberdeen_get_programmes_options();
	if ( '' === $raw_fields['level'] || ! isset( $programmes_map[ $raw_fields['level'] ] ) ) {
		$errors['level'] = __( 'Please select a level of interest.', 'aberdeen' );
	}

	if ( '' === $raw_fields['programme'] ) {
		$errors['programme'] = __( 'Please select a programme of interest.', 'aberdeen' );
	} elseif ( isset( $programmes_map[ $raw_fields['level'] ] ) && ! in_array( $raw_fields['programme'], $programmes_map[ $raw_fields['level'] ], true ) ) {
		$errors['programme'] = __( 'Selected programme does not match the chosen level.', 'aberdeen' );
	}

	if ( '' === $raw_fields['first_name'] ) {
		$errors['first_name'] = __( 'Please enter your first name.', 'aberdeen' );
	}

	if ( '' === $raw_fields['last_name'] ) {
		$errors['last_name'] = __( 'Please enter your last name.', 'aberdeen' );
	}

	$cities_map = aberdeen_get_cities_options();
	if ( '' === $raw_fields['country'] || ! isset( $cities_map[ $raw_fields['country'] ] ) ) {
		$errors['country'] = __( 'Please select a country.', 'aberdeen' );
	}

	if ( '' === $raw_fields['city'] ) {
		$errors['city'] = __( 'Please select a city.', 'aberdeen' );
	} elseif ( isset( $cities_map[ $raw_fields['country'] ] ) && ! in_array( $raw_fields['city'], $cities_map[ $raw_fields['country'] ], true ) ) {
		$errors['city'] = __( 'Selected city does not match the chosen country.', 'aberdeen' );
	}

	$digits_only = preg_replace( '/\D+/', '', $raw_fields['phone'] );
	if ( '' === $raw_fields['phone'] || strlen( $digits_only ) < 7 || strlen( $digits_only ) > 15 || ! preg_match( '/^\+?[0-9\s\-()]{7,22}$/', $raw_fields['phone'] ) ) {
		$errors['phone'] = __( 'Please enter a valid phone number (for example +91 9876543210).', 'aberdeen' );
	}

	if ( '' === $raw_fields['email'] || ! is_email( $raw_fields['email'] ) ) {
		$errors['email'] = __( 'Please enter a valid email address in the format name@example.com.', 'aberdeen' );
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Please correct the highlighted fields below.', 'aberdeen' ),
				'errors'  => $errors,
			),
			422
		);
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'aberdeen_enquiry',
			'post_status' => 'private',
			'post_title'  => trim( $raw_fields['first_name'] . ' ' . $raw_fields['last_name'] ) . ' (' . $raw_fields['programme'] . ')',
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Could not save your enquiry right now. Please try again.', 'aberdeen' ),
			),
			500
		);
	}

	foreach ( $raw_fields as $meta_key => $meta_val ) {
		update_post_meta( $post_id, '_aberdeen_' . $meta_key, $meta_val );
	}
	update_post_meta( $post_id, '_aberdeen_submitted_at', current_time( 'mysql' ) );

	wp_send_json_success(
		array(
			'title'   => aberdeen_get_mod( 'aberdeen_thankyou_title', __( 'Thank you for registering your interest', 'aberdeen' ) ),
			'message' => aberdeen_get_mod( 'aberdeen_thankyou_message', __( "We'll send you helpful information and updates about this programme, the application process, and more.", 'aberdeen' ) ),
		)
	);
}
add_action( 'wp_ajax_aberdeen_submit_enquiry', 'aberdeen_handle_enquiry_submission' );
add_action( 'wp_ajax_nopriv_aberdeen_submit_enquiry', 'aberdeen_handle_enquiry_submission' );

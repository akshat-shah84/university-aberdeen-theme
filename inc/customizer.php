<?php
/**
 * WordPress Customizer settings for header, footer, social links, and enquiry form.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve a theme mod with a non-empty fallback default.
 *
 * @param string $key     Setting key.
 * @param string $default Default string.
 * @return string
 */
function aberdeen_get_mod( $key, $default = '' ) {
	$val = get_theme_mod( $key, '' );
	return ( '' === $val || false === $val ) ? $default : (string) $val;
}

/**
 * Register Customizer panels, sections, and sanitized settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function aberdeen_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'aberdeen_theme_options',
		array(
			'title'    => __( 'Aberdeen Theme Options', 'aberdeen' ),
			'priority' => 30,
		)
	);

	// Header section.
	$wp_customize->add_section(
		'aberdeen_header_section',
		array(
			'title' => __( 'Header Settings', 'aberdeen' ),
			'panel' => 'aberdeen_theme_options',
		)
	);

	$wp_customize->add_setting(
		'aberdeen_apply_cta_label',
		array(
			'default'           => __( 'Apply Now', 'aberdeen' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'aberdeen_apply_cta_label',
		array(
			'label'   => __( 'Header CTA Button Label', 'aberdeen' ),
			'section' => 'aberdeen_header_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'aberdeen_uk_link_label',
		array(
			'default'           => __( 'University of Aberdeen UK', 'aberdeen' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'aberdeen_uk_link_label',
		array(
			'label'   => __( 'UK Campus Link Label', 'aberdeen' ),
			'section' => 'aberdeen_header_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'aberdeen_uk_link_url',
		array(
			'default'           => 'https://www.abdn.ac.uk/',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'aberdeen_uk_link_url',
		array(
			'label'   => __( 'UK Campus Link URL', 'aberdeen' ),
			'section' => 'aberdeen_header_section',
			'type'    => 'url',
		)
	);

	// Footer section.
	$wp_customize->add_section(
		'aberdeen_footer_section',
		array(
			'title' => __( 'Footer & Contact Details', 'aberdeen' ),
			'panel' => 'aberdeen_theme_options',
		)
	);

	$wp_customize->add_setting(
		'aberdeen_footer_address',
		array(
			'default'           => "The University of Aberdeen\nIndia Location,\nMumbai",
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'aberdeen_footer_address',
		array(
			'label'   => __( 'Campus Address', 'aberdeen' ),
			'section' => 'aberdeen_footer_section',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'aberdeen_footer_phone',
		array(
			'default'           => '+91-1212121212',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'aberdeen_footer_phone',
		array(
			'label'   => __( 'Telephone Number', 'aberdeen' ),
			'section' => 'aberdeen_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'aberdeen_footer_copyright',
		array(
			'default'           => '© University of Aberdeen',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'aberdeen_footer_copyright',
		array(
			'label'   => __( 'Copyright Text', 'aberdeen' ),
			'section' => 'aberdeen_footer_section',
			'type'    => 'text',
		)
	);

	// Social Links section.
	$wp_customize->add_section(
		'aberdeen_social_section',
		array(
			'title' => __( 'Social Links', 'aberdeen' ),
			'panel' => 'aberdeen_theme_options',
		)
	);

	$socials = array(
		'aberdeen_social_x'         => array(
			'label'   => __( 'X (Twitter) URL', 'aberdeen' ),
			'default' => 'https://x.com/aberdeenuni',
		),
		'aberdeen_social_instagram' => array(
			'label'   => __( 'Instagram URL', 'aberdeen' ),
			'default' => 'https://www.instagram.com/uniofaberdeen/',
		),
		'aberdeen_social_linkedin'  => array(
			'label'   => __( 'LinkedIn URL', 'aberdeen' ),
			'default' => 'https://www.linkedin.com/school/university-of-aberdeen/',
		),
	);

	foreach ( $socials as $setting_id => $config ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $config['default'],
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $config['label'],
				'section' => 'aberdeen_social_section',
				'type'    => 'url',
			)
		);
	}

	// Enquiry Form section.
	$wp_customize->add_section(
		'aberdeen_form_section',
		array(
			'title' => __( 'Enquiry Modal & Consent', 'aberdeen' ),
			'panel' => 'aberdeen_theme_options',
		)
	);

	$wp_customize->add_setting(
		'aberdeen_form_consent_text',
		array(
			'default'           => __( 'By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from University of Aberdeen or its trusted third-party partners and service providers.', 'aberdeen' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'aberdeen_form_consent_text',
		array(
			'label'   => __( 'Consent Copy (shown before Privacy Policy link)', 'aberdeen' ),
			'section' => 'aberdeen_form_section',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'aberdeen_privacy_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'aberdeen_privacy_url',
		array(
			'label'   => __( 'Privacy Policy URL (optional override)', 'aberdeen' ),
			'section' => 'aberdeen_form_section',
			'type'    => 'url',
		)
	);

	$wp_customize->add_setting(
		'aberdeen_thankyou_title',
		array(
			'default'           => __( 'Thank you for registering your interest', 'aberdeen' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'aberdeen_thankyou_title',
		array(
			'label'   => __( 'Thank You Box Heading', 'aberdeen' ),
			'section' => 'aberdeen_form_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'aberdeen_thankyou_message',
		array(
			'default'           => __( "We'll send you helpful information and updates about this programme, the application process, and more.", 'aberdeen' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'aberdeen_thankyou_message',
		array(
			'label'   => __( 'Thank You Box Message', 'aberdeen' ),
			'section' => 'aberdeen_form_section',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'aberdeen_customize_register' );

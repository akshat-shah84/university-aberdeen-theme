<?php
/**
 * Custom image sizes, WebP generation support, and responsive image helpers.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom image sizes matching the Figma layout slots.
 */
function aberdeen_register_image_sizes() {
	add_image_size( 'aberdeen-hero', 1728, 575, true );
	add_image_size( 'aberdeen-hero-md', 1024, 341, true );
	add_image_size( 'aberdeen-hero-sm', 640, 213, true );
	add_image_size( 'aberdeen-wide', 1179, 388, true );
	add_image_size( 'aberdeen-split', 672, 370, true );
	add_image_size( 'aberdeen-card', 560, 296, true );
	add_image_size( 'aberdeen-card-sm', 380, 201, true );
	add_image_size( 'aberdeen-thumb', 168, 108, true );
}
add_action( 'after_setup_theme', 'aberdeen_register_image_sizes' );

/**
 * Generate WebP image sizes on upload when the server's image editor supports WebP.
 *
 * @param array $formats Output mime-type mapping.
 * @return array
 */
function aberdeen_webp_output_format( $formats ) {
	if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		$formats['image/jpeg'] = 'image/webp';
		$formats['image/png']  = 'image/webp';
	}
	return $formats;
}
add_filter( 'image_editor_output_format', 'aberdeen_webp_output_format' );

/**
 * Render an attachment image with proper width, height, srcset, sizes, alt, and loading priority.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $size          Registered image size.
 * @param array  $args          Optional attributes (class, alt, sizes, loading, fetchpriority).
 * @return string
 */
function aberdeen_get_attachment_img( $attachment_id, $size = 'large', $args = array() ) {
	$attachment_id = absint( $attachment_id );
	if ( ! $attachment_id ) {
		return '';
	}

	$alt = isset( $args['alt'] ) ? $args['alt'] : '';
	if ( '' === $alt ) {
		$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	}
	if ( '' === $alt ) {
		$alt = get_the_title( $attachment_id );
	}

	$attr = array(
		'alt'      => $alt,
		'decoding' => 'async',
	);

	if ( ! empty( $args['class'] ) ) {
		$attr['class'] = $args['class'];
	}
	if ( ! empty( $args['sizes'] ) ) {
		$attr['sizes'] = $args['sizes'];
	}
	if ( isset( $args['loading'] ) && '' !== $args['loading'] ) {
		$attr['loading'] = $args['loading'];
	} else {
		$attr['loading'] = 'lazy';
	}
	if ( ! empty( $args['fetchpriority'] ) ) {
		$attr['fetchpriority'] = $args['fetchpriority'];
	}

	return wp_get_attachment_image( $attachment_id, $size, false, $attr );
}

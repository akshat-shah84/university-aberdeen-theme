<?php
/**
 * Custom Post Types for editable homepage sections and enquiries.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme custom post types.
 */
function aberdeen_register_post_types() {
	$public_card_types = array(
		'aberdeen_slide'     => array(
			'singular'  => __( 'Hero Slide', 'aberdeen' ),
			'plural'    => __( 'Hero Slides', 'aberdeen' ),
			'menu_icon' => 'dashicons-images-alt2',
		),
		'aberdeen_stat'      => array(
			'singular'  => __( 'Stat Card', 'aberdeen' ),
			'plural'    => __( 'Stats', 'aberdeen' ),
			'menu_icon' => 'dashicons-chart-bar',
		),
		'aberdeen_why'       => array(
			'singular'  => __( 'Why Choose Card', 'aberdeen' ),
			'plural'    => __( 'Why Choose Cards', 'aberdeen' ),
			'menu_icon' => 'dashicons-star-filled',
		),
		'aberdeen_programme' => array(
			'singular'  => __( 'Programme', 'aberdeen' ),
			'plural'    => __( 'Programmes', 'aberdeen' ),
			'menu_icon' => 'dashicons-welcome-learn-more',
		),
		'aberdeen_life'      => array(
			'singular'  => __( 'Student Life Card', 'aberdeen' ),
			'plural'    => __( 'Student Life Cards', 'aberdeen' ),
			'menu_icon' => 'dashicons-groups',
		),
	);

	foreach ( $public_card_types as $post_type => $labels ) {
		register_post_type(
			$post_type,
			array(
				'labels'              => array(
					'name'          => $labels['plural'],
					'singular_name' => $labels['singular'],
					'add_new_item'  => sprintf( __( 'Add New %s', 'aberdeen' ), $labels['singular'] ),
					'edit_item'     => sprintf( __( 'Edit %s', 'aberdeen' ), $labels['singular'] ),
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_rest'        => true,
				'menu_icon'           => $labels['menu_icon'],
				'supports'            => array( 'title', 'thumbnail', 'excerpt', 'page-attributes' ),
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'has_archive'         => false,
			)
		);
	}

	register_post_type(
		'aberdeen_enquiry',
		array(
			'labels'              => array(
				'name'          => __( 'Enquiries', 'aberdeen' ),
				'singular_name' => __( 'Enquiry', 'aberdeen' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => array( 'title' ),
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'capability_type'     => 'post',
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'aberdeen_register_post_types' );

/**
 * Default admin list ordering by menu_order ASC for homepage CPTs.
 *
 * @param WP_Query $query Current admin query.
 */
function aberdeen_admin_cpt_order( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$ordered_types = array(
		'aberdeen_slide',
		'aberdeen_stat',
		'aberdeen_why',
		'aberdeen_programme',
		'aberdeen_life',
	);

	if ( in_array( $query->get( 'post_type' ), $ordered_types, true ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', 'menu_order' );
		$query->set( 'order', 'ASC' );
	}
}
add_action( 'pre_get_posts', 'aberdeen_admin_cpt_order' );

/**
 * Add summary columns for Enquiries in wp-admin.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function aberdeen_enquiry_columns( $columns ) {
	return array(
		'cb'           => $columns['cb'],
		'title'        => __( 'Applicant', 'aberdeen' ),
		'email'        => __( 'Email', 'aberdeen' ),
		'phone'        => __( 'Phone', 'aberdeen' ),
		'programme'    => __( 'Programme', 'aberdeen' ),
		'location'     => __( 'Location', 'aberdeen' ),
		'date'         => $columns['date'],
	);
}
add_filter( 'manage_aberdeen_enquiry_posts_columns', 'aberdeen_enquiry_columns' );

/**
 * Render Enquiries custom columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function aberdeen_enquiry_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'email':
			echo esc_html( get_post_meta( $post_id, '_aberdeen_email', true ) );
			break;
		case 'phone':
			echo esc_html( get_post_meta( $post_id, '_aberdeen_phone', true ) );
			break;
		case 'programme':
			$level = get_post_meta( $post_id, '_aberdeen_level', true );
			$prog  = get_post_meta( $post_id, '_aberdeen_programme', true );
			echo esc_html( trim( $level . ' — ' . $prog, ' —' ) );
			break;
		case 'location':
			$city    = get_post_meta( $post_id, '_aberdeen_city', true );
			$country = get_post_meta( $post_id, '_aberdeen_country', true );
			echo esc_html( trim( $city . ', ' . $country, ', ' ) );
			break;
	}
}
add_action( 'manage_aberdeen_enquiry_posts_custom_column', 'aberdeen_enquiry_column_content', 10, 2 );

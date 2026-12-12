<?php
/**
 * ACF Free local field groups and safe field retrieval helpers.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve a post/ACF field with automatic post_meta fallback if ACF is inactive.
 *
 * @param string   $key     Field name.
 * @param int|bool $post_id Post ID or false for current post.
 * @param mixed    $default Default value when empty.
 * @return mixed
 */
function aberdeen_get_field( $key, $post_id = false, $default = '' ) {
	$resolved_id = $post_id ? $post_id : get_the_ID();
	$value       = null;

	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $key, $resolved_id );
	}

	if ( ( null === $value || '' === $value || false === $value ) && $resolved_id ) {
		$value = get_post_meta( $resolved_id, $key, true );
	}

	if ( null === $value || '' === $value || false === $value ) {
		return $default;
	}

	return $value;
}

/**
 * Register ACF Free local field groups (no Pro features used).
 */
function aberdeen_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_aberdeen_front_page',
			'title'    => __( 'Homepage Sections Content', 'aberdeen' ),
			'fields'   => array(
				array(
					'key'   => 'field_ab_tab_why',
					'label' => __( 'Why Choose Aberdeen', 'aberdeen' ),
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_ab_why_heading',
					'label' => __( 'Section Heading', 'aberdeen' ),
					'name'  => 'why_heading',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_ab_why_intro',
					'label' => __( 'Section Intro', 'aberdeen' ),
					'name'  => 'why_intro',
					'type'  => 'textarea',
					'rows'  => 2,
				),
				array(
					'key'   => 'field_ab_tab_discover',
					'label' => __( 'Discover Aberdeen Mumbai', 'aberdeen' ),
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_ab_discover_heading',
					'label' => __( 'Section Heading', 'aberdeen' ),
					'name'  => 'discover_heading',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_ab_discover_mobile_intro',
					'label' => __( 'Mobile Bold Intro Paragraph', 'aberdeen' ),
					'name'  => 'discover_mobile_intro',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'   => 'field_ab_discover_text',
					'label' => __( 'Body Text', 'aberdeen' ),
					'name'  => 'discover_text',
					'type'  => 'textarea',
					'rows'  => 4,
				),
				array(
					'key'           => 'field_ab_discover_poster',
					'label'         => __( 'Video Poster Image', 'aberdeen' ),
					'name'          => 'discover_poster',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),
				array(
					'key'   => 'field_ab_discover_video_url',
					'label' => __( 'YouTube Video URL', 'aberdeen' ),
					'name'  => 'discover_video_url',
					'type'  => 'url',
				),
				array(
					'key'   => 'field_ab_tab_programmes',
					'label' => __( 'Our Programmes', 'aberdeen' ),
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_ab_programmes_heading',
					'label' => __( 'Section Heading', 'aberdeen' ),
					'name'  => 'programmes_heading',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_ab_tab_careers',
					'label' => __( 'Careers & Employability', 'aberdeen' ),
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_ab_careers_heading',
					'label' => __( 'Section Heading', 'aberdeen' ),
					'name'  => 'careers_heading',
					'type'  => 'text',
				),
				array(
					'key'           => 'field_ab_careers_image',
					'label'         => __( 'Image', 'aberdeen' ),
					'name'          => 'careers_image',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),
				array(
					'key'   => 'field_ab_careers_text_1',
					'label' => __( 'Paragraph 1', 'aberdeen' ),
					'name'  => 'careers_text_1',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'   => 'field_ab_careers_text_2',
					'label' => __( 'Paragraph 2', 'aberdeen' ),
					'name'  => 'careers_text_2',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'   => 'field_ab_careers_link_label',
					'label' => __( 'Button Label', 'aberdeen' ),
					'name'  => 'careers_link_label',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_ab_careers_link_url',
					'label' => __( 'Button URL', 'aberdeen' ),
					'name'  => 'careers_link_url',
					'type'  => 'url',
				),
				array(
					'key'   => 'field_ab_tab_ready_cta',
					'label' => __( 'CTA: Ready to Move Forward?', 'aberdeen' ),
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_ab_ready_heading',
					'label' => __( 'Heading', 'aberdeen' ),
					'name'  => 'ready_heading',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_ab_ready_text',
					'label' => __( 'Text', 'aberdeen' ),
					'name'  => 'ready_text',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'           => 'field_ab_ready_image',
					'label'         => __( 'Image', 'aberdeen' ),
					'name'          => 'ready_image',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),
				array(
					'key'   => 'field_ab_ready_btn_label',
					'label' => __( 'Button Label', 'aberdeen' ),
					'name'  => 'ready_btn_label',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_ab_tab_life',
					'label' => __( 'Students Life', 'aberdeen' ),
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_ab_life_heading',
					'label' => __( 'Section Heading', 'aberdeen' ),
					'name'  => 'life_heading',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_ab_life_intro',
					'label' => __( 'Section Intro', 'aberdeen' ),
					'name'  => 'life_intro',
					'type'  => 'textarea',
					'rows'  => 2,
				),
				array(
					'key'   => 'field_ab_life_more_label',
					'label' => __( 'Mobile See More Label', 'aberdeen' ),
					'name'  => 'life_more_label',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_ab_life_more_url',
					'label' => __( 'Mobile See More URL', 'aberdeen' ),
					'name'  => 'life_more_url',
					'type'  => 'url',
				),
				array(
					'key'   => 'field_ab_tab_alumni',
					'label' => __( 'Discover Our Alumni', 'aberdeen' ),
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_ab_alumni_heading',
					'label' => __( 'Section Heading', 'aberdeen' ),
					'name'  => 'alumni_heading',
					'type'  => 'text',
				),
				array(
					'key'           => 'field_ab_alumni_image',
					'label'         => __( 'Image', 'aberdeen' ),
					'name'          => 'alumni_image',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),
				array(
					'key'   => 'field_ab_alumni_text_1',
					'label' => __( 'Paragraph 1', 'aberdeen' ),
					'name'  => 'alumni_text_1',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'   => 'field_ab_alumni_text_2',
					'label' => __( 'Paragraph 2', 'aberdeen' ),
					'name'  => 'alumni_text_2',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'   => 'field_ab_alumni_link_label',
					'label' => __( 'Button Label', 'aberdeen' ),
					'name'  => 'alumni_link_label',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_ab_alumni_link_url',
					'label' => __( 'Button URL', 'aberdeen' ),
					'name'  => 'alumni_link_url',
					'type'  => 'url',
				),
				array(
					'key'   => 'field_ab_tab_news',
					'label' => __( 'Latest News & Inspired CTA', 'aberdeen' ),
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_ab_news_heading',
					'label' => __( 'News Section Heading', 'aberdeen' ),
					'name'  => 'news_heading',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_ab_inspired_heading',
					'label' => __( 'Inspired CTA Heading', 'aberdeen' ),
					'name'  => 'inspired_heading',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_ab_inspired_text',
					'label' => __( 'Inspired CTA Text', 'aberdeen' ),
					'name'  => 'inspired_text',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'           => 'field_ab_inspired_image',
					'label'         => __( 'Inspired CTA Image', 'aberdeen' ),
					'name'          => 'inspired_image',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),
				array(
					'key'   => 'field_ab_inspired_btn_label',
					'label' => __( 'Inspired CTA Button Label', 'aberdeen' ),
					'name'  => 'inspired_btn_label',
					'type'  => 'text',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_aberdeen_card_links',
			'title'    => __( 'Card & Slide Link Options', 'aberdeen' ),
			'fields'   => array(
				array(
					'key'   => 'field_ab_card_link_url',
					'label' => __( 'Link URL', 'aberdeen' ),
					'name'  => 'card_link_url',
					'type'  => 'url',
				),
				array(
					'key'   => 'field_ab_card_link_label',
					'label' => __( 'Link Label', 'aberdeen' ),
					'name'  => 'card_link_label',
					'type'  => 'text',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'aberdeen_slide',
					),
				),
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'aberdeen_programme',
					),
				),
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'aberdeen_why',
					),
				),
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'aberdeen_life',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'aberdeen_register_acf_fields' );

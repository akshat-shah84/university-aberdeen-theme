<?php
/**
 * Homepage template for University of Aberdeen Mumbai.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$front_id = get_queried_object_id();
?>
<main id="main-content" class="site-main">
	<?php
	get_template_part( 'template-parts/section', 'hero' );
	get_template_part( 'template-parts/section', 'stats' );
	get_template_part( 'template-parts/section', 'why-choose', array( 'post_id' => $front_id ) );
	get_template_part( 'template-parts/section', 'discover', array( 'post_id' => $front_id ) );
	get_template_part( 'template-parts/section', 'programmes', array( 'post_id' => $front_id ) );
	get_template_part( 'template-parts/section', 'careers', array( 'post_id' => $front_id ) );
	get_template_part(
		'template-parts/section',
		'cta-banner',
		array(
			'section_id' => 'ready-cta',
			'heading'    => aberdeen_get_field( 'ready_heading', $front_id, __( 'Ready to Move Forward?', 'aberdeen' ) ),
			'text'       => aberdeen_get_field( 'ready_text', $front_id, __( "Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.", 'aberdeen' ) ),
			'image_id'   => aberdeen_get_field( 'ready_image', $front_id, 0 ),
			'btn_label'  => aberdeen_get_field( 'ready_btn_label', $front_id, __( 'Enquire Now', 'aberdeen' ) ),
		)
	);
	get_template_part( 'template-parts/section', 'student-life', array( 'post_id' => $front_id ) );
	get_template_part( 'template-parts/section', 'alumni', array( 'post_id' => $front_id ) );
	get_template_part( 'template-parts/section', 'news', array( 'post_id' => $front_id ) );
	get_template_part(
		'template-parts/section',
		'cta-banner',
		array(
			'section_id' => 'inspired-cta',
			'heading'    => aberdeen_get_field( 'inspired_heading', $front_id, __( 'Feeling Inspired?', 'aberdeen' ) ),
			'text'       => aberdeen_get_field( 'inspired_text', $front_id, __( "Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.", 'aberdeen' ) ),
			'image_id'   => aberdeen_get_field( 'inspired_image', $front_id, 0 ),
			'btn_label'  => aberdeen_get_field( 'inspired_btn_label', $front_id, __( 'Apply Now', 'aberdeen' ) ),
		)
	);
	?>
</main>
<?php
get_footer();

<?php
/**
 * Theme setup, menus, emoji/block cleanup, font preloads, and SEO metadata.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure theme supports and navigation menus.
 */
function aberdeen_setup() {
	load_theme_textdomain( 'aberdeen', ABERDEEN_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 82,
			'width'       => 190,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'aberdeen' ),
			'footer'  => __( 'Footer Menu', 'aberdeen' ),
			'legal'   => __( 'Legal Menu', 'aberdeen' ),
		)
	);
}
add_action( 'after_setup_theme', 'aberdeen_setup' );

/**
 * Remove WordPress emoji scripts and styles.
 */
function aberdeen_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'aberdeen_disable_emojis' );

/**
 * Remove unused block library CSS on the front page.
 */
function aberdeen_dequeue_front_blocks() {
	if ( ! is_front_page() ) {
		return;
	}

	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'wc-blocks-style' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'aberdeen_dequeue_front_blocks', 100 );

/**
 * Preload self-hosted Lexend Deca font weights used above the fold.
 */
function aberdeen_preload_fonts() {
	$weights = array( '400', '500', '700' );
	foreach ( $weights as $weight ) {
		$font_rel  = '/assets/fonts/lexend-deca-latin-' . $weight . '-normal.woff2';
		$font_path = ABERDEEN_DIR . $font_rel;
		if ( file_exists( $font_path ) ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( ABERDEEN_URI . $font_rel )
			);
		}
	}
}
add_action( 'wp_head', 'aberdeen_preload_fonts', 1 );

/**
 * Preload the primary hero LCP image on the front page.
 */
function aberdeen_preload_hero_lcp() {
	if ( ! is_front_page() ) {
		return;
	}

	$slides = get_posts(
		array(
			'post_type'      => 'aberdeen_slide',
			'posts_per_page' => 1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
			'no_found_rows'  => true,
		)
	);

	if ( empty( $slides ) ) {
		return;
	}

	$thumb_id = get_post_thumbnail_id( $slides[0]->ID );
	if ( ! $thumb_id ) {
		return;
	}

	$src    = wp_get_attachment_image_url( $thumb_id, 'aberdeen-hero' );
	$srcset = wp_get_attachment_image_srcset( $thumb_id, 'aberdeen-hero' );

	if ( $src ) {
		printf(
			'<link rel="preload" as="image" href="%s"%s%s fetchpriority="high">' . "\n",
			esc_url( $src ),
			$srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '"' : '',
			$srcset ? ' imagesizes="100vw"' : ''
		);
	}
}
add_action( 'wp_head', 'aberdeen_preload_hero_lcp', 2 );

/**
 * Check if a major SEO plugin is active so we avoid duplicate meta/OG tags.
 *
 * @return bool
 */
function aberdeen_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' );
}

/**
 * Output meta description and Open Graph tags when no SEO plugin is active.
 */
function aberdeen_render_seo_meta() {
	if ( aberdeen_has_seo_plugin() ) {
		return;
	}

	$site_name   = get_bloginfo( 'name' );
	$title       = wp_get_document_title();
	$description = get_bloginfo( 'description' );
	$url         = home_url( '/' );
	$og_type     = 'website';
	$image_url   = '';

	if ( is_front_page() ) {
		$description = __( 'Join the University of Aberdeen in India. Discover our Mumbai campus, undergraduate and postgraduate UK degrees, Graduate Research Hub, and Global Scholars Program.', 'aberdeen' );
		$slides      = get_posts(
			array(
				'post_type'      => 'aberdeen_slide',
				'posts_per_page' => 1,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
				'post_status'    => 'publish',
				'no_found_rows'  => true,
			)
		);
		if ( ! empty( $slides ) && has_post_thumbnail( $slides[0]->ID ) ) {
			$image_url = get_the_post_thumbnail_url( $slides[0]->ID, 'aberdeen-hero' );
		}
	} elseif ( is_singular() ) {
		$queried = get_queried_object();
		if ( $queried instanceof WP_Post ) {
			$url     = get_permalink( $queried );
			$og_type = is_single() ? 'article' : 'website';
			$excerpt = has_excerpt( $queried ) ? get_the_excerpt( $queried ) : wp_trim_words( wp_strip_all_tags( $queried->post_content ), 28 );
			if ( $excerpt ) {
				$description = $excerpt;
			}
			if ( has_post_thumbnail( $queried->ID ) ) {
				$image_url = get_the_post_thumbnail_url( $queried->ID, 'large' );
			}
		}
	}

	if ( empty( $description ) ) {
		$description = $site_name;
	}

	echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( $image_url ) {
		echo '<meta property="og:image" content="' . esc_url( $image_url ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'aberdeen_render_seo_meta', 5 );

/**
 * Render the site logo (custom logo if set, fallback to bundled logo or site title).
 *
 * @param string $class   Extra CSS class for the logo link.
 * @param string $loading Loading attribute ('eager' or 'lazy').
 */
function aberdeen_site_logo( $class = 'site-logo', $loading = 'eager' ) {
	$home_url  = home_url( '/' );
	$site_name = get_bloginfo( 'name' );

	if ( has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		$img     = wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class'    => 'site-logo__img',
				'alt'      => $site_name ? $site_name : __( 'University of Aberdeen Mumbai', 'aberdeen' ),
				'loading'  => $loading,
				'decoding' => 'async',
			)
		);
		if ( $img ) {
			printf(
				'<a class="%s" href="%s" rel="home">%s</a>',
				esc_attr( $class ),
				esc_url( $home_url ),
				$img // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
			);
			return;
		}
	}

	$fallback_path = ABERDEEN_DIR . '/assets/images/aberdeen-logo.png';
	if ( file_exists( $fallback_path ) ) {
		printf(
			'<a class="%s" href="%s" rel="home"><img class="site-logo__img" src="%s" width="190" height="82" alt="%s" loading="%s" decoding="async"></a>',
			esc_attr( $class ),
			esc_url( $home_url ),
			esc_url( ABERDEEN_URI . '/assets/images/aberdeen-logo.png' ),
			esc_attr__( 'University of Aberdeen Mumbai', 'aberdeen' ),
			esc_attr( $loading )
		);
		return;
	}

	printf(
		'<a class="%s site-logo--text" href="%s" rel="home">%s</a>',
		esc_attr( $class ),
		esc_url( $home_url ),
		esc_html( $site_name )
	);
}

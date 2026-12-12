<?php
/**
 * Idempotent theme content, media, menus, and settings seeder.
 * Runs on theme activation (after_switch_theme) without creating duplicates.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Import a theme asset image into the WordPress Media Library once.
 *
 * @param string $filename Filename inside assets/images/.
 * @param string $alt_text Descriptive alt text.
 * @return int Attachment ID or 0 on failure.
 */
function aberdeen_seed_import_image( $filename, $alt_text ) {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'meta_key'       => '_aberdeen_seed_asset',
			'meta_value'     => $filename,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	$source_path = ABERDEEN_DIR . '/assets/images/' . $filename;
	if ( ! file_exists( $source_path ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp_file = wp_tempnam( $filename );
	if ( ! $tmp_file || ! copy( $source_path, $tmp_file ) ) {
		return 0;
	}

	$file_array = array(
		'name'     => $filename,
		'tmp_name' => $tmp_file,
	);

	$attachment_id = media_handle_sideload( $file_array, 0, $alt_text );
	if ( is_wp_error( $attachment_id ) ) {
		@unlink( $tmp_file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		return 0;
	}

	update_post_meta( $attachment_id, '_aberdeen_seed_asset', $filename );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $alt_text ) );

	return (int) $attachment_id;
}

/**
 * Create or return an existing seeded post/CPT entry by unique seed key.
 *
 * @param string $seed_key Unique key stored in _aberdeen_seed_key.
 * @param array  $postarr  Arguments for wp_insert_post().
 * @return int Post ID.
 */
function aberdeen_seed_upsert_post( $seed_key, $postarr ) {
	$existing = get_posts(
		array(
			'post_type'      => $postarr['post_type'],
			'post_status'    => array( 'publish', 'draft', 'private' ),
			'posts_per_page' => 1,
			'meta_key'       => '_aberdeen_seed_key',
			'meta_value'     => $seed_key,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	$post_id = wp_insert_post( $postarr, true );
	if ( is_wp_error( $post_id ) ) {
		return 0;
	}

	update_post_meta( $post_id, '_aberdeen_seed_key', $seed_key );
	return (int) $post_id;
}

/**
 * Save a field value both via ACF (if active) and post meta.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Field name.
 * @param mixed  $value   Field value.
 */
function aberdeen_seed_set_meta( $post_id, $key, $value ) {
	if ( ! $post_id ) {
		return;
	}
	if ( '' === get_post_meta( $post_id, $key, true ) ) {
		update_post_meta( $post_id, $key, $value );
	}
}

/**
 * Create a menu if missing and assign items idempotently.
 *
 * @param string $menu_name Menu name.
 * @param string $location  Theme location slug.
 * @param array  $items     Menu item definitions.
 */
function aberdeen_seed_menu( $menu_name, $location, $items ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$menu_obj  = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu_obj ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = (int) $menu_obj->term_id;
	}

	if ( is_wp_error( $menu_id ) || ! $menu_id ) {
		return;
	}

	$existing_items = wp_get_nav_menu_items( $menu_id );
	if ( empty( $existing_items ) ) {
		foreach ( $items as $index => $item ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'    => $item['title'],
					'menu-item-url'      => $item['url'],
					'menu-item-status'   => 'publish',
					'menu-item-position' => $index + 1,
				)
			);
		}
	}

	if ( empty( $locations[ $location ] ) ) {
		$locations[ $location ] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}

/**
 * Run the full idempotent theme seeder.
 */
function aberdeen_run_seed() {
	if ( get_transient( 'aberdeen_seeding_lock' ) ) {
		return;
	}
	set_transient( 'aberdeen_seeding_lock', 1, 60 );

	if ( ! post_type_exists( 'aberdeen_slide' ) && function_exists( 'aberdeen_register_post_types' ) ) {
		aberdeen_register_post_types();
	}

	// 1. Import all design images into Media Library.
	$img_logo      = aberdeen_seed_import_image( 'aberdeen-logo.png', 'University of Aberdeen Mumbai 1495 crest logo' );
	$img_hero      = aberdeen_seed_import_image( 'hero-mumbai-skyline.jpg', 'Mumbai city skyline under bright sky at the University of Aberdeen India campus' );
	$img_arches    = aberdeen_seed_import_image( 'campus-arches.jpg', 'Historic stone arches and sunlit trees on the University of Aberdeen campus' );
	$img_lab       = aberdeen_seed_import_image( 'students-lab-computers.jpg', 'Two students collaborating at dual computer monitors in a modern data laboratory' );
	$img_discover  = aberdeen_seed_import_image( 'discover-sea-link.jpg', 'Aerial view of Bandra-Worli Sea Link and the Mumbai coastline' );
	$img_undergrad = aberdeen_seed_import_image( 'programme-undergrad-ai.jpg', 'Student hands typing on a laptop with artificial intelligence graphics' );
	$img_postgrad  = aberdeen_seed_import_image( 'programme-postgrad-seminar.jpg', 'Postgraduate lecturer speaking with engaged students in a seminar room' );
	$img_careers   = aberdeen_seed_import_image( 'careers-students-walking.jpg', 'Two university students smiling with coffee cups outside historic stone buildings' );
	$img_cta_hall  = aberdeen_seed_import_image( 'cta-student-hall.jpg', 'Smiling student in a historic wood-panelled university hall' );
	$img_alumni    = aberdeen_seed_import_image( 'alumni-graduates.jpg', 'Graduating students wearing academic gowns and mortarboards posing together' );
	$img_news_main = aberdeen_seed_import_image( 'news-featured-lab.jpg', 'Researcher wearing protective glasses and gloves operating laboratory equipment' );
	$img_news_1    = aberdeen_seed_import_image( 'news-thumb-1-energy.jpg', 'Glowing digital DNA double helix representing sustainable energy research' );
	$img_news_2    = aberdeen_seed_import_image( 'news-thumb-2-science.jpg', 'Two engineers in safety gear inspecting modern laboratory machinery' );
	$img_news_3    = aberdeen_seed_import_image( 'news-thumb-3-ai.jpg', 'Bird soaring in bright blue sky above soft clouds' );
	$img_news_4    = aberdeen_seed_import_image( 'news-thumb-4-ocean.jpg', 'Paddleboarder gliding across calm sunlit ocean waters' );

	// Set custom logo if unset.
	if ( $img_logo && ! get_theme_mod( 'custom_logo' ) ) {
		set_theme_mod( 'custom_logo', $img_logo );
	}

	// 2. Create Home and supporting pages.
	$home_id = aberdeen_seed_upsert_post(
		'page_home',
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Home',
			'post_name'    => 'home',
			'post_content' => '',
		)
	);

	if ( $home_id ) {
		if ( 'page' !== get_option( 'show_on_front' ) ) {
			update_option( 'show_on_front', 'page' );
		}
		if ( ! get_option( 'page_on_front' ) ) {
			update_option( 'page_on_front', $home_id );
		}
	}

	$supporting_pages = array(
		'study'            => array( 'title' => 'Study', 'content' => 'Explore our undergraduate and postgraduate UK degree programmes delivered in Mumbai.' ),
		'admission'        => array( 'title' => 'Admission', 'content' => 'Entry requirements, application deadlines, and scholarships for University of Aberdeen Mumbai.' ),
		'about-us'         => array( 'title' => 'About Us', 'content' => 'Rooted in the spirit of innovation since 1495, our Mumbai campus brings Scottish academic heritage to India.' ),
		'alumni'           => array( 'title' => 'Alumni', 'content' => 'Connect with University of Aberdeen alumni leaders across Mumbai, the UK, and around the world.' ),
		'contact-us'       => array( 'title' => 'Contact Us', 'content' => 'Reach the University of Aberdeen India Location, Mumbai team at +91-1212121212.' ),
		'student-policies' => array( 'title' => 'Student Policies', 'content' => 'Academic regulations, student welfare, and campus governance policies.' ),
		'privacy-policy'   => array( 'title' => 'Privacy Policy', 'content' => 'How the University of Aberdeen collects, processes, and protects your personal enquiry data.' ),
		'accessibility'    => array( 'title' => 'Accessibility', 'content' => 'Our commitment to making digital and physical campus services accessible to everyone.' ),
		'cookies'          => array( 'title' => 'Cookies', 'content' => 'Information on essential and analytical cookies used across our website.' ),
	);

	$page_urls = array();
	foreach ( $supporting_pages as $slug => $page_data ) {
		$pid = aberdeen_seed_upsert_post(
			'page_' . $slug,
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $page_data['title'],
				'post_name'    => $slug,
				'post_content' => $page_data['content'],
			)
		);
		$page_urls[ $slug ] = $pid ? get_permalink( $pid ) : home_url( '/' . $slug . '/' );
		if ( 'privacy-policy' === $slug && $pid && ! get_option( 'wp_page_for_privacy_policy' ) ) {
			update_option( 'wp_page_for_privacy_policy', $pid );
		}
	}

	// 3. Populate Home page ACF/meta fields.
	if ( $home_id ) {
		$home_meta = array(
			'why_heading'           => 'Why Choose Aberdeen',
			'why_intro'             => 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!',
			'discover_heading'      => 'Discover Aberdeen Mumbai',
			'discover_mobile_intro' => "Rooted in the spirit of innovation that defines the Granite City, our Mumbai campus extends this legacy to the heart of India. We're committed to fostering global collaboration and delivering world-class education.",
			'discover_text'         => 'At the core of the Aberdeen Mumbai campus is the Graduate Research Hub, dedicated to nurturing the next generation of scholars. We provide a stimulating, interdisciplinary environment where students can hone their research skills and tackle pressing global issues. Our comprehensive support system and cutting-edge resources empower you to excel in your field and make a lasting impact. Discover how our tailored programs can help you achieve your academic and professional aspirations.',
			'discover_poster'       => $img_discover,
			'discover_video_url'    => 'https://www.youtube.com/watch?v=bV7w4hQ4W3A',
			'programmes_heading'    => 'Our Programmes',
			'careers_heading'       => 'Careers and Employability',
			'careers_image'         => $img_careers,
			'careers_text_1'        => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
			'careers_text_2'        => "Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
			'careers_link_label'    => 'See More',
			'careers_link_url'      => $page_urls['study'],
			'ready_heading'         => 'Ready to Move Forward?',
			'ready_text'            => "Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.",
			'ready_image'           => $img_cta_hall,
			'ready_btn_label'       => 'Enquire Now',
			'life_heading'          => 'Students Life at Aberdeen',
			'life_intro'            => 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!',
			'life_more_label'       => 'See More',
			'life_more_url'         => $page_urls['about-us'],
			'alumni_heading'        => 'Discover Our Alumni',
			'alumni_image'          => $img_alumni,
			'alumni_text_1'         => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
			'alumni_text_2'         => "Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
			'alumni_link_label'     => 'See More',
			'alumni_link_url'       => $page_urls['alumni'],
			'news_heading'          => 'Latest News',
			'inspired_heading'      => 'Feeling Inspired?',
			'inspired_text'         => "Connect with Aberdeen's global network. From Mumbai to Madrid, our alumni are leaders in their fields, ready to support your journey.",
			'inspired_image'        => $img_cta_hall,
			'inspired_btn_label'    => 'Apply Now',
		);

		foreach ( $home_meta as $meta_key => $meta_val ) {
			aberdeen_seed_set_meta( $home_id, $meta_key, $meta_val );
		}
	}

	// 4. Create Navigation Menus.
	aberdeen_seed_menu(
		'Primary Menu',
		'primary',
		array(
			array( 'title' => 'Study', 'url' => $page_urls['study'] ),
			array( 'title' => 'Admission', 'url' => $page_urls['admission'] ),
			array( 'title' => 'About Us', 'url' => $page_urls['about-us'] ),
			array( 'title' => 'Alumni', 'url' => $page_urls['alumni'] ),
			array( 'title' => 'Contact Us', 'url' => $page_urls['contact-us'] ),
		)
	);

	aberdeen_seed_menu(
		'Footer Menu',
		'footer',
		array(
			array( 'title' => 'Contact Us', 'url' => $page_urls['contact-us'] ),
			array( 'title' => 'Student Policies', 'url' => $page_urls['student-policies'] ),
		)
	);

	aberdeen_seed_menu(
		'Legal Menu',
		'legal',
		array(
			array( 'title' => 'Privacy', 'url' => $page_urls['privacy-policy'] ),
			array( 'title' => 'Accessibility', 'url' => $page_urls['accessibility'] ),
			array( 'title' => 'Cookies', 'url' => $page_urls['cookies'] ),
		)
	);

	// 5. Seed Hero Slides (3 slides).
	$slides = array(
		array(
			'key'     => 'slide_1',
			'title'   => 'Join the University of Aberdeen in India',
			'excerpt' => 'Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world',
			'img'     => $img_hero,
			'url'     => '#programmes',
		),
		array(
			'key'     => 'slide_2',
			'title'   => 'Shape Tomorrow at Our Mumbai Campus',
			'excerpt' => 'Explore world-class UK undergraduate and postgraduate programmes designed to empower future global leaders in India.',
			'img'     => $img_discover,
			'url'     => '#discover',
		),
		array(
			'key'     => 'slide_3',
			'title'   => 'Research Excellence Without Borders',
			'excerpt' => "Join an interdisciplinary academic community connecting Scottish heritage with Mumbai's vibrant innovation ecosystem.",
			'img'     => $img_arches,
			'url'     => '#why-choose',
		),
	);

	foreach ( $slides as $index => $slide ) {
		$sid = aberdeen_seed_upsert_post(
			$slide['key'],
			array(
				'post_type'    => 'aberdeen_slide',
				'post_status'  => 'publish',
				'post_title'   => $slide['title'],
				'post_excerpt' => $slide['excerpt'],
				'menu_order'   => $index + 1,
			)
		);
		if ( $sid ) {
			if ( $slide['img'] && ! has_post_thumbnail( $sid ) ) {
				set_post_thumbnail( $sid, $slide['img'] );
			}
			aberdeen_seed_set_meta( $sid, 'card_link_url', $slide['url'] );
		}
	}

	// 6. Seed Stats (3 cards).
	$stats = array(
		array(
			'key'     => 'stat_1',
			'title'   => 'Top 20',
			'excerpt' => 'Ranked among the best global universities.',
			'img'     => $img_arches,
		),
		array(
			'key'     => 'stat_2',
			'title'   => 'Top 10',
			'excerpt' => 'Globally for graduate employability.',
			'img'     => $img_arches,
		),
		array(
			'key'     => 'stat_3',
			'title'   => '95%',
			'excerpt' => 'Of graduates are employed or in further study 15 months after graduation.',
			'img'     => $img_arches,
		),
	);

	foreach ( $stats as $index => $stat ) {
		$stid = aberdeen_seed_upsert_post(
			$stat['key'],
			array(
				'post_type'    => 'aberdeen_stat',
				'post_status'  => 'publish',
				'post_title'   => $stat['title'],
				'post_excerpt' => $stat['excerpt'],
				'menu_order'   => $index + 1,
			)
		);
		if ( $stid && $stat['img'] && ! has_post_thumbnail( $stid ) ) {
			set_post_thumbnail( $stid, $stat['img'] );
		}
	}

	// 7. Seed Why Choose cards (6 cards).
	for ( $i = 1; $i <= 6; $i++ ) {
		$wid = aberdeen_seed_upsert_post(
			'why_' . $i,
			array(
				'post_type'    => 'aberdeen_why',
				'post_status'  => 'publish',
				'post_title'   => 'UK Degree in India',
				'post_excerpt' => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.",
				'menu_order'   => $i,
			)
		);
		if ( $wid ) {
			if ( $img_lab && ! has_post_thumbnail( $wid ) ) {
				set_post_thumbnail( $wid, $img_lab );
			}
			aberdeen_seed_set_meta( $wid, 'card_link_url', $page_urls['study'] );
		}
	}

	// 8. Seed Programmes (2 cards).
	$programmes = array(
		array(
			'key'   => 'programme_ug',
			'title' => 'Undergraduate Programmes',
			'img'   => $img_undergrad,
			'url'   => $page_urls['study'],
		),
		array(
			'key'   => 'programme_pg',
			'title' => 'Postgraduate Programmes',
			'img'   => $img_postgrad,
			'url'   => $page_urls['study'],
		),
	);

	foreach ( $programmes as $index => $prog ) {
		$pid = aberdeen_seed_upsert_post(
			$prog['key'],
			array(
				'post_type'    => 'aberdeen_programme',
				'post_status'  => 'publish',
				'post_title'   => $prog['title'],
				'post_excerpt' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ante tortor.',
				'menu_order'   => $index + 1,
			)
		);
		if ( $pid ) {
			if ( $prog['img'] && ! has_post_thumbnail( $pid ) ) {
				set_post_thumbnail( $pid, $prog['img'] );
			}
			aberdeen_seed_set_meta( $pid, 'card_link_url', $prog['url'] );
			aberdeen_seed_set_meta( $pid, 'card_link_label', 'See More' );
		}
	}

	// 9. Seed Student Life cards (4 cards).
	$life_items = array(
		array( 'key' => 'life_1', 'img' => $img_arches ),
		array( 'key' => 'life_2', 'img' => $img_lab ),
		array( 'key' => 'life_3', 'img' => $img_cta_hall ),
		array( 'key' => 'life_4', 'img' => $img_postgrad ),
	);

	foreach ( $life_items as $index => $life ) {
		$lid = aberdeen_seed_upsert_post(
			$life['key'],
			array(
				'post_type'    => 'aberdeen_life',
				'post_status'  => 'publish',
				'post_title'   => 'Global Scholars Program',
				'post_excerpt' => 'The Global Scholars Program supports students through financial aid, mentorship, and a global alumni network.',
				'menu_order'   => $index + 1,
			)
		);
		if ( $lid && $life['img'] && ! has_post_thumbnail( $lid ) ) {
			set_post_thumbnail( $lid, $life['img'] );
		}
	}

	// 10. Seed 5 News Posts (1 featured/sticky + 4 list items).
	$news_posts = array(
		array(
			'key'     => 'news_1',
			'title'   => 'New Global Scholars Program',
			'excerpt' => 'Announcing the New Global Scholars Program, designed to empower students on their academic paths. This prestigious program emphasizes the importance of global citizenship and offers generous financial assistance, personalized mentorship, and a vibrant community of accomplished alumni.',
			'content' => 'Announcing the New Global Scholars Program, designed to empower students on their academic paths. This prestigious program emphasizes the importance of global citizenship and offers generous financial assistance, personalized mentorship, and a vibrant community of accomplished alumni.',
			'img'     => $img_news_main,
			'date'    => '2026-12-10 10:00:00',
			'sticky'  => true,
		),
		array(
			'key'     => 'news_2',
			'title'   => 'University of Toronto launches new research initiative focused on sustainable energy solutions',
			'excerpt' => 'Cross-institutional collaboration explores scalable clean energy technologies and sustainable campus infrastructure.',
			'content' => 'Cross-institutional collaboration explores scalable clean energy technologies and sustainable campus infrastructure.',
			'img'     => $img_news_1,
			'date'    => '2026-12-09 10:00:00',
			'sticky'  => false,
		),
		array(
			'key'     => 'news_3',
			'title'   => 'Harvard University celebrates the completion of a state-of-the-art science building',
			'excerpt' => 'New interdisciplinary laboratories bring together engineering, biology, and data science researchers.',
			'content' => 'New interdisciplinary laboratories bring together engineering, biology, and data science researchers.',
			'img'     => $img_news_2,
			'date'    => '2026-12-08 10:00:00',
			'sticky'  => false,
		),
		array(
			'key'     => 'news_4',
			'title'   => 'Stanford researchers publish groundbreaking study on artificial intelligence ethics',
			'excerpt' => 'New framework guides transparent, accountable deployment of machine learning in education and public policy.',
			'content' => 'New framework guides transparent, accountable deployment of machine learning in education and public policy.',
			'img'     => $img_news_3,
			'date'    => '2026-12-07 10:00:00',
			'sticky'  => false,
		),
		array(
			'key'     => 'news_5',
			'title'   => 'MIT announces partnership with local industries to enhance student internship programs',
			'excerpt' => 'Industry-integrated placements give students hands-on research and commercial project experience.',
			'content' => 'Industry-integrated placements give students hands-on research and commercial project experience.',
			'img'     => $img_news_4,
			'date'    => '2026-12-06 10:00:00',
			'sticky'  => false,
		),
	);

	foreach ( $news_posts as $news ) {
		$nid = aberdeen_seed_upsert_post(
			$news['key'],
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $news['title'],
				'post_excerpt' => $news['excerpt'],
				'post_content' => $news['content'],
				'post_date'    => $news['date'],
			)
		);
		if ( $nid ) {
			if ( $news['img'] && ! has_post_thumbnail( $nid ) ) {
				set_post_thumbnail( $nid, $news['img'] );
			}
			if ( $news['sticky'] && ! is_sticky( $nid ) ) {
				stick_post( $nid );
			}
		}
	}

	update_option( 'aberdeen_seeded_v1', 1 );
	delete_transient( 'aberdeen_seeding_lock' );
}
add_action( 'after_switch_theme', 'aberdeen_run_seed' );

/**
 * Ensure initial seed runs if the theme is already active without switching via admin UI.
 */
function aberdeen_maybe_seed_once() {
	if ( ! get_option( 'aberdeen_seeded_v1' ) ) {
		aberdeen_run_seed();
	}
}
add_action( 'init', 'aberdeen_maybe_seed_once', 99 );

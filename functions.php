<?php
/**
 * Aberdeen theme bootstrap and module loader.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ABERDEEN_VERSION', '1.0.0' );
define( 'ABERDEEN_DIR', get_template_directory() );
define( 'ABERDEEN_URI', get_template_directory_uri() );

$aberdeen_includes = array(
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/post-types.php',
	'/inc/fields.php',
	'/inc/customizer.php',
	'/inc/images.php',
	'/inc/form.php',
	'/inc/seed.php',
);

foreach ( $aberdeen_includes as $aberdeen_file ) {
	$aberdeen_path = ABERDEEN_DIR . $aberdeen_file;
	if ( file_exists( $aberdeen_path ) ) {
		require_once $aberdeen_path;
	}
}

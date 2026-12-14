<?php
/**
 * Tema Dra. Ana Carolina Mamede.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ACM_VERSION', '1.0.0' );
define( 'ACM_DIR', get_template_directory() );
define( 'ACM_URI', get_template_directory_uri() );

require ACM_DIR . '/inc/helpers.php';
require ACM_DIR . '/inc/setup.php';
require ACM_DIR . '/inc/customizer.php';
require ACM_DIR . '/inc/static-pages.php';
require ACM_DIR . '/inc/seo.php';
require ACM_DIR . '/inc/blog.php';
require ACM_DIR . '/inc/leads.php';
require ACM_DIR . '/inc/starter.php';

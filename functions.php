<?php
/**
 * Theme bootstrap.
 *
 * @package WPEnterpriseTheme
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WP_ENTERPRISE_THEME_VERSION', '1.0.0' );
define( 'WP_ENTERPRISE_THEME_DIR', get_template_directory() );
define( 'WP_ENTERPRISE_THEME_URI', get_template_directory_uri() );

$autoloader = WP_ENTERPRISE_THEME_DIR . '/vendor/autoload.php';

if ( file_exists( $autoloader ) ) {
	require_once $autoloader;
} else {
	require_once WP_ENTERPRISE_THEME_DIR . '/src/autoload.php';
}

require_once WP_ENTERPRISE_THEME_DIR . '/src/helpers.php';

( new WPEnterpriseTheme\App() )->boot();

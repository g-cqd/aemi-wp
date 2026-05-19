<?php
/**
 * Plugin Name:       Aemi Companion
 * Plugin URI:        https://github.com/aemi-dev/aemi-wp
 * Description:       Companion plugin for the Aemi theme: SEO meta tags, Open Graph, Twitter Card, Analytics, and custom header/footer scripts.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.2
 * Author:            Guillaume COQUARD
 * Author URI:        https://aemi.dev/
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       aemi-companion
 * Domain Path:       /languages
 *
 * @package AemiCompanion
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( version_compare( PHP_VERSION, '8.2', '<' ) ) {
	return;
}

if ( defined( 'AEMI_COMPANION_FILE' ) ) {
	return;
}

define( 'AEMI_COMPANION_FILE', __FILE__ );
define( 'AEMI_COMPANION_DIR', __DIR__ );
define( 'AEMI_COMPANION_URL', plugin_dir_url( __FILE__ ) );
define( 'AEMI_COMPANION_VERSION', '1.0.0' );

$aemi_companion_autoload = __DIR__ . '/vendor/autoload.php';

if ( is_readable( $aemi_companion_autoload ) ) {
	require_once $aemi_companion_autoload;
} else {
	// Fallback PSR-4 autoloader so the plugin works without `composer install`
	// (e.g. when installed from the WP.org directory ZIP).
	spl_autoload_register(
		static function ( string $class ): void {
			$prefix = 'AemiCompanion\\';
			if ( strncmp( $class, $prefix, strlen( $prefix ) ) !== 0 ) {
				return;
			}
			$relative = substr( $class, strlen( $prefix ) );
			$file     = __DIR__ . '/src/' . str_replace( '\\', '/', $relative ) . '.php';
			if ( is_readable( $file ) ) {
				require_once $file;
			}
		}
	);
}

\AemiCompanion\Plugin::instance()->boot();

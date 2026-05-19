<?php
/**
 * PHPUnit test bootstrap.
 *
 * Loads Composer's autoloader and the small subset of theme helpers under
 * test. WordPress globals are mocked by Brain\Monkey at the start of every
 * test case via the base class.
 */

declare(strict_types=1);

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

if ( ! defined( 'AEMI_THEME_VERSION' ) ) {
	define( 'AEMI_THEME_VERSION', '3.0.0-dev' );
}

if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

// Helpers under test. Each file declares functions guarded by
// `function_exists` so re-includes are safe.
require_once dirname( __DIR__ ) . '/src/inc/functions/extra.php';

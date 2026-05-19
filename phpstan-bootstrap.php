<?php
/**
 * PHPStan bootstrap — defines theme-specific constants and globals so static
 * analysis matches runtime behavior. This file is loaded before analysis.
 *
 * Do NOT add runtime logic here. Constants and stub declarations only.
 */

if ( ! defined( 'AEMI_THEME_VERSION' ) ) {
    define( 'AEMI_THEME_VERSION', '3.0.0-dev' );
}

if ( ! defined( 'WP_DEBUG' ) ) {
    define( 'WP_DEBUG', false );
}

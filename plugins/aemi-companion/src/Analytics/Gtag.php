<?php

declare(strict_types=1);

namespace AemiCompanion\Analytics;

use AemiCompanion\Support\CustomizerSection;

/**
 * Google Analytics 4 (gtag.js) integration.
 *
 * Migrated from `src/inc/functions/analytics.php` (`aemi_ga_script`).
 *
 * Changes vs. the theme version:
 *  - Drops the legacy `analytics.js` (UA) branch entirely (W7) — UA was
 *    retired in July 2023 and the CDN returns 410 Gone.
 *  - Escapes the GA measurement ID consistently (S-13).
 *  - Adds a `preconnect` resource hint to `https://www.googletagmanager.com`.
 *  - Validates the measurement ID against the well-known `G-XXXXXXXX` /
 *    `GT-XXXXXXX` / `UA-XXXXXXX-X` patterns before emitting any script.
 *
 * @package AemiCompanion
 */
final class Gtag implements \AemiCompanion\Feature {

	public const SETTING_ID   = 'aemi_ga_id';
	public const SETTING_TYPE = 'aemi_ga_type';

	public function register(): void {
		add_action( 'customize_register', array( $this, 'registerCustomizer' ) );
		add_filter( 'wp_resource_hints', array( $this, 'filterResourceHints' ), 10, 2 );
		add_action( 'wp_head', array( $this, 'renderScript' ), 5 );
	}

	public function registerCustomizer( \WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_setting(
			self::SETTING_ID,
			array(
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => array( self::class, 'sanitizeId' ),
			)
		);

		$wp_customize->add_control(
			self::SETTING_ID,
			array(
				'type'        => 'text',
				'section'     => CustomizerSection::SECTION_ANALYTICS,
				'label'       => __( 'Google Analytics Measurement ID', 'aemi-companion' ),
				'description' => __( 'Format: G-XXXXXXXX (GA4), GT-XXXXXXX, or UA-XXXXXXX-X.', 'aemi-companion' ),
			)
		);

		$wp_customize->add_setting(
			self::SETTING_TYPE,
			array(
				'default'           => 'none',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => array( self::class, 'sanitizeType' ),
			)
		);

		$wp_customize->add_control(
			self::SETTING_TYPE,
			array(
				'type'        => 'select',
				'section'     => CustomizerSection::SECTION_ANALYTICS,
				'label'       => __( 'Enable Google Analytics', 'aemi-companion' ),
				'description' => __( 'Only gtag.js (GA4) is supported. Legacy analytics.js (UA) was retired by Google in 2023.', 'aemi-companion' ),
				'choices'     => array(
					'none' => __( 'Disabled', 'aemi-companion' ),
					'gtag' => __( 'Enabled (gtag.js)', 'aemi-companion' ),
				),
			)
		);
	}

	public static function sanitizeId( mixed $value ): string {
		$value = is_string( $value ) ? trim( $value ) : '';
		// GA4: G-XXXXXXXX. Server-side GTAG: GT-XXXXXXX. Legacy UA: UA-XXXXXXX-X.
		if ( $value === '' || preg_match( '/^(G|GT|UA)-[A-Z0-9-]+$/i', $value ) !== 1 ) {
			return '';
		}
		return $value;
	}

	public static function sanitizeType( mixed $value ): string {
		$value = is_string( $value ) ? $value : 'none';
		return in_array( $value, array( 'none', 'gtag' ), true ) ? $value : 'none';
	}

	/**
	 * @param array<int, string> $urls
	 */
	public function filterResourceHints( array $urls, string $relation_type ): array {
		if ( $relation_type !== 'preconnect' || ! $this->shouldRender() ) {
			return $urls;
		}

		$urls[] = 'https://www.googletagmanager.com';
		return $urls;
	}

	public function renderScript(): void {
		if ( ! $this->shouldRender() ) {
			return;
		}

		$ga_id = (string) get_theme_mod( self::SETTING_ID, '' );
		$ga_id = self::sanitizeId( $ga_id );

		if ( $ga_id === '' ) {
			return;
		}

		$loader_src = esc_url( add_query_arg( 'id', $ga_id, 'https://www.googletagmanager.com/gtag/js' ) );

		// Inline tag is intentional: we need a synchronous tag with `async`
		// attribute in <head> so consent-managed analytics behaves predictably.
		// `wp_enqueue_script` cannot express `async` independent of a strategy.
		// phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- intentional async tag in head, see comment above.
		printf(
			'<script async src="%1$s"></script>' . "\n",
			esc_url( $loader_src )
		);

		$inline = sprintf(
			"window.dataLayer = window.dataLayer || [];\nfunction gtag(){dataLayer.push(arguments);}\ngtag('js', new Date());\ngtag('config', %s);",
			wp_json_encode( $ga_id )
		);

		// S-13/14: emit safely; wp_json_encode produces a JS-safe literal.
		printf( "<script>%s</script>\n", $inline ); // phpcs:ignore WordPress.Security.EscapeOutput
	}

	private function shouldRender(): bool {
		$type  = (string) get_theme_mod( self::SETTING_TYPE, 'none' );
		$ga_id = self::sanitizeId( (string) get_theme_mod( self::SETTING_ID, '' ) );
		return $type === 'gtag' && $ga_id !== '';
	}
}

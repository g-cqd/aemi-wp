<?php

declare(strict_types=1);

namespace AemiCompanion\CustomScripts;

use AemiCompanion\Support\CustomizerSection;

/**
 * Custom header / footer scripts Customizer feature.
 *
 * Migrated from `src/inc/functions/scripts.php` (`aemi_header_script` /
 * `aemi_footer_script`) and `src/inc/customizer/sanitizer.php`
 * (`aemi_raw_js_code`).
 *
 * Hardening applied here (P1a S-01 / S-02 / S-03):
 *
 *  - The fake no-op `aemi_raw_js_code` sanitizer is replaced with a
 *    capability-aware sanitizer. Users with the `unfiltered_html`
 *    capability can save raw JS bodies. Everyone else gets `wp_kses_post`
 *    applied to the input.
 *  - At output, the script is emitted via `wp_add_inline_script` on a
 *    registered handle (`aemi-companion-header-script` /
 *    `aemi-companion-footer-script`) so WP's script-strategy pipeline
 *    can pick it up.
 *  - `wp_print_inline_script_tag` handles the actual emission (WP 5.7+),
 *    which sets a sensible `type` and lets CSP plugins add a nonce.
 *  - Empty strings short-circuit before any script handle is registered.
 *
 * @package AemiCompanion
 */
final class HeaderFooterScripts implements \AemiCompanion\Feature {

	public const SETTING_HEADER = 'aemi_header_js_code';
	public const SETTING_FOOTER = 'aemi_footer_js_code';

	public const HANDLE_HEADER = 'aemi-companion-header-script';
	public const HANDLE_FOOTER = 'aemi-companion-footer-script';

	public function register(): void {
		add_action( 'customize_register', array( $this, 'registerCustomizer' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueueScripts' ) );
	}

	public function registerCustomizer( \WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_setting(
			self::SETTING_HEADER,
			array(
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => array( self::class, 'sanitizeJsBody' ),
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			self::SETTING_HEADER,
			array(
				'type'        => 'textarea',
				'section'     => CustomizerSection::SECTION_SCRIPTS,
				'label'       => __( 'Header JS', 'aemi-companion' ),
				'description' => __( 'Injected just before </head>. No <script> wrapper needed. Saved unfiltered only for users with the unfiltered_html capability.', 'aemi-companion' ),
			)
		);

		$wp_customize->add_setting(
			self::SETTING_FOOTER,
			array(
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => array( self::class, 'sanitizeJsBody' ),
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			self::SETTING_FOOTER,
			array(
				'type'        => 'textarea',
				'section'     => CustomizerSection::SECTION_SCRIPTS,
				'label'       => __( 'Footer JS', 'aemi-companion' ),
				'description' => __( 'Injected just before </body>. No <script> wrapper needed. Saved unfiltered only for users with the unfiltered_html capability.', 'aemi-companion' ),
			)
		);
	}

	/**
	 * Capability-aware sanitizer.
	 *
	 * If the current user can `unfiltered_html`, the input is stored verbatim
	 * (it is, after all, a script body that the user explicitly authored).
	 * Otherwise the input is passed through `wp_kses_post`, which strips
	 * `<script>` tags and dangerous attributes.
	 */
	public static function sanitizeJsBody( mixed $value ): string {
		$value = is_string( $value ) ? $value : '';
		if ( $value === '' ) {
			return '';
		}
		if ( current_user_can( 'unfiltered_html' ) ) {
			return $value;
		}
		return wp_kses_post( $value );
	}

	public function enqueueScripts(): void {
		$header = (string) get_theme_mod( self::SETTING_HEADER, '' );
		$footer = (string) get_theme_mod( self::SETTING_FOOTER, '' );

		if ( $header !== '' ) {
			wp_register_script( self::HANDLE_HEADER, false, array(), AEMI_COMPANION_VERSION, false );
			wp_enqueue_script( self::HANDLE_HEADER );
			wp_add_inline_script( self::HANDLE_HEADER, $header, 'after' );
		}

		if ( $footer !== '' ) {
			wp_register_script( self::HANDLE_FOOTER, false, array(), AEMI_COMPANION_VERSION, true );
			wp_enqueue_script( self::HANDLE_FOOTER );
			wp_add_inline_script( self::HANDLE_FOOTER, $footer, 'after' );
		}
	}
}

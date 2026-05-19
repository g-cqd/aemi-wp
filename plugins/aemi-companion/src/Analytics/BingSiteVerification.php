<?php

declare(strict_types=1);

namespace AemiCompanion\Analytics;

use AemiCompanion\Support\CustomizerSection;

/**
 * Bing Webmaster Tools `msvalidate.01` site verification meta tag.
 *
 * Migrated from `src/inc/functions/analytics.php` (`aemi_bing_meta_tag`).
 *
 * P1a S-15: Bing accepts a GUID-style verification token. We validate
 * that the value matches the expected hexadecimal pattern before output.
 *
 * @package AemiCompanion
 */
final class BingSiteVerification implements \AemiCompanion\Feature {

	public const SETTING_ENABLED = 'aemi_bing_meta_tag';
	public const SETTING_CONTENT = 'aemi_bing_meta_tag_content';

	public function register(): void {
		add_action( 'customize_register', array( $this, 'registerCustomizer' ) );
		add_action( 'wp_head', array( $this, 'renderMeta' ), 5 );
	}

	public function registerCustomizer( \WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_setting(
			self::SETTING_ENABLED,
			array(
				'default'           => 0,
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => array( CustomizerSection::class, 'sanitizeCheckbox' ),
			)
		);

		$wp_customize->add_control(
			self::SETTING_ENABLED,
			array(
				'type'    => 'checkbox',
				'section' => CustomizerSection::SECTION_ANALYTICS,
				'label'   => __( 'Enable Bing Webmaster verification', 'aemi-companion' ),
			)
		);

		$wp_customize->add_setting(
			self::SETTING_CONTENT,
			array(
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => array( self::class, 'sanitizeContent' ),
			)
		);

		$wp_customize->add_control(
			self::SETTING_CONTENT,
			array(
				'type'        => 'text',
				'section'     => CustomizerSection::SECTION_ANALYTICS,
				'label'       => __( 'Bing Verification Token', 'aemi-companion' ),
				'description' => __( 'The hexadecimal token Bing provides for site ownership verification.', 'aemi-companion' ),
			)
		);
	}

	public static function sanitizeContent( mixed $value ): string {
		$value = is_string( $value ) ? trim( $value ) : '';
		// Bing tokens are hexadecimal (typically 32 chars). Be permissive
		// on length, strict on alphabet.
		if ( $value === '' || preg_match( '/^[A-F0-9]{16,64}$/i', $value ) !== 1 ) {
			return '';
		}
		return strtoupper( $value );
	}

	public function renderMeta(): void {
		if ( (int) get_theme_mod( self::SETTING_ENABLED, 0 ) !== 1 ) {
			return;
		}

		$content = self::sanitizeContent( (string) get_theme_mod( self::SETTING_CONTENT, '' ) );
		if ( $content === '' ) {
			return;
		}

		printf(
			'<meta name="msvalidate.01" content="%s">' . "\n",
			esc_attr( $content )
		);
	}
}

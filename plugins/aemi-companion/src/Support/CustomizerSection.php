<?php

declare(strict_types=1);

namespace AemiCompanion\Support;

/**
 * Helper that owns the standard Customizer sections shared across features.
 *
 * @package AemiCompanion
 */
final class CustomizerSection {

	public const PANEL_ID = 'aemi_companion';

	public const SECTION_SEO       = 'aemi_companion_seo';
	public const SECTION_ANALYTICS = 'aemi_companion_analytics';
	public const SECTION_SCRIPTS   = 'aemi_companion_scripts';

	/**
	 * Register the standard sections. Called once from Plugin::registerCustomizerPanel().
	 */
	public static function registerStandardSections( \WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_section(
			self::SECTION_SEO,
			array(
				'panel'    => self::PANEL_ID,
				'title'    => __( 'SEO', 'aemi-companion' ),
				'priority' => 10,
			)
		);

		$wp_customize->add_section(
			self::SECTION_ANALYTICS,
			array(
				'panel'    => self::PANEL_ID,
				'title'    => __( 'Analytics', 'aemi-companion' ),
				'priority' => 20,
			)
		);

		$wp_customize->add_section(
			self::SECTION_SCRIPTS,
			array(
				'panel'       => self::PANEL_ID,
				'title'       => __( 'Custom Scripts', 'aemi-companion' ),
				'priority'    => 30,
				'description' => __(
					'Custom JavaScript injection. Only users with the unfiltered_html capability can save script tags unfiltered; everyone else gets wp_kses_post applied.',
					'aemi-companion'
				),
			)
		);
	}

	/**
	 * Sanitize boolean checkbox values.
	 */
	public static function sanitizeCheckbox( mixed $input ): int {
		return ( $input === true || $input === 1 || $input === '1' ) ? 1 : 0;
	}
}

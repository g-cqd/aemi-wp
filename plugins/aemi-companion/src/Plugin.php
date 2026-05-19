<?php

declare(strict_types=1);

namespace AemiCompanion;

use AemiCompanion\Analytics\BingSiteVerification;
use AemiCompanion\Analytics\Gtag;
use AemiCompanion\CustomScripts\HeaderFooterScripts;
use AemiCompanion\SEO\MetaTags;
use AemiCompanion\SEO\OpenGraph;
use AemiCompanion\SEO\TwitterCard;
use AemiCompanion\Support\CustomizerSection;

/**
 * Bootstrap singleton for the Aemi Companion plugin.
 *
 * Each feature is encapsulated in its own class. The bootstrap wires
 * the hooks at `plugins_loaded` so themes have had a chance to register
 * their own hooks first.
 *
 * @package AemiCompanion
 */
final class Plugin {

	private static ?Plugin $instance = null;

	/** @var array<int, object> */
	private array $features = array();

	private bool $booted = false;

	private function __construct() {
	}

	public static function instance(): Plugin {
		if ( ! self::$instance instanceof self ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Wire WordPress hooks. Idempotent.
	 */
	public function boot(): void {
		if ( $this->booted ) {
			return;
		}
		$this->booted = true;

		add_action( 'plugins_loaded', array( $this, 'loadTextdomain' ) );
		add_action( 'customize_register', array( $this, 'registerCustomizerPanel' ), 5 );
		add_action( 'init', array( $this, 'registerFeatures' ) );

		// Signal to themes (and other plugins) that the companion is active.
		add_filter( 'aemi_companion_active', '__return_true' );
	}

	public function loadTextdomain(): void {
		load_plugin_textdomain(
			'aemi-companion',
			false,
			dirname( plugin_basename( AEMI_COMPANION_FILE ) ) . '/languages'
		);
	}

	public function registerCustomizerPanel( \WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_panel(
			'aemi_companion',
			array(
				'priority'    => 160,
				'capability'  => 'edit_theme_options',
				'title'       => __( 'Aemi Companion', 'aemi-companion' ),
				'description' => __( 'SEO, Open Graph, Twitter Card, Analytics, and custom scripts.', 'aemi-companion' ),
			)
		);

		// Standard sections used by the feature classes. Each section is owned
		// by the matching feature; the bootstrap only declares them so that
		// individual feature classes can attach controls to known IDs.
		CustomizerSection::registerStandardSections( $wp_customize );
	}

	public function registerFeatures(): void {
		$this->features = array(
			new MetaTags(),
			new OpenGraph(),
			new TwitterCard(),
			new Gtag(),
			new BingSiteVerification(),
			new HeaderFooterScripts(),
		);

		foreach ( $this->features as $feature ) {
			if ( method_exists( $feature, 'register' ) ) {
				$feature->register();
			}
		}
	}

	/**
	 * @return array<int, object>
	 */
	public function features(): array {
		return $this->features;
	}
}

<?php

declare(strict_types=1);

namespace AemiCompanion\SEO;

use AemiCompanion\Support\CustomizerSection;
use AemiCompanion\Support\PostMetabox;

/**
 * Twitter Card metabox + meta tag emission.
 *
 * Migrated from `src/inc/metaboxes/aemi-meta-twitter.php`.
 *
 * Hardened per P1a S-09 (wp_unslash, esc_url_raw for image URL, enum
 * allowlist for card type).
 *
 * @package AemiCompanion
 */
final class TwitterCard extends PostMetabox {

	public const SETTING_ENABLED = 'aemi_add_meta_twitter';
	public const SETTING_CARD    = 'aemi_meta_twitter_card';
	public const SETTING_SITE    = 'aemi_meta_twitter_site';
	public const SETTING_CREATOR = 'aemi_meta_twitter_creator';

	public function __construct() {
		$this->metaboxId   = 'aemi_meta_twitter';
		$this->nonceAction = 'aemi_meta_twitter_nonce';
		$this->nonceField  = 'aemi_meta_twitter_nonce';
	}

	public function register(): void {
		parent::register();

		add_action( 'customize_register', array( $this, 'registerCustomizer' ) );
		add_action( 'wp_head', array( $this, 'renderHead' ), 10 );
	}

	public function isEnabled(): bool {
		return (int) get_theme_mod( self::SETTING_ENABLED, 0 ) === 1;
	}

	private function isOgEnabled(): bool {
		return (int) get_theme_mod( OpenGraph::SETTING_ENABLED, 0 ) === 1;
	}

	public function metaboxTitle(): string {
		return __( 'Twitter Card', 'aemi-companion' );
	}

	public function registerCustomizer( \WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_setting(
			self::SETTING_ENABLED,
			array(
				'default'           => 0,
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => array( CustomizerSection::class, 'sanitizeCheckbox' ),
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			self::SETTING_ENABLED,
			array(
				'type'        => 'checkbox',
				'section'     => CustomizerSection::SECTION_SEO,
				'label'       => __( 'Enable Twitter Cards', 'aemi-companion' ),
				'description' => __( 'Adds per-post Twitter Card metadata to the site head.', 'aemi-companion' ),
			)
		);

		$wp_customize->add_setting(
			self::SETTING_CARD,
			array(
				'default'           => TwitterCardType::SUMMARY->value,
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => array( self::class, 'sanitizeCardChoice' ),
			)
		);

		$wp_customize->add_control(
			self::SETTING_CARD,
			array(
				'type'    => 'select',
				'section' => CustomizerSection::SECTION_SEO,
				'label'   => __( 'Default Twitter Card Type', 'aemi-companion' ),
				'choices' => array(
					TwitterCardType::SUMMARY->value => __( 'Summary', 'aemi-companion' ),
					TwitterCardType::SUMMARY_LARGE_IMAGE->value => __( 'Summary with Large Image', 'aemi-companion' ),
				),
			)
		);

		$wp_customize->add_setting(
			self::SETTING_SITE,
			array(
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			self::SETTING_SITE,
			array(
				'type'        => 'text',
				'section'     => CustomizerSection::SECTION_SEO,
				'label'       => __( 'Default Twitter Site Account', 'aemi-companion' ),
				'description' => __( 'Your @username (with the @).', 'aemi-companion' ),
			)
		);

		$wp_customize->add_setting(
			self::SETTING_CREATOR,
			array(
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			self::SETTING_CREATOR,
			array(
				'type'    => 'text',
				'section' => CustomizerSection::SECTION_SEO,
				'label'   => __( 'Default Twitter Creator Account', 'aemi-companion' ),
			)
		);
	}

	public static function sanitizeCardChoice( mixed $value ): string {
		$value = is_string( $value ) ? $value : '';
		return in_array( $value, TwitterCardType::values(), true )
			? $value
			: TwitterCardType::SUMMARY->value;
	}

	public function renderMetabox( \WP_Post $post ): void {
		$opt        = $this->collectData( $post );
		$og_enabled = $this->isOgEnabled();

		?>
		<fieldset>
			<label for="aemi_meta_twitter_card">
				<?php echo esc_html__( 'Twitter: Card Type', 'aemi-companion' ); ?>
				<select id="aemi_meta_twitter_card" name="aemi_meta_twitter_card">
					<?php foreach ( TwitterCardType::cases() as $type ) : ?>
						<option value="<?php echo esc_attr( $type->value ); ?>" <?php selected( $type->value, $opt['card'] ); ?>><?php echo esc_html( $this->cardLabel( $type ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</fieldset>
		<fieldset>
			<label for="aemi_meta_twitter_site">
				<?php echo esc_html__( 'Twitter: Site Account', 'aemi-companion' ); ?>
				<input type="text" id="aemi_meta_twitter_site" name="aemi_meta_twitter_site" value="<?php echo esc_attr( $opt['site'] ); ?>">
			</label>
		</fieldset>
		<fieldset>
			<label for="aemi_meta_twitter_creator">
				<?php echo esc_html__( 'Twitter: Creator Account', 'aemi-companion' ); ?>
				<input type="text" id="aemi_meta_twitter_creator" name="aemi_meta_twitter_creator" value="<?php echo esc_attr( $opt['creator'] ); ?>">
			</label>
		</fieldset>
		<?php if ( ! $og_enabled ) : ?>
			<fieldset>
				<label for="aemi_meta_twitter_title">
					<?php echo esc_html__( 'Twitter: Content Title', 'aemi-companion' ); ?>
					<input type="text" id="aemi_meta_twitter_title" name="aemi_meta_twitter_title" value="<?php echo esc_attr( $opt['title'] ); ?>">
				</label>
			</fieldset>
			<fieldset>
				<label for="aemi_meta_twitter_description">
					<?php echo esc_html__( 'Twitter: Content Description', 'aemi-companion' ); ?>
					<input type="text" id="aemi_meta_twitter_description" name="aemi_meta_twitter_description" value="<?php echo esc_attr( $opt['description'] ); ?>">
				</label>
			</fieldset>
			<fieldset>
				<label for="aemi_meta_twitter_image">
					<?php echo esc_html__( 'Twitter: Content Image', 'aemi-companion' ); ?>
					<input type="url" id="aemi_meta_twitter_image" name="aemi_meta_twitter_image" class="aemi_meta_twitter_image" value="<?php echo esc_url( $opt['image'] ); ?>" placeholder="https://example.com/image.jpg">
				</label>
			</fieldset>
		<?php endif; ?>
		<?php
	}

	/**
	 * @return array<string, array{type: string, allowed?: array<int|string, mixed>, default?: string}>
	 */
	protected function fields(): array {
		return array(
			'aemi_meta_twitter_card'        => array(
				'type'    => 'enum',
				'allowed' => TwitterCardType::values(),
				'default' => TwitterCardType::SUMMARY->value,
			),
			'aemi_meta_twitter_site'        => array( 'type' => 'text' ),
			'aemi_meta_twitter_creator'     => array( 'type' => 'text' ),
			'aemi_meta_twitter_title'       => array( 'type' => 'text' ),
			'aemi_meta_twitter_description' => array( 'type' => 'text' ),
			'aemi_meta_twitter_image'       => array( 'type' => 'url' ),
		);
	}

	private function cardLabel( TwitterCardType $type ): string {
		return match ( $type ) {
			TwitterCardType::SUMMARY             => __( 'Summary', 'aemi-companion' ),
			TwitterCardType::SUMMARY_LARGE_IMAGE => __( 'Summary with Large Image', 'aemi-companion' ),
		};
	}

	public function renderHead(): void {
		if ( ! $this->isEnabled() ) {
			return;
		}

		$data = $this->collectData( get_post() );

		$tags = array(
			'twitter:card'    => $data['card'],
			'twitter:site'    => $data['site'],
			'twitter:creator' => $data['creator'],
		);

		if ( ! $this->isOgEnabled() ) {
			$tags['twitter:title']       = $data['title'];
			$tags['twitter:description'] = $data['description'];
			$tags['twitter:image']       = $data['image'];
		}

		foreach ( $tags as $name => $content ) {
			if ( $content === '' ) {
				continue;
			}
			if ( $name === 'twitter:image' ) {
				printf(
					'<meta name="%1$s" content="%2$s">' . "\n",
					esc_attr( $name ),
					esc_url( $content )
				);
				continue;
			}
			printf(
				'<meta name="%1$s" content="%2$s">' . "\n",
				esc_attr( $name ),
				esc_attr( $content )
			);
		}
	}

	/**
	 * @return array{card: string, site: string, creator: string, title: string, description: string, image: string}
	 */
	public function collectData( ?\WP_Post $post ): array {
		$data = array(
			'card'        => $this->fallback( $post, 'card', TwitterCardType::SUMMARY->value ),
			'site'        => $this->fallback( $post, 'site', '' ),
			'creator'     => $this->fallback( $post, 'creator', '' ),
			'title'       => '',
			'description' => '',
			'image'       => '',
		);

		if ( ! $this->isOgEnabled() && $post instanceof \WP_Post ) {
			$data['title']       = (string) get_post_meta( $post->ID, 'aemi_meta_twitter_title', true );
			$data['description'] = (string) get_post_meta( $post->ID, 'aemi_meta_twitter_description', true );
			$data['image']       = (string) get_post_meta( $post->ID, 'aemi_meta_twitter_image', true );

			if ( $data['title'] === '' ) {
				$data['title'] = (string) wp_get_document_title();
			}
		}

		if ( ! in_array( $data['card'], TwitterCardType::values(), true ) ) {
			$data['card'] = TwitterCardType::SUMMARY->value;
		}

		return $data;
	}

	private function fallback( ?\WP_Post $post, string $field, string $default ): string {
		$key = 'aemi_meta_twitter_' . $field;
		if ( $post instanceof \WP_Post ) {
			$meta = (string) get_post_meta( $post->ID, $key, true );
			if ( $meta !== '' ) {
				return $meta;
			}
		}
		$mod = (string) get_theme_mod( $key, '' );
		if ( $mod !== '' ) {
			return $mod;
		}
		return $default;
	}
}

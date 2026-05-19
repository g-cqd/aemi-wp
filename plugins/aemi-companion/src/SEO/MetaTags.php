<?php

declare(strict_types=1);

namespace AemiCompanion\SEO;

use AemiCompanion\Support\CustomizerSection;
use AemiCompanion\Support\PostMetabox;

/**
 * SEO Meta Tags feature: Description / Author / Keywords.
 *
 * Migrated from `src/inc/metaboxes/aemi-meta-tags.php` in the Aemi theme.
 * Hardened per P1a S-10: wp_unslash, sanitize_textarea_field for the textarea
 * fields, output escapes at boundary.
 *
 * @package AemiCompanion
 */
final class MetaTags extends PostMetabox {

	public const SETTING_ENABLED = 'aemi_add_meta_tags';

	public function __construct() {
		$this->metaboxId   = 'aemi_meta_tags';
		$this->nonceAction = 'aemi_meta_tags_nonce';
		$this->nonceField  = 'aemi_meta_tags_nonce';
	}

	public function register(): void {
		parent::register();

		add_action( 'customize_register', array( $this, 'registerCustomizer' ) );
		add_action( 'wp_head', array( $this, 'renderHead' ), 10 );
	}

	public function isEnabled(): bool {
		return (int) get_theme_mod( self::SETTING_ENABLED, 0 ) === 1;
	}

	public function metaboxTitle(): string {
		return __( 'Meta Tags', 'aemi-companion' );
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
				'label'       => __( 'Enable per-post Meta Tags', 'aemi-companion' ),
				'description' => __( 'Adds per-post Author / Description / Keywords meta-tag fields.', 'aemi-companion' ),
			)
		);
	}

	public function renderMetabox( \WP_Post $post ): void {
		$opt = $this->collectData( $post );
		?>
		<fieldset>
			<label for="aemi_meta_author">
				<?php echo esc_html__( 'Meta Tag: Author', 'aemi-companion' ); ?>
				<input type="text" id="aemi_meta_author" name="aemi_meta_author" value="<?php echo esc_attr( $opt['author'] ); ?>">
			</label>
		</fieldset>
		<fieldset>
			<label for="aemi_meta_description">
				<?php echo esc_html__( 'Meta Tag: Description', 'aemi-companion' ); ?>
				<textarea id="aemi_meta_description" name="aemi_meta_description"><?php echo esc_textarea( $opt['description'] ); ?></textarea>
			</label>
		</fieldset>
		<fieldset>
			<label for="aemi_meta_keywords">
				<?php echo esc_html__( 'Meta Tag: Keywords', 'aemi-companion' ); ?>
				<textarea id="aemi_meta_keywords" name="aemi_meta_keywords"><?php echo esc_textarea( $opt['keywords'] ); ?></textarea>
			</label>
		</fieldset>
		<?php
	}

	/**
	 * @return array<string, array{type: string, allowed?: array<int|string, mixed>, default?: string}>
	 */
	protected function fields(): array {
		return array(
			'aemi_meta_author'      => array( 'type' => 'text' ),
			'aemi_meta_description' => array( 'type' => 'textarea' ),
			'aemi_meta_keywords'    => array( 'type' => 'textarea' ),
		);
	}

	public function renderHead(): void {
		if ( ! $this->isEnabled() ) {
			return;
		}

		$post = get_post();
		$data = $this->collectData( $post );
		$tags = array(
			'author'      => $data['author'],
			'description' => $data['description'],
			'keywords'    => $data['keywords'],
		);

		foreach ( $tags as $name => $content ) {
			if ( $content === '' ) {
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
	 * @return array{author: string, description: string, keywords: string}
	 */
	public function collectData( ?\WP_Post $post ): array {
		$data = array(
			'author'      => '',
			'description' => '',
			'keywords'    => '',
		);

		if ( $post instanceof \WP_Post ) {
			$data['author']      = (string) get_post_meta( $post->ID, 'aemi_meta_author', true );
			$data['description'] = (string) get_post_meta( $post->ID, 'aemi_meta_description', true );
			$data['keywords']    = (string) get_post_meta( $post->ID, 'aemi_meta_keywords', true );
		}

		if ( $data['author'] === '' ) {
			$author = get_the_author();
			if ( is_string( $author ) ) {
				$data['author'] = $author;
			}
		}

		if ( $data['description'] === '' ) {
			$data['description'] = $this->fallbackDescription( $post );
		}

		return $data;
	}

	private function fallbackDescription( ?\WP_Post $post ): string {
		// Prefer a theme-provided helper if present (Aemi theme exposes one).
		if ( function_exists( 'aemi_get_meta_desc' ) ) {
			$desc = \aemi_get_meta_desc( $post );
			if ( is_string( $desc ) && $desc !== '' ) {
				return $desc;
			}
		}

		$site_desc = (string) get_theme_mod( 'aemi_site_description', '' );
		if ( $site_desc !== '' ) {
			return $site_desc;
		}

		$tagline = (string) get_bloginfo( 'description' );
		if ( $tagline !== '' ) {
			return $tagline;
		}

		return '';
	}
}

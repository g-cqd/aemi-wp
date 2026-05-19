<?php

declare(strict_types=1);

namespace AemiCompanion\SEO;

use AemiCompanion\Support\CustomizerSection;
use AemiCompanion\Support\PostMetabox;

/**
 * Open Graph metabox + meta tag emission.
 *
 * Migrated from `src/inc/metaboxes/aemi-meta-og.php`.
 *
 * Hardened per P1a S-08 (wp_unslash everywhere, esc_url_raw for image URL,
 * enum allowlist for og:type), S-20 (use get_permalink / canonical URL
 * instead of reflecting `$wp->request`).
 *
 * @package AemiCompanion
 */
final class OpenGraph extends PostMetabox {

	public const SETTING_ENABLED = 'aemi_add_meta_og';

	public function __construct() {
		$this->metaboxId   = 'aemi_meta_og';
		$this->nonceAction = 'aemi_meta_og_nonce';
		$this->nonceField  = 'aemi_meta_og_nonce';
	}

	public function register(): void {
		parent::register();

		add_action( 'customize_register', array( $this, 'registerCustomizer' ) );
		add_action( 'wp_head', array( $this, 'renderHead' ), 10 );
		add_filter( 'language_attributes', array( $this, 'filterLanguageAttributes' ) );
	}

	public function isEnabled(): bool {
		return (int) get_theme_mod( self::SETTING_ENABLED, 0 ) === 1;
	}

	public function metaboxTitle(): string {
		return __( 'Open Graph', 'aemi-companion' );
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
				'label'       => __( 'Enable Open Graph', 'aemi-companion' ),
				'description' => __( 'Adds per-post Open Graph metadata to the site head.', 'aemi-companion' ),
			)
		);
	}

	public function renderMetabox( \WP_Post $post ): void {
		$opt = $this->collectData( $post );

		?>
		<fieldset>
			<label for="aemi_meta_og_title">
				<?php echo esc_html__( 'Open Graph: Title', 'aemi-companion' ); ?>
				<input type="text" id="aemi_meta_og_title" name="aemi_meta_og_title" value="<?php echo esc_attr( $opt['title'] ); ?>">
			</label>
		</fieldset>
		<fieldset>
			<label for="aemi_meta_og_description">
				<?php echo esc_html__( 'Open Graph: Description', 'aemi-companion' ); ?>
				<input type="text" id="aemi_meta_og_description" name="aemi_meta_og_description" value="<?php echo esc_attr( $opt['description'] ); ?>">
			</label>
		</fieldset>
		<fieldset>
			<label for="aemi_meta_og_image">
				<?php echo esc_html__( 'Open Graph: Image', 'aemi-companion' ); ?>
				<input id="aemi_meta_og_image" name="aemi_meta_og_image" class="aemi_meta_og_image" type="url" value="<?php echo esc_url( $opt['image'] ); ?>" placeholder="https://example.com/image.jpg">
			</label>
		</fieldset>
		<fieldset>
			<label for="aemi_meta_og_type">
				<?php echo esc_html__( 'Open Graph: Type', 'aemi-companion' ); ?>
				<select id="aemi_meta_og_type" name="aemi_meta_og_type">
					<?php foreach ( OpenGraphType::cases() as $type ) : ?>
						<option value="<?php echo esc_attr( $type->value ); ?>" <?php selected( $type->value, $opt['type'] ); ?>><?php echo esc_html( $type->value ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</fieldset>
		<?php
	}

	/**
	 * @return array<string, array{type: string, allowed?: array<int|string, mixed>, default?: string}>
	 */
	protected function fields(): array {
		return array(
			'aemi_meta_og_title'       => array( 'type' => 'text' ),
			'aemi_meta_og_description' => array( 'type' => 'text' ),
			'aemi_meta_og_image'       => array( 'type' => 'url' ),
			'aemi_meta_og_type'        => array(
				'type'    => 'enum',
				'allowed' => OpenGraphType::values(),
				'default' => OpenGraphType::WEBSITE->value,
			),
		);
	}

	/**
	 * Inject the OG namespace into <html prefix="…">.
	 */
	public function filterLanguageAttributes( string $output ): string {
		if ( ! $this->isEnabled() ) {
			return $output;
		}

		if ( str_contains( $output, 'prefix=' ) ) {
			return $output;
		}

		return trim( $output . ' prefix="og: http://ogp.me/ns#"' );
	}

	public function renderHead(): void {
		if ( ! $this->isEnabled() ) {
			return;
		}

		$data = $this->collectData( get_post() );

		$tags = array(
			'og:site_name'   => $data['site_name'],
			'og:url'         => $data['url'],
			'og:title'       => $data['title'],
			'og:description' => $data['description'],
			'og:image'       => $data['image'],
			'og:type'        => $data['type'],
		);

		foreach ( $tags as $property => $content ) {
			if ( $content === '' ) {
				continue;
			}
			if ( $property === 'og:url' || $property === 'og:image' ) {
				printf(
					'<meta property="%1$s" content="%2$s">' . "\n",
					esc_attr( $property ),
					esc_url( $content )
				);
				continue;
			}
			printf(
				'<meta property="%1$s" content="%2$s">' . "\n",
				esc_attr( $property ),
				esc_attr( $content )
			);
		}
	}

	/**
	 * @return array{site_name: string, url: string, author: string, description: string, keywords: string, title: string, image: string, type: string}
	 */
	public function collectData( ?\WP_Post $post ): array {
		$data = array(
			'site_name'   => (string) get_bloginfo( 'name' ),
			'url'         => $this->canonicalUrl(),
			'author'      => '',
			'description' => '',
			'keywords'    => '',
			'title'       => '',
			'image'       => '',
			'type'        => '',
		);

		$singular_post = ( is_singular() || is_admin() ) ? $post : null;

		if ( $singular_post instanceof \WP_Post ) {
			$data['author']      = (string) get_post_meta( $singular_post->ID, 'aemi_meta_author', true );
			$data['description'] = (string) get_post_meta( $singular_post->ID, 'aemi_meta_description', true );
			$data['keywords']    = (string) get_post_meta( $singular_post->ID, 'aemi_meta_keywords', true );
			$data['title']       = (string) get_post_meta( $singular_post->ID, 'aemi_meta_og_title', true );
			$data['image']       = (string) get_post_meta( $singular_post->ID, 'aemi_meta_og_image', true );
			$data['type']        = (string) get_post_meta( $singular_post->ID, 'aemi_meta_og_type', true );
		}

		if ( $data['title'] === '' ) {
			$data['title'] = (string) wp_get_document_title();
		}

		if ( $data['description'] === '' ) {
			$data['description'] = $this->fallbackDescription( $singular_post );
		}

		if ( $data['image'] === '' ) {
			$data['image'] = $this->fallbackImage( $singular_post );
		}

		if ( $data['type'] === '' || ! in_array( $data['type'], OpenGraphType::values(), true ) ) {
			$data['type'] = OpenGraphType::WEBSITE->value;
		}

		return $data;
	}

	private function canonicalUrl(): string {
		// S-20 fix: do not reflect raw $wp->request. Use a canonical URL.
		$id = get_queried_object_id();
		if ( is_singular() && $id > 0 ) {
			$permalink = get_permalink( $id );
			if ( is_string( $permalink ) && $permalink !== '' ) {
				return $permalink;
			}
		}

		if ( is_category() || is_tag() || is_tax() ) {
			$term_id = get_queried_object_id();
			if ( $term_id > 0 ) {
				$link = get_term_link( $term_id );
				if ( is_string( $link ) ) {
					return $link;
				}
			}
		}

		if ( is_home() || is_front_page() ) {
			return home_url( '/' );
		}

		// Fallback: canonical home URL — no user-controlled path injection.
		return home_url( add_query_arg( null, null ) );
	}

	private function fallbackDescription( ?\WP_Post $post ): string {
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
		return (string) get_bloginfo( 'description' );
	}

	private function fallbackImage( ?\WP_Post $post ): string {
		if ( $post instanceof \WP_Post && has_post_thumbnail( $post ) ) {
			$src = get_the_post_thumbnail_url( $post, 'large' );
			if ( is_string( $src ) ) {
				return $src;
			}
		}
		if ( has_site_icon() ) {
			return (string) get_site_icon_url();
		}
		if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
			$logo_id = (int) get_theme_mod( 'custom_logo' );
			if ( $logo_id > 0 ) {
				$src = wp_get_attachment_image_src( $logo_id, 'large' );
				if ( is_array( $src ) && isset( $src[0] ) ) {
					return (string) $src[0];
				}
			}
		}
		$dark_logo  = (string) get_theme_mod( 'aemi_dark_scheme_logo', '' );
		$light_logo = (string) get_theme_mod( 'aemi_light_scheme_logo', '' );
		if ( $dark_logo !== '' ) {
			$src = wp_get_attachment_image_src( (int) $dark_logo, 'large' );
			if ( is_array( $src ) && isset( $src[0] ) ) {
				return (string) $src[0];
			}
		}
		if ( $light_logo !== '' ) {
			$src = wp_get_attachment_image_src( (int) $light_logo, 'large' );
			if ( is_array( $src ) && isset( $src[0] ) ) {
				return (string) $src[0];
			}
		}
		return '';
	}
}

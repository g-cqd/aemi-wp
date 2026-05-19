<?php

declare(strict_types=1);

namespace AemiCompanion\Support;

/**
 * Base class for the three SEO metaboxes.
 *
 * Concrete classes declare the meta box ID, title, fields and how to render /
 * persist them. This base handles registration, nonce + capability checks,
 * unslashing, and save flow control so each concrete class is dedicated to
 * the field schema alone.
 *
 * Security hardening applied here (replaces P1a S-08/09/10 findings):
 *  - `wp_unslash` is wrapped around `$_POST['<nonce>']` before verification.
 *  - `wp_unslash` is wrapped around every `$_POST[<field>]` before
 *    sanitization.
 *  - Field types pick the appropriate sanitizer (URL, textarea, enum, plain).
 *
 * @package AemiCompanion
 */
abstract class PostMetabox implements \AemiCompanion\Feature {

	protected string $metaboxId;
	protected string $nonceAction;
	protected string $nonceField;

	public function register(): void {
		add_action( 'add_meta_boxes', array( $this, 'registerMetabox' ) );
		add_action( 'save_post', array( $this, 'savePost' ) );
	}

	abstract public function isEnabled(): bool;

	abstract public function metaboxTitle(): string;

	/**
	 * Render the metabox body.
	 */
	abstract public function renderMetabox( \WP_Post $post ): void;

	/**
	 * @return array<string, array{type: string, allowed?: array<int|string, mixed>, default?: string}>
	 */
	abstract protected function fields(): array;

	public function registerMetabox(): void {
		if ( ! $this->isEnabled() ) {
			return;
		}

		foreach ( get_post_types( array( 'public' => true ) ) as $type ) {
			add_meta_box(
				$this->metaboxId,
				$this->metaboxTitle(),
				array( $this, 'renderMetaboxCallback' ),
				$type
			);
		}
	}

	public function renderMetaboxCallback( \WP_Post $post ): void {
		wp_nonce_field( $this->nonceAction, $this->nonceField );
		$this->renderMetabox( $post );
	}

	public function savePost( int $post_id ): void {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! isset( $_POST[ $this->nonceField ] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( (string) $_POST[ $this->nonceField ] ) );
		if ( ! wp_verify_nonce( $nonce, $this->nonceAction ) ) {
			return;
		}

		$post_type = isset( $_POST['post_type'] )
			? sanitize_key( wp_unslash( (string) $_POST['post_type'] ) )
			: '';

		if ( $post_type === 'page' ) {
			if ( ! current_user_can( 'edit_page', $post_id ) ) {
				return;
			}
		} elseif ( ! current_user_can( 'edit_post', $post_id ) ) {
				return;
		}

		if ( is_multisite() && ms_is_switched() ) {
			return;
		}

		foreach ( $this->fields() as $field => $spec ) {
			if ( ! isset( $_POST[ $field ] ) ) {
				continue;
			}

			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized below per field type.
			$raw  = wp_unslash( (string) $_POST[ $field ] );
			$type = $spec['type'] ?? 'text';

			$value = match ( $type ) {
				'url'      => esc_url_raw( $raw ),
				'textarea' => sanitize_textarea_field( $raw ),
				'enum'     => $this->sanitizeEnum( $raw, $spec['allowed'] ?? array(), $spec['default'] ?? '' ),
				default    => sanitize_text_field( $raw ),
			};

			update_post_meta( $post_id, $field, $value );
		}
	}

	/**
	 * @param array<int|string, mixed> $allowed
	 */
	private function sanitizeEnum( string $value, array $allowed, string $default ): string {
		if ( $allowed === array() ) {
			return $default;
		}

		// Support both list-style and assoc-array enums.
		$keys = array_is_list( $allowed ) ? $allowed : array_keys( $allowed );
		return in_array( $value, $keys, true ) ? $value : $default;
	}
}

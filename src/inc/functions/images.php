<?php

if ( ! function_exists( 'aemi_image_editor_output_format' ) ) {
	/**
	 * Generate WebP alongside JPEG derivatives.
	 *
	 * WordPress 6.1+ exposes the image_editor_output_format filter so a
	 * theme/plugin can declare a sub-format for any source MIME type.
	 * Mapping image/jpeg -> image/webp means that every JPEG upload
	 * gets WebP derivatives generated at every registered size in
	 * addition to the JPEG ones. Browsers that accept WebP pick the
	 * smaller variant via the <picture> srcset that core emits; the
	 * JPEG fallback remains untouched.
	 *
	 * PNG and GIF are intentionally left alone — PNGs with alpha
	 * compress better as WebP but the LCP win is JPEG-only on most
	 * sites, and converting transparent PNGs to WebP can surface
	 * compatibility issues in older feed readers. PNG -> WebP can be
	 * enabled separately from the companion plugin or a child theme.
	 *
	 * The filter is gated on WP_Image_Editor::supports_mime_type so
	 * that if the active editor (GD or Imagick) lacks WebP support, the
	 * filter is simply not registered and uploads continue working as
	 * before.
	 */
	function aemi_image_editor_output_format( $formats ) {
		$formats['image/jpeg'] = 'image/webp';
		return $formats;
	}
}

if ( class_exists( 'WP_Image_Editor' ) && WP_Image_Editor::supports_mime_type( 'image/webp' ) ) {
	add_filter( 'image_editor_output_format', 'aemi_image_editor_output_format' );
}

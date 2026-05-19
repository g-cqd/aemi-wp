<?php
/**
 * Aemi Companion uninstall handler.
 *
 * Removes theme mods and post meta that were created by the plugin.
 *
 * @package AemiCompanion
 */

declare(strict_types=1);

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/**
 * Theme mod names this plugin owns. The matching values stored in `theme_mods_*`
 * for each theme are removed on uninstall.
 *
 * @var array<int, string>
 */
$aemi_companion_theme_mods = array(
	'aemi_add_meta_tags',
	'aemi_add_meta_og',
	'aemi_add_meta_twitter',
	'aemi_meta_twitter_card',
	'aemi_meta_twitter_site',
	'aemi_meta_twitter_creator',
	'aemi_ga_id',
	'aemi_ga_type',
	'aemi_bing_meta_tag',
	'aemi_bing_meta_tag_content',
	'aemi_header_js_code',
	'aemi_footer_js_code',
);

/**
 * Post meta keys this plugin owns. Cleared site-wide.
 *
 * @var array<int, string>
 */
$aemi_companion_post_meta_keys = array(
	'aemi_meta_author',
	'aemi_meta_description',
	'aemi_meta_keywords',
	'aemi_meta_og_title',
	'aemi_meta_og_image',
	'aemi_meta_og_type',
	'aemi_meta_twitter_card',
	'aemi_meta_twitter_site',
	'aemi_meta_twitter_creator',
	'aemi_meta_twitter_title',
	'aemi_meta_twitter_description',
	'aemi_meta_twitter_image',
);

// Strip per-theme mods. Stored as `theme_mods_<theme-stylesheet>`.
$themes = wp_get_themes();
foreach ( array_keys( $themes ) as $theme_slug ) {
	$option_key = 'theme_mods_' . $theme_slug;
	$mods       = get_option( $option_key );
	if ( ! is_array( $mods ) ) {
		continue;
	}
	$dirty = false;
	foreach ( $aemi_companion_theme_mods as $mod_key ) {
		if ( array_key_exists( $mod_key, $mods ) ) {
			unset( $mods[ $mod_key ] );
			$dirty = true;
		}
	}
	if ( $dirty ) {
		update_option( $option_key, $mods );
	}
}

// Strip per-post meta.
foreach ( $aemi_companion_post_meta_keys as $meta_key ) {
	delete_metadata( 'post', 0, $meta_key, '', true );
}

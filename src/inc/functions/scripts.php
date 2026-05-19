<?php

if (!function_exists('aemi_scripts'))
{
	function aemi_scripts()
	{
		global $aemi_version;
		/**
         * Register Styles
         */
        wp_register_style( 'aemi-style-debug', get_template_directory_uri() . '/assets/css/style.css');
		wp_register_style( 'aemi-style', get_template_directory_uri() . '/assets/css/style.min.css' );
		/**
         * Register block overrides — loaded AFTER wp-block-library so the
         * core block stylesheet remains the baseline and the theme only
         * adjusts what it actually needs to. Replaces the previous
         * wp_dequeue_style('wp-block-library') anti-pattern (P1b P-01).
         */
		wp_register_style(
			'aemi-block-overrides',
			get_template_directory_uri() . '/assets/css/block-overrides.css',
			[ 'wp-block-library' ],
			$aemi_version
		);
		wp_enqueue_style( 'aemi-block-overrides' );
		/**
         * Register Aemi Script
         *
         * WordPress 6.3+ supports the native $args array on the 5th
         * parameter, replacing the bespoke async/defer/module filter
         * chain that used to live above. We pin in_footer = true so the
         * <script> tag is emitted just before </body>, and strategy =
         * defer so it executes after parsing without blocking it.
         */
		wp_register_script(
			'aemi-script-debug',
			get_template_directory_uri() . '/assets/js/aemi.js',
			[],
			$aemi_version,
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
		wp_register_script(
			'aemi-script',
			get_template_directory_uri() . '/assets/js/aemi.min.js',
			[],
			$aemi_version,
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
        /**
         * Enqueue Styles and Scripts depending on debug mode
         */
		if ( WP_DEBUG ) {
            /**
             * Enqueue Styles
             */
            wp_enqueue_style( 'aemi-style-debug' );
            /**
             * Enqueue Scripts
             */
            wp_enqueue_script( 'aemi-script-debug' );
        }
        else {
            /**
             * Enqueue Styles
             */
            wp_enqueue_style( 'aemi-style' );
            /**
             * Enqueue Scripts
             */
            wp_enqueue_script( 'aemi-script' );
        }
		/**
         * Add Comment Script if necessary.
         *
         * WordPress core already registers comment-reply with a deferred
         * strategy and footer placement; we simply enqueue it.
         */
		if (
			is_enabled('aemi_display_comments',1) &&
			is_singular() && comments_open() &&
			get_option('thread_comments')
		)
		{
			wp_enqueue_script('comment-reply');
		}
	}
}

if (!function_exists('aemi_gutenberg_editor_style'))
{
	function aemi_gutenberg_editor_style()
	{
		wp_enqueue_style( 'aemi-gutenberg-style', get_template_directory_uri() . '/assets/css/admin/gutenberg.style.css' );
	}
}

if (!function_exists('aemi_preload_primary_font'))
{
	/**
	 * Preload the primary self-hosted variable font.
	 *
	 * Inter.var.woff2 is the font that renders all body text and (via
	 * the Inter Display family fallback chain) most headings. Preloading
	 * it removes the round-trip the browser would otherwise have to take
	 * between CSS parse and font fetch, shaving a measurable chunk off
	 * LCP on cold caches.
	 *
	 * Hooked through wp_preload_resources (WP 6.1+). The theme declares
	 * `Requires at least: 6.5` so the function_exists() guard is purely
	 * defensive — older WP installs simply skip the hint.
	 */
	function aemi_preload_primary_font( $preload )
	{
		$preload[] = [
			'href'        => get_template_directory_uri() . '/assets/fonts/Inter.var.woff2',
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		];
		return $preload;
	}
}

if ( function_exists( 'wp_preload_resources' ) )
{
	add_filter( 'wp_preload_resources', 'aemi_preload_primary_font' );
}

if (!function_exists('aemi_resource_hints'))
{
	/**
	 * Resource hints filter.
	 *
	 * After P-04/E11 fonts are self-hosted, so no third-party origin
	 * needs a preconnect on the LCP path. The filter is kept as the
	 * extension point that the companion plugin can populate (e.g. with
	 * a preconnect to googletagmanager.com when GA is configured).
	 */
	function aemi_resource_hints( $hints, $relation_type )
	{
		return $hints;
	}
}
add_filter( 'wp_resource_hints', 'aemi_resource_hints', 10, 2 );

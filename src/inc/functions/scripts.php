<?php

if (!function_exists('aemi_async_scripts'))
{
	function aemi_async_scripts($scripts_tag)
	{
		global $async_scripts;
		if (!isset($async_scripts))
		{
			$async_scripts = [];
		}
		foreach ($scripts_tag as $script)
		{
			$async_scripts[] = $script;
		}
	}
}


if (!function_exists('aemi_async_scripts_filter'))
{
	function aemi_async_scripts_filter($tag, $handle)
	{
		global $async_scripts;

		if (!isset($async_scripts))
		{
			$async_scripts = [];
		}

		foreach ($async_scripts as $script)
		{
			if ($script === $handle)
			{
				return str_replace(' src', ' async src', $tag);
			}
		}
		return $tag;
	}
}

if (!function_exists('aemi_defer_scripts'))
{
	function aemi_defer_scripts($scripts_tag)
	{
		global $defer_scripts;
		if (!isset($defer_scripts))
		{
			$defer_scripts = [];
		}
		foreach ($scripts_tag as $script)
		{
			$defer_scripts[] = $script;
		}
	}
}


if (!function_exists('aemi_defer_scripts_filter'))
{
	function aemi_defer_scripts_filter($tag, $handle)
	{
		global $defer_scripts;
		if (!isset($defer_scripts))
		{
			$defer_scripts = [];
		}
		foreach ($defer_scripts as $script)
		{
			if ($script === $handle)
			{
				return str_replace(' src', ' defer src', $tag);
			}
		}
		return $tag;
	}
}


if (!function_exists('aemi_module_scripts'))
{
	function aemi_module_scripts($scripts_tag)
	{
		global $module_scripts;
		if (!isset($module_scripts))
		{
			$module_scripts = [];
		}
		foreach ($scripts_tag as $script)
		{
			$module_scripts[] = $script;
		}
	}
}


if (!function_exists('aemi_module_scripts_filter'))
{
	function aemi_module_scripts_filter($tag, $handle)
	{
		global $module_scripts;
		if (!isset($module_scripts))
		{
			$module_scripts = [];
		}
		foreach ($module_scripts as $script)
		{
			if ($script === $handle)
			{
				return str_replace('script ', 'script type="module" ', $tag);
			}
		}
		return $tag;
	}
}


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
         */
		wp_register_script( 'aemi-script-debug', get_template_directory_uri() . '/assets/js/aemi.js', false, false, false );
		wp_register_script( 'aemi-script', get_template_directory_uri() . '/assets/js/aemi.min.js', false, false, false );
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
            aemi_defer_scripts( ['aemi-script-debug'] );
            aemi_module_scripts( ['aemi-script-debug'] );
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
            aemi_defer_scripts( ['aemi-script' ]);
            aemi_module_scripts( ['aemi-script' ]);
        }
		/**
         * Add Comment Script if necessary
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


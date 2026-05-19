<?php

if ( ! function_exists( 'aemi_theme_switcher' ) ) {
	function aemi_theme_switcher() {
		$scheme = get_theme_mod( 'aemi_color_scheme', 'auto' );
		$s      = ' checked';
		?><div id="header-settings" class="header-block">
			<form class="settings-set" id="color-scheme-selector">
				<div class="color-scheme-option">
					<input type="radio" id="light-scheme-option" class="color-scheme-input" name="color-scheme-option"<?php echo esc_attr( 'light' === $scheme ? $s : '' ); ?>>
					<label for="light-scheme-option" class="color-scheme-label"><?php echo esc_html__( 'Light', 'aemi' ); ?></label>
				</div>
				<div class="color-scheme-option">
					<input type="radio" id="dark-scheme-option" class="color-scheme-input" name="color-scheme-option"<?php echo esc_attr( 'dark' === $scheme ? $s : '' ); ?>>
					<label for="dark-scheme-option" class="color-scheme-label"><?php echo esc_html__( 'Dark', 'aemi' ); ?></label>
				</div>
				<div class="color-scheme-option">
					<input type="radio" id="auto-scheme-option" class="color-scheme-input" name="color-scheme-option"<?php echo esc_attr( 'auto' === $scheme ? $s : '' ); ?>>
					<label for="auto-scheme-option" class="color-scheme-label"><?php echo esc_html__( 'Auto', 'aemi' ); ?></label>
				</div>
			</form>
		</div>
		<?php
	}
}


if ( ! function_exists( 'aemi_overlay_menu' ) ) {
	function aemi_overlay_menu() {

		$scheme_selector  = aemi_is_enabled( 'aemi_color_scheme_user', 0 );
		$has_overlay_menu = has_nav_menu( 'overlay-menu' );
		$sidebar_id       = 'overlay-widget-area';
		$total_widgets    = wp_get_sidebars_widgets();
		$overlay_widgets  = count( $total_widgets[ $sidebar_id ] ) > 0;

		$just_mobile = ! ( $scheme_selector || $has_overlay_menu || $overlay_widgets );

		?>
		<button id="navigation-toggle" type="button" aria-expanded="false" aria-controls="navigation-wrapper" aria-label="<?php echo esc_attr__( 'Menu', 'aemi' ); ?>" data-target="navigation-wrapper" class="no-style toggle <?php echo esc_attr( $just_mobile ? 'just-mobile' : '' ); ?>">
			<span class="top-bar" aria-hidden="true"></span>
			<span class="middle-bar" aria-hidden="true"></span>
			<span class="bottom-bar" aria-hidden="true"></span>
		</button>
		<?php
	}
}


if ( ! function_exists( 'aemi_header_menu' ) ) {
	function aemi_header_menu() {
		if ( has_nav_menu( 'header-menu' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'header-menu',
					'container'      => '',
					'menu_id'        => 'header-menu',
					'menu_class'     => 'header-menu',
					'depth'          => '2',
				)
			);
		}
	}
}


if ( ! function_exists( 'aemi_header_branding' ) ) {
	function aemi_header_branding() {

		global $has_custom_logo, $has_jetpack_logo, $has_aemi_logo, $has_logo;

		$light_scheme_logo     = wp_get_attachment_url( get_theme_mod( 'aemi_light_scheme_logo' ) );
		$dark_scheme_logo      = wp_get_attachment_url( get_theme_mod( 'aemi_dark_scheme_logo' ) );
		$has_light_scheme_logo = isset( $light_scheme_logo ) && $light_scheme_logo !== '';
		$has_dark_scheme_logo  = isset( $dark_scheme_logo ) && $dark_scheme_logo !== '';

		$color_scheme     = get_theme_mod( 'aemi_color_scheme', 'auto' );
		$scheme_user_pref = aemi_is_enabled( 'aemi_color_scheme_user', 0 );

		$lazy_load = $scheme_user_pref || $color_scheme === 'auto';

		$has_aemi_logo    = $has_light_scheme_logo || $has_dark_scheme_logo;
		$has_custom_logo  = function_exists( 'the_custom_logo' ) ? has_custom_logo() : false;
		$has_jetpack_logo = function_exists( 'jetpack_has_site_logo' ) ? jetpack_has_site_logo() : false;

		$has_logo = $has_custom_logo || $has_jetpack_logo || $has_aemi_logo;

		printf(
			'<div id="site-branding">%1$s',
			$has_logo ? '' : sprintf(
				'<a href="%1$s" title="%2$s - %3$s" rel="home">',
				esc_url( home_url() ),
				esc_attr( get_bloginfo( 'name' ) ),
				esc_attr__( 'Home', 'aemi' )
			)
		);

		$home       = is_home();
		$front_page = is_front_page();

		$custom_title            = get_theme_mod( 'aemi_homepage_header_custom_title', '' ) !== '';
		$homepage_header_enabled = aemi_is_enabled( 'aemi_homepage_header', 0 );

		/**
		 * Single H1 per page rule (A11-13).
		 *
		 * The site title only acts as the page H1 on the home/front view when
		 * no other element will emit one. As soon as the homepage header
		 * (home.php) is enabled, it owns the H1 - the site title becomes a
		 * decorative <strong> so we never ship two H1s on the same view.
		 */
		$is_canonical_h1 = ( $home || $front_page ) && ! $custom_title && ! $homepage_header_enabled;

		printf(
			'<%1$s id="site-title" class="site-title%2$s %3$s">%4$s</%1$s>',
			$is_canonical_h1 ? 'h1' : 'strong',
			$has_logo ? ' screen-reader-text' : '',
			$is_canonical_h1 ? '' : 'h1',
			esc_html( get_bloginfo( 'name' ) )
		);

		if ( $has_logo ) {
			if ( $has_custom_logo || $has_jetpack_logo || $has_aemi_logo ) {
				/*
				 * The logo is the LCP candidate on every above-the-fold
				 * paint. Always emit width + height (CLS fix) and a
				 * `decoding="async"` attribute. The visible variant gets
				 * `fetchpriority="high"`; the offscreen scheme variant
				 * (only one of light/dark is visible at a time, the
				 * other is `display:none`) gets `loading="lazy"` so the
				 * browser does not fetch it eagerly (P1b P-07).
				 */
				?>
				<div id="site-logo">
				<?php
				if ( $has_light_scheme_logo && ( $color_scheme !== 'dark' || $scheme_user_pref ) ) {

					?>
					<div class="light-scheme-logo">
					<?php

					printf(
						'<a href="%1$s" class="custom-logo-link" title="%2$s • %3$s" rel="home"><img src="%4$s" alt="%2$s" width="92" height="40" decoding="async"%5$s></a>',
						esc_url( home_url() ),
						esc_attr( get_bloginfo( 'name' ) ),
						esc_attr__( 'Home', 'aemi' ),
						esc_url( aemi_ensure_https( $light_scheme_logo ) ),
						$lazy_load ? ' loading="lazy"' : ' fetchpriority="high"'
					);

					?>
					</div>
					<?php

				} elseif ( $has_custom_logo || $has_jetpack_logo ) {
					$scheme_class = '';
					if ( $has_aemi_logo ) {
						$scheme_class = $has_light_scheme_logo ? 'dark' : 'light';
					}

					$logo_src = '';
					if ( $has_custom_logo ) {
						$logo_src = $has_custom_logo ? wp_get_attachment_image_src( get_theme_mod( 'custom_logo' ), 'aemi-logo' ) : jetpack_get_site_logo();
					}

					if ( $scheme_class !== '' ) {
						printf( '<div class="%s">', esc_attr( $scheme_class ) );
					} else {
						echo '<div>';
					}
					printf(
						'<a href="%1$s" class="custom-logo-link" title="%2$s • %3$s" rel="home"><img src="%4$s" alt="%2$s" width="92" height="40" decoding="async" fetchpriority="high"></a>',
						esc_url( home_url() ),
						esc_attr( get_bloginfo( 'name' ) ),
						esc_attr__( 'Home', 'aemi' ),
						esc_url( aemi_ensure_https( $logo_src ) )
					);
					echo '</div>';
				}
				if ( $has_dark_scheme_logo ) {
					?>
					<div class="dark-scheme-logo">
					<?php

					/*
					 * The dark-scheme logo is the alternate; the visible
					 * one is the light-scheme block above (unless the
					 * user / current scheme prefers dark, in which case
					 * $lazy_load is false and we promote this to high).
					 */
					printf(
						'<a href="%1$s" class="custom-logo-link" title="%2$s • %3$s" rel="home"><img src="%4$s" alt="%2$s" width="92" height="40" decoding="async"%5$s></a>',
						esc_url( home_url() ),
						esc_attr( get_bloginfo( 'name' ) ),
						esc_attr__( 'Home', 'aemi' ),
						esc_url( aemi_ensure_https( $dark_scheme_logo ) ),
						$lazy_load ? ' loading="lazy"' : ' fetchpriority="high"'
					);

					?>
					</div>
					<?php
				}
				?>
				</div>
				<?php
			}
		}

		$home = is_home();

		printf( '%s', $has_logo ? '' : '</a>' );

		?>
		</div>
		<?php
	}
}


if ( ! function_exists( 'aemi_header_search' ) ) {
	function aemi_header_search() {
		if ( aemi_is_enabled( 'aemi_search_button_display', 1 ) ) {
			?>
			<button id="search-toggle" type="button" aria-expanded="false" aria-controls="search-wrapper" aria-label="<?php echo esc_attr__( 'Search', 'aemi' ); ?>" class="no-style toggle" data-target="search-wrapper">
				<span class="search-icon" aria-hidden="true"></span>
			</button>
			<?php
		}
	}
}
# Changelog

## 3.0.0 (unreleased)

### Breaking changes

* **SEO meta tags, Open Graph, Twitter Card, Analytics, and custom JS
  Customizer features have moved to the [Aemi Companion](plugins/aemi-companion/)
  plugin** (separate install, version 1.0.0). Existing Customizer values
  are preserved verbatim — install the companion plugin to keep the
  features active. See `UPGRADE.md` for the migration map.
  Drivers: WordPress.org Theme Review Team plugin-territory split
  (P1e E1-E7, E14).

### Security

* Hardened every migrated metabox save handler: `wp_unslash` everywhere,
  type-aware sanitizers (`esc_url_raw` for image URLs,
  `sanitize_textarea_field` for description/keywords, enum allowlists
  for Open Graph type and Twitter Card type). Fixes P1a S-08, S-09, S-10.
* Replaced the fake `aemi_raw_js_code` sanitizer (no-op pass-through)
  with a capability-aware sanitizer in the companion plugin: only
  users with `unfiltered_html` can save raw JS; everyone else gets
  `wp_kses_post`. Fixes P1a S-03.
* Custom header/footer scripts are now emitted via `wp_add_inline_script`
  on dedicated registered handles so WP's script-strategy pipeline can
  attach `defer`/`async`/nonces. Fixes P1a S-01, S-02.
* Open Graph `og:url` no longer reflects `$wp->request`; uses
  `get_permalink` on singular and the canonical home URL on archives.
  Fixes P1a S-20.

### Changed

* Google Analytics integration in the companion plugin drops the legacy
  `analytics.js` (Universal Analytics) branch entirely. UA was retired
  in July 2023. GA4 / gtag.js only. Fixes P1c W7.
* Added `preconnect` resource hint for `googletagmanager.com` when
  analytics is enabled.
* Bing verification token is now validated against a hex pattern at
  save and emitted only when non-empty.

### Added (theme.json + design tokens)

* New `src/theme.json` (v3, `https://schemas.wp.org/trunk/theme.json`)
  expressing the design tokens the theme already used in CSS:
  - `settings.color.palette` with the 2.x scheme tokens, lifted to
    WCAG 2.2 AA compliant values for the previously failing entries
    (P1d A11-07/08/09): `text-optional` `#767676` / `#9a9a9a`,
    `border` `#999` / `#7a7a7a`, `required` `#c00` (replaces pure red).
  - `settings.color.link: true` (replaces `experimental-link-color`).
  - `settings.spacing` with a 7-step rem scale, `customSpacingSize`,
    and the `["px","em","rem","vh","vw","%","ch"]` unit set
    (replaces `experimental-custom-spacing` / `custom-units`).
  - `settings.typography.fontFamilies` declaring Inter, Inter Display,
    Fira Code (with `fontFace` `file:` references that P3c will
    physically resolve to self-hosted `.woff2` files), plus a system
    fallback family.
  - `settings.typography.fontSizes` (xs / s / m / l / xl / 2xl) with
    fluid clamps where applicable.
  - `settings.typography.lineHeight: true` (replaces
    `add_theme_support('custom-line-height')`).
  - `settings.layout.contentSize: 65ch`, `wideSize: 1024px` matching
    the existing `--legible-width` and `aemi_content_width` constants
    (replaces `add_theme_support('align-wide')`).
  - `settings.appearanceTools: true` +
    `settings.useRootPaddingAwareAlignments: true`.
  - `styles.elements.h1..h6 / button / link / heading` mirroring the
    existing CSS typography scale and link/button colour rules so the
    block-editor preview matches the frontend.
  - `styles.blocks` for `core/code`, `core/preformatted`,
    `core/pullquote`, `core/quote`, `core/separator`, `core/table`,
    `core/post-title`, `core/site-title`.
* New `src/assets/css/block-overrides.css` placeholder (intentionally
  empty for now) — enqueued with `wp-block-library` as a dependency so
  the core block stylesheet remains the baseline. P3c will populate
  this file with the small adjustments the theme still actually needs.

### Removed (in favour of theme.json or because covered by core)

* `add_theme_support('experimental-link-color')` — superseded by
  `theme.json` `settings.color.link`.
* `add_theme_support('experimental-custom-spacing')` — superseded by
  `theme.json` `settings.spacing.customSpacingSize`.
* `add_theme_support('align-wide')` — implied by `theme.json`
  `settings.layout.wideSize`.
* `add_theme_support('responsive-embeds')` — implicit in WP 5.9+.
* `add_theme_support('custom-line-height')` — superseded by
  `theme.json` `settings.typography.lineHeight`.
* `add_theme_support('custom-units')` — superseded by `theme.json`
  `settings.spacing.units`.
* `add_theme_support('site-logo')` — Jetpack-only shim; core uses
  `custom-logo` (kept).
* `wp_dequeue_style('wp-block-library')` from `aemi_scripts()` — the
  call was a documented anti-pattern that broke every Gutenberg block
  beyond Paragraph / Heading / Image. Replaced with an
  `aemi-block-overrides` stylesheet that depends on (and layers over)
  the core block library.
* Empty `aemi_customizer_settings__comments` stub function (entirely
  commented-out body, no `add_action` registration).
* Dead commented-out `aemi_post_font_heading` Customizer setting in
  the content-loop section — fonts now in theme.json.
* `aemi_customizer_controls__footer` callback — registered two
  Dropdown_Options controls targeting settings (`aemi_footer_width`,
  `aemi_footer_column_layout`) and a section (`aemi_footer`) that
  were never defined; pure dead code.

### Documentation

* New `UPGRADE.md` at repo root: full 2.x -> 3.0.0 Customizer setting
  migration table (kept-in-theme / moved-to-companion / moved-to-
  theme.json), removed-features list, and step-by-step migration
  instructions. Per CONTRIBUTING.md PR-checklist requirement.

## 2.0.12

* Fixed : Bug with Preformatted / Code block
* Improved : Page load, fewer requests, minimized JS/CSS files built-in

## 2.0.11

* Fixed : Invalid behavior when using light scheme and Stacked-Card
* Fixed : Bug with Post Info Transparency (.2)

## 2.0.10

* Updated : FiraCode Font updated to FiraCode 5

## 2.0.9

* Fixed : Bug with Post Info transparency

## 2.0.8

* Fixed : Script Tag was displaying under comment form
* Fixed : Auto-switch between color themes was not working
* Fixed : Post-meta was overflowing when used with multi-column layout
* Improved : aemi.js : ES-Linted + Formatted
* Improved : index.js : ES-Linted + Formatted + Fix
* Updated : fonts.css : Updated Path to JetBrains Mono

## 2.0.7

* Fixed : Comments not displaying
* Fixed : Details Tag Style

## 2.0.6

* Fixed : Style fix (#main-content)

## 2.0.5

* Fixed : Bug with Custom Logos

## 2.0.4

* Fixed : Bug with Custom Logos and Details Tag

## 2.0.3

* Fixed : Error with commas in printf/sprintf

## 2.0.2

* Fixed : Error with sprintf (./inc/customizer/controls.php::493-497)

## 2.0.1

* Fixed : Error with sprintf

## 2.0.0

* Release Version
* Edit #1 : Due to Theme Check Guidelines, Security and Performance Features have been removed from Aemi Theme. These features will be available through the future Aemi Companion Plugin. Sorry for the inconvenience.

## 2.0-beta17

* Added : Widgets Layout Settings
* Added : Post Loop Layout Settings
* Improved : Gutenberg Support

## 2.0-beta16

* Fixed : Bugs with Meta Tags, Open Graph & Twitter Tags
* Improved : Titling in Meta tags
* Fixed : F*cking Color Scheme Feature
* Improved : Overlay Design
* Added : Customize Home Page - Front and Blog Page (you will love it)

## 2.0-beta15

* Added : Meta Tags Support
* Added : Open Graph Tags Support
* Added : Twitter Tags Support
* Removed : Sidebar
* Sidebar has been dumped for everyone's sake.
* Sidebar and Overlay Wrapper become one: Overlay.
* Improved : Titles Rewrite
* Improved : Better handling of descriptions
* Improved : Better handling of custom logos
* Improved : Performance & SEO

## 2.0-beta14

* Improved & Fixed : Customizer Settings

## 2.0-beta13

* Added : .htaccess Theme Modifications - Security & Performance
* HSTS, X-XSS, X-Frame-Options, Expect-CT, CSP, X-Content-Type-Options, Referrer Policy and GZip Compression
* Improved : Replaced Some Radio-buttons by Custom Dropdown
* Fixed : Placed Hooks in hooks.php
* Improved : Organized Settings and Controls source code
* Improved : Search Form

## 2.0-beta12

* Fixed : A unwanted character in single.php

## 2.0-beta11

* Added : Bing Webmaster Tools Integration via meta tag
* Improved : Possibility to remove disable Comments
* Added : Advanced Features :
  * Advanced jQuery Removal
  * Remove Generator Meta Tag
  * Remove XML-RPC RSD Link
  * Remove Windows Live Writer
  * Remove WordPress Shortlinks
  * Improved : Critical Features : jQuery managment

## 2.0-beta10

* Added : Google Analytics Script Integration (gtag.js or analytics.js)
* Added : Possibility to remove disable Comments
* Added : Header Settings :
  * Stickyness : None, Top, Adaptative

## 2.0-beta9

* Improved : Content Types Settings
* Added : Content Loop - Category Filtering
  * This feature exclude 'Content Loop Post Type Selection' feature
* Added : Content Loop - Choose Post Types to display in Content Loop
  * This feature exclude 'Content Loop Category Filtering' feature
* Improved : Entry header styling and many-categories display
* Improved : SVG Support Option has been moved to critical features
* Improved : Customizer Theme Setting Sections have been renamed

## 2.0-beta8

* Fixed : Stryling Bugs with Logo & headers

## 2.0-beta7

* Added : High degree of personalization of informations shown on differents post types.
* Added : Add Expire Headers through Theme Modifications
* Fixed : Informations not shown on Pages

## 2.0-beta6

* Fixed : If https is used, ensure Light Scheme and Dark Scheme Logo will be served with https protocol
* In Pipe : Add Expire Headers through Theme Modifications

## 2.0-beta5

* Added : Support for Light & Dark Scheme Logos
* Added : SVG Support Setting - Administrator Only
* Added : Remove Emojis Setting
* Added : Remove jQuery Migrate Setting
* Added : Remove Script Version Setting

## 2.0-beta4

* Fixed & Improved: Color Scheme Management

## 2.0-beta3

* Fixed : Tags did not follow customizer settings and performance improvements
* Fixed : Header style while scrolling
* Improved : Made room for next features in customizer

## 2.0-beta2

* Improved : Post having thumbnails - contrast with headings and header
* Improved : Comment Redesign
* Improved : Convert some EventListener to MutationObserver

## 2.0-beta1

* Improved : Post display
* Improved : JavaScript Performance

## 1.1.19

* Improved : Button & Input Styles
* Improved : Featured post infos
* Fixed : Bug with overlay menu (so sorry for it) when logged in and admin bar visible

## 1.1.18

* Fixed : Translation Domain in Customizer functions

## 1.1.17

* Added : Now it is possible to remove infos like Author, Published Date, Taxonomies... from every post types.
* Added : New Feature : Auto hiding header
* Added : New Feature : Scroll Indicator on top of page (easily-CSS-customizable)
* Fixed : Lot of Style improvments
* Fixed : Search input in Search Overlay autofocus

## 1.1.16

* Fixed : Bug with prefers-color-scheme media query

## 1.1.15

* Improved : Header Letter Spacing for better legibility
* Added : Support for prefers-color-scheme media query

## 1.1.14

* Added : Header and Footer Scripts in Customizer
* Changed : Font Update : Inter UI became Inter (@rsms)
* Changed : Licensing : MIT to GNU GPL v3

## 1.1.13

* Improved : Search Results Titling
* Improved : Search Form Style with Top Bar Search Button
* Fixed : Nothing Found Titling
* Improved : readme.(txt | md) syntax

## 1.1.12

* Added : Customizer support for Dark Theme and Top Bar Search form. Disabling features will be easier.

## 1.1.11

* Fixed : Bug with Gutenberg Styling on child theme

## 1.1.10

* Added : Add Inter UI font as default Gutenberg editor font.

## 1.1.9

* Fixed : Posts do not display published date

## 1.1.8

* Changed: Post Author Text
* Changed: Post Published date Text
* Changed: Page Updated date Text
* Changed: Post Categories Text
* Added: Post Sticky Text

## 1.1.7

* Officially using Inter UI as main font
* Fixed some CSS rules

## 1.1.6

* Fixed: search input active style
* Fixed: Jetpack Infinite Loading
* Improved: post pagination, post navigation, site navigation
* Improved: Logo rendering in dark mode

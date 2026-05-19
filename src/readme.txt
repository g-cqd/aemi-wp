=== Aemi ===

Contributors: guizillanet
Tags: blog, photography, portfolio, one-column, grid-layout, block-styles, custom-background, custom-menu, custom-logo, featured-image-header, featured-images, full-width-template, sticky-post, theme-options, threaded-comments, translation-ready, wide-blocks, accessibility-ready
Requires at least: 6.5
Tested up to: 6.7
Requires PHP: 8.2
Stable tag: 3.0.0
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Aemi is an aesthetic minimalist WordPress theme. Highly legible, fast, accessibility-ready, GDPR-friendly, Gutenberg/Site-Editor-aware.

== Description ==

Aemi is a clean, content-first WordPress theme that loads fast and treats its readers well. It ships self-hosted variable fonts (Inter, Inter Display, Fira Code), a Site-Editor-aware `theme.json` palette and typography scale, and a hybrid template hierarchy that keeps classic PHP templates working while exposing the design tokens to the block editor.

Features:

* Light / dark / auto colour schemes with a keyboard- and screen-reader-accessible switcher.
* `theme.json` v3 with WCAG 2.2 AA-compliant palette tokens and a fluid typography scale.
* Self-hosted variable fonts; no third-party CDN requests at runtime.
* Native WordPress 6.5+ asset strategies (defer / async / in-footer via `wp_enqueue_script` args).
* Sticky / adaptive / fixed header behaviour, configurable from the Customizer.
* Two widget areas (Overlay, Footer) with column-layout controls.
* `aemi-companion` companion plugin adds optional SEO meta tags, Open Graph, Twitter Card, Google Analytics (GA4 only), Bing webmaster verification, and a capability-gated custom header/footer script editor — all opt-in, none of it shipped in the theme.

Compatible with the Block Editor (Gutenberg) and the Site Editor. Tested up to WordPress 6.7 on PHP 8.2 / 8.3 / 8.4.

== Installation ==

1. In your WordPress admin, go to **Appearance → Themes** and click **Add New**.
2. Search for "Aemi" or upload the theme zip.
3. Click **Install** and then **Activate**.
4. (Optional) Install the **Aemi Companion** plugin if you want SEO meta tags, analytics, or custom scripts.

== Frequently Asked Questions ==

= Does Aemi work with Gutenberg / the Site Editor? =

Yes. Aemi 3.0.0 is a hybrid theme: classic PHP templates still drive the page hierarchy, but a `theme.json` exposes the palette, typography, and spacing tokens to the block editor. Global styles are editable under **Appearance → Editor → Styles**.

= I had SEO / Analytics / custom-JS settings in Aemi 2.x — where did they go? =

They moved to the **Aemi Companion** plugin in 3.0.0 per WordPress.org Theme Review Team guidelines (themes must not own SEO or analytics). Your existing Customizer values are preserved; install the companion plugin to keep using them. See `UPGRADE.md` in the theme directory for the full migration map.

= Is Aemi accessibility-ready? =

Aemi 3.0.0 targets WCAG 2.2 AA. The colour scheme switcher, overlay menu, search overlay, and lightbox all support keyboard navigation, focus trapping, and `Esc`-to-close. Focus indicators are visible on every interactive element via a global `:focus-visible` rule. Colour contrast for body text, links, buttons, and UI borders all pass AA in both light and dark schemes.

= How do I contribute? =

The project lives at https://github.com/aemi-dev/aemi-wp. See `CONTRIBUTING.md`.

= How do I report a security issue? =

See `SECURITY.md`. Do not open a public issue.

== Changelog ==

= 3.0.0 =

**Breaking changes**

* SEO meta tags, Open Graph, Twitter Card, Google Analytics, Bing verification, and the custom header/footer script editor have all moved to the **Aemi Companion** plugin. Existing Customizer values are preserved verbatim; install the companion plugin to re-activate the features. See UPGRADE.md.
* Minimum WordPress raised to 6.5 (was 4.9). Minimum PHP raised to 8.2 (was 7.2).

**Security**

* Every metabox save handler now `wp_unslash`-es superglobals, uses type-aware sanitizers (`esc_url_raw` for URLs, `sanitize_textarea_field` for textareas, enum allowlists for Open Graph type and Twitter Card type).
* The fake "raw JS" sanitizer is replaced with a capability-aware sanitizer. Only `unfiltered_html` users can save raw script content.
* Custom header/footer scripts are emitted via `wp_add_inline_script` so they participate in WP's script-strategy pipeline.
* Open Graph `og:url` is now canonical (`get_permalink` on singular, `home_url` fallback), no longer reflecting `$wp->request`.
* `aemi_log` debug helper removed (it shipped `<script>console.log()</script>` into production output).
* Output escaping pass across home, header, post, comments, search, custom controls.

**Performance**

* Self-hosted Inter, Inter Display, and Fira Code variable fonts (single `.woff2` per family). No more third-party CDN requests (`rsms.me`, `cdn.jsdelivr.net`) at runtime.
* `wp_preload_resources` declares the primary font for the LCP.
* Bespoke `script_loader_tag` async/defer/module filter chain (115 lines) replaced by the native WP 6.3+ `wp_enqueue_script` `strategy => 'defer'` + `in_footer => true` arguments.
* `aemi-script` now loads in `<body>` bottom with `defer` instead of `<head>` blocking.
* Logo and featured-image LCP candidates get explicit `width`/`height`/`fetchpriority`/`decoding` attributes (CLS + LCP wins).
* Loop images get `loading="lazy"` and `decoding="async"`.
* Reduced custom image sizes from 9 to 4 (thumbnail, medium, large, logo). WebP output via the WordPress core `image_editor_output_format` filter.

**Accessibility (WCAG 2.2 AA)**

* De-nested `<main>` elements across five templates.
* Colour-scheme radio inputs use the screen-reader-text pattern instead of `display: none`, making the switcher keyboard- and screen-reader-accessible.
* Overlay nav and search toggles have `aria-expanded`, `aria-controls`, focus trapping, `Esc`-to-close, and focus restoration on close.
* Global `:focus-visible` outline with high-contrast 2px solid in `var(--text-important)`; legacy `outline:0` overrides scoped to `:focus:not(:focus-visible)`.
* Colour tokens bumped to AA: `text-optional`, `text-optional-light`, `text-optional-dark`, `element-border`, `input-border`, `required` red.
* Lightbox dialog gets `role="dialog"`, `aria-modal="true"`, real `<button>` controls (was `<span>`), focus trap, focus return.
* Single H1 per page (site title vs page title vs homepage header).
* Dates use `<time datetime>` with ISO 8601 values.
* Header toggles bumped to 44x44 (TRT recommendation).
* Sticky-header `scroll-margin-top` so focused targets do not land obscured.
* Live region announces colour-scheme changes and overlay open/close.

**theme.json + block supports**

* New `src/theme.json` (v3) with palette, typography scale, spacing scale, content/wide widths, and per-block style overrides.
* `wp_dequeue_style('wp-block-library')` anti-pattern removed; theme now layers a tiny `block-overrides.css` after the core block stylesheet.
* All `add_theme_support('experimental-*')` flags replaced with `theme.json` settings.
* `add_theme_support('html5', [...])` now passes the canonical features array (was called with no args, no-op).
* `load_theme_textdomain` now actually called — the `translation-ready` tag is no longer a lie.

**Compatibility fixes**

* `wp_footer` now actually fires. The previous `if (wp_footer())` guard was always false (function returns void), meaning the `wp_footer` action — and the closing `</body>` — had been missing on every page for years.
* `aemi_get_meta_desc` archive case has its `break;` back; was falling through into the search-query branch.
* `is_singular() && has_post_thumbnail()` — corrected from bitwise `&` to logical `&&`.
* `add_action('widget_init', ...)` corrected to the real WP hook `widgets_init`.
* `aemi_ensure_https` uses `set_url_scheme()` instead of a lossy `preg_replace`.
* Jetpack site-logo shims removed (the upstream functions were removed in Jetpack 13.x).

**Tooling**

* Composer + PHPCS (WordPress + Extra + Docs + PHPCompat) + PHPStan + Rector + PHPUnit + Brain\Monkey.
* `bun` (1.3+) + Playwright + Lighthouse CI + ESLint 9 + Stylelint + Prettier.
* `wp-env` integration (`bun run env:start`).
* GitHub Actions: matrix CI across PHP 8.2/8.3/8.4 × WP 6.5/6.6/6.7/trunk. CodeQL v3.

= 2.0.12 =

* Fixed: Bug with Preformatted / Code block.
* Improved: Page load, fewer requests, minimized JS/CSS files built-in.

= 2.0.11 =

* Fixed: Invalid behavior when using light scheme and Stacked-Card.
* Fixed: Bug with Post Info Transparency.

= 2.0.10 =

* Updated: FiraCode Font updated to FiraCode 5.

= Earlier versions =

See CHANGELOG.md for the full 1.0 → 2.x history.

== Upgrade Notice ==

= 3.0.0 =

Major release. Install the new Aemi Companion plugin alongside the theme if you used SEO, Analytics, or custom-script settings in 2.x. Minimum WordPress 6.5; minimum PHP 8.2. See UPGRADE.md.

== Copyright ==

Aemi WordPress Theme, Copyright 2018-2026 Guillaume COQUARD.
Aemi is distributed under the terms of the GNU General Public License v3.0 or later.

Aemi bundles the following third-party resources, all GPL-compatible:

* Inter Typeface, Copyright 2016-2024 The Inter Project Authors. SIL Open Font License 1.1. https://github.com/rsms/inter/
* Fira Code Typeface, Copyright 2014 The Fira Code Project Authors. SIL Open Font License 1.1. https://github.com/tonsky/FiraCode
* jsOnlyLightbox Lightbox, Copyright 2014 Felix HAGSPIEL. MIT License. http://jslightbox.felixhagspiel.de
* Bundled screenshot.jpg, Copyright 2018-2026 Guillaume COQUARD. CC0 1.0 Universal. https://github.com/aemi-dev/aemi-wp
* Bundled images in screenshot.jpg, Copyright 2018-2026 Guillaume COQUARD. CC0 1.0 Universal. https://github.com/aemi-dev/aemi-wp

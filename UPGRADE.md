# Upgrading from Aemi 2.x to 3.0.0

This document explains the breaking changes that ship with Aemi 3.0.0
and what to do about them when you upgrade an existing 2.x install.

## TL;DR

1. Install the new **Aemi Companion** plugin alongside the theme. Your
   SEO meta tags, Open Graph, Twitter Card, Google Analytics, and
   custom header/footer JS settings are preserved verbatim in the
   `wp_options` table; the companion plugin reads them straight away.
2. Open Appearance → Customize once. Settings that used to live under
   the Aemi panel sections "Analytics", "Custom Scripts", and "SEO"
   are now under the equivalent sections shipped by the companion
   plugin (or removed entirely; see the table below).
3. Site-wide colour, typography, spacing, link, and layout choices are
   now in **Appearance → Editor → Styles** (Site Editor) — Aemi 3.0.0
   ships a `theme.json` that exposes those choices to the block editor.

## Customizer setting migration

Theme.json (added in 3.0.0) is the source of truth for design tokens.
The companion plugin is the destination for SEO / Analytics / custom
JS. The theme keeps only Customizer settings that drive **runtime
behaviour** the block editor and the companion plugin cannot express.

| 2.x setting key                                | 3.0.0 location                                     | Notes |
|------------------------------------------------|----------------------------------------------------|---|
| `aemi_color_scheme`                            | Customizer → Aemi → Colors (kept)                  | Default scheme: light / dark / auto. |
| `aemi_color_scheme_user`                       | Customizer → Aemi → Colors (kept)                  | Toggles the per-visitor scheme switcher in the UI. |
| `aemi_post_layout`                             | Customizer → Aemi → Content Loop (kept)            | Card / stack / cover layout for archive listings. |
| `aemi_post_column_layout`                      | Customizer → Aemi → Content Loop (kept)            | Column count for full-width listings. |
| `aemi_post_width`                              | Customizer → Aemi → Content Loop (kept)            | Listing container width. |
| `aemi_post_sticky_width`                       | Customizer → Aemi → Content Loop (kept)            | Span of sticky posts in a listing. |
| `aemi_post_single_attachment`                  | Customizer → Aemi → Content Loop (kept)            | Render featured image on singular templates. |
| `aemi_loop_cat_filtering`, `aemi_loop_add_types`, `aemi_loop_cat_filters`, `aemi_loop_added_types` | Customizer → Aemi → Content Loop (kept) | Theme query loop is template-driven. |
| `aemi_widget_overlay_column_layout`, `aemi_widget_overlay_width`, `aemi_widget_footer_column_layout`, `aemi_widget_footer_width` | Customizer → Aemi → Widgets (kept) | Widget area layouts. |
| `aemi_header_stickyness`                       | Customizer → Aemi → Header (kept)                  | `no` / `top` / `adaptative`. |
| `aemi_header_autohiding`                       | Customizer → Aemi → Header (kept)                  | Auto-hide on scroll-down. |
| `aemi_homepage_header`                         | Customizer → Aemi → Homepage (kept)                | Show the page-like home header. |
| `aemi_homepage_header_custom_title`            | Customizer → Aemi → Homepage (kept)                | Custom title text. |
| `aemi_homepage_header_custom_subtitle`         | Customizer → Aemi → Homepage (kept)                | Custom subtitle text. |
| `aemi_homepage_before`, `aemi_homepage_after`  | Customizer → Aemi → Homepage (kept)                | Pages injected before / after the home content. |
| `aemi_light_scheme_logo`, `aemi_dark_scheme_logo` | Customizer → Aemi → Identity (kept)             | Per-scheme logos. |
| `aemi_site_description`                        | Customizer → Aemi → Identity (kept)                | Long site description. |
| `aemi_type_{type}_{meta}`                      | Customizer → Aemi → Type: {type} (kept)            | Show/hide author, dates, taxonomies, excerpt, sticky badge, progress bar per post type. |
| `aemi_search_button_display`                   | Customizer → Aemi → Search (kept)                  | Show the magnifier toggle in the header. |
| ---                                            | ---                                                | --- |
| `aemi_ga_id`, `aemi_ga_type`                   | **Aemi Companion plugin** → Customizer → Analytics | Companion plugin reads the existing `wp_options` row. Universal Analytics (`aemi_ga_type=analytics`) is no longer supported (UA was retired July 2023). |
| `aemi_bing_meta_tag`, `aemi_bing_meta_tag_id`  | **Aemi Companion plugin** → Customizer → Analytics | Hex-validated at save. |
| `aemi_header_js_code`, `aemi_footer_js_code`   | **Aemi Companion plugin** → Customizer → Custom Scripts | Sanitized properly now (capability-aware: `unfiltered_html` users keep raw, everyone else is filtered through `wp_kses_post`). |
| `aemi_add_meta_tags`, `aemi_meta_description`, etc. | **Aemi Companion plugin** → Customizer → SEO  | All per-post metaboxes (Meta Tags / Open Graph / Twitter Card) moved with their fields. |
| `aemi_add_meta_og`, `aemi_meta_og_*`           | **Aemi Companion plugin** → Customizer → SEO       | Open Graph type now validated against an enum allowlist. |
| `aemi_add_meta_twitter`, `aemi_meta_twitter_*` | **Aemi Companion plugin** → Customizer → SEO       | Twitter Card type now validated against an enum allowlist. |
| ---                                            | ---                                                | --- |
| Theme colour palette (was implicit)            | **`theme.json` → `settings.color.palette`**        | Edit via Site Editor → Styles → Colors. The 2.x palette tokens (`--light-*`, `--dark-*`) are still in the theme CSS, but the block editor now sees them through `theme.json`. |
| Theme font sizes                               | **`theme.json` → `settings.typography.fontSizes`** | xs / s / m / l / xl / 2xl. |
| Theme font families                            | **`theme.json` → `settings.typography.fontFamilies`** | Inter, Inter Display, Fira Code, system. Fonts are self-hosted in 3.0.0 (no more rsms.me / jsdelivr fetches). |
| Theme spacing scale                            | **`theme.json` → `settings.spacing`**              | `customSpacingSize: true` + 7-step rem scale. |
| Theme content width / wide width               | **`theme.json` → `settings.layout`**               | `contentSize: 65ch`, `wideSize: 1024px`. |
| Link colour customisation                      | **`theme.json` → `settings.color.link: true`**     | Replaces `experimental-link-color`. |
| Spacing customisation                          | **`theme.json` → `settings.spacing.customSpacingSize: true`** | Replaces `experimental-custom-spacing`. |
| Custom line-height per block                   | **`theme.json` → `settings.typography.lineHeight: true`** | Replaces `add_theme_support('custom-line-height')`. |
| Custom CSS units per block                     | **`theme.json` → `settings.spacing.units`**        | Replaces `add_theme_support('custom-units')`. |
| Align-wide / wide blocks                       | **`theme.json` → `settings.layout.wideSize`**      | Replaces `add_theme_support('align-wide')`. |

## Removed features

Features that were quietly broken, dangerous, or duplicating WordPress
core have been removed entirely in 3.0.0. They do not move to the
companion plugin; you do not need to take any action other than
expecting the corresponding Customizer field to be gone.

* **`aemi_log` debug helper** — emitted `<script>console.log(...)</script>`
  from PHP. Production code should use PHP `error_log`, not the
  response body.
* **`wp_dequeue_style('wp-block-library')`** — broke the default style
  of every Gutenberg block. Aemi now keeps the core stylesheet and
  layers a small `block-overrides.css` on top.
* **`add_theme_support('experimental-link-color')`**, **`experimental-custom-spacing`**, **`align-wide`**, **`responsive-embeds`**, **`custom-line-height`**, **`custom-units`**, **`site-logo`** — all expressed in `theme.json` now (or implicit in WP 5.9+).
* **Bespoke `script_loader_tag` filters (`aemi_async_scripts*`, `aemi_defer_scripts*`, `aemi_module_scripts*`)** — replaced by the native WP 6.3+ `wp_enqueue_script` `strategy` parameter (lands in P3c).
* **Universal Analytics (`analytics.js`) branch in the analytics module** — UA was retired July 2023. GA4 / gtag.js only.

## How to migrate

```
1. Back up the site (theme files + database).
2. Install Aemi 3.0.0:
     - From WordPress.org: Appearance → Themes → Update.
     - Or upload the 3.0.0 zip via Appearance → Themes → Add New.
3. Install the Aemi Companion plugin:
     - From WordPress.org: Plugins → Add New → search "Aemi Companion".
     - Activate it. Your existing SEO / Analytics / custom-JS values
       become live again immediately.
4. Visit Appearance → Customize once and verify the relocated
   sections are configured the way you expect.
5. Visit Appearance → Editor → Styles to see / tweak the new
   theme.json palette, typography, and spacing tokens.
6. Clear any page cache / CDN.
```

## I lost the SEO / Analytics / custom-JS controls — what now?

Install the [Aemi Companion plugin](plugins/aemi-companion/). It is
free, GPL-3.0-or-later, and ships in the same monorepo. The companion
plugin re-registers the Customizer sections under the same names and
reads the existing `wp_options` rows, so nothing breaks.

## I had a custom child theme that referenced `experimental-link-color` or `wp_dequeue_style('wp-block-library')`

Drop those calls from your child theme. `theme.json` replaces them.
If you must layer additional styling on top of the core block library,
enqueue your stylesheet with `wp-block-library` as a dependency.

## Open a ticket

Migration issues: https://github.com/aemi-dev/aemi-wp/issues

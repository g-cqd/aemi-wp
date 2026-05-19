# Aemi Companion

Companion plugin for the [Aemi WordPress theme](https://github.com/aemi-dev/aemi-wp).

It ships the **plugin-territory** features that used to live in the theme prior to 3.0.0 and that the [WordPress.org Theme Review Team](https://make.wordpress.org/themes/handbook/review/required/) requires to be packaged as a separate plugin:

| Feature | Customizer location |
|---|---|
| SEO meta tags (Description / Author / Keywords) | per-post metabox + Customizer toggle |
| Open Graph meta tags | per-post metabox + Customizer toggle |
| Twitter Card meta tags | per-post metabox + Customizer toggle |
| Google Analytics 4 (gtag.js) | Aemi Companion → Analytics |
| Bing Webmaster verification | Aemi Companion → Analytics |
| Custom header / footer JS | Aemi Companion → Custom Scripts (admins with `unfiltered_html` only) |

## Requirements

- WordPress **6.5** or later
- PHP **8.2** or later

## Installation

```bash
# From the monorepo (development)
cd plugins/aemi-companion
composer install --no-dev

# Copy or symlink into wp-content/plugins/
ln -s "$(pwd)" ../../wp-content/plugins/aemi-companion
```

Or activate via Plugins → Add New once it is in the WordPress.org directory.

## Architecture

```
aemi-companion/
├── aemi-companion.php       Plugin bootstrap (WP header + autoloader)
├── composer.json            PSR-4 autoloader (AemiCompanion\\)
├── readme.txt               WP.org-style readme
├── uninstall.php            Theme-mod and post-meta cleanup
├── src/
│   ├── Plugin.php           Singleton bootstrap; wires the feature classes
│   ├── SEO/
│   │   ├── MetaTags.php     Description / Author / Keywords
│   │   ├── OpenGraph.php    OG meta tags + namespace
│   │   └── TwitterCard.php  Twitter Card meta tags
│   ├── Analytics/
│   │   ├── Gtag.php         GA4 gtag.js (drops legacy analytics.js)
│   │   └── BingSiteVerification.php
│   ├── CustomScripts/
│   │   └── HeaderFooterScripts.php
│   └── Support/
│       ├── PostMetabox.php  Base for SEO metaboxes
│       └── CustomizerSection.php
└── languages/               .pot template
```

The plugin uses PSR-4 autoloading via Composer (with a built-in spl fallback) and is functional standalone — drop it in `wp-content/plugins/` on any WP 6.5+ site.

## License

GPL-3.0-or-later. See [LICENSE](LICENSE).

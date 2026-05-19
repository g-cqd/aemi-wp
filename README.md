# Aemi

* Contributors: @guizillanet
* Requires at least: 6.5
* Tested up to: 6.7
* Requires PHP: 8.2
* Version: 3.0.0
* Stable Tag: 3.0.0
* License: GPL-3.0-or-later
* License URI: <https://www.gnu.org/licenses/gpl-3.0.html>
* Tags: blog, photography, portfolio, one-column, grid-layout, block-styles, custom-background, custom-menu, custom-logo, featured-image-header, featured-images, full-width-template, sticky-post, theme-options, threaded-comments, translation-ready, wide-blocks, accessibility-ready

## Description

Aemi is an aesthetic minimalist WordPress theme. Highly legible, fast, accessibility-ready, GDPR-friendly, Gutenberg/Site-Editor-aware.

3.0.0 is a major release. Highlights:

* Hybrid theme: classic PHP templates retained, with a new `theme.json` v3 exposing palette, typography, spacing, and layout tokens to the block editor.
* Self-hosted variable fonts (Inter, Inter Display, Fira Code). No third-party CDN requests at runtime.
* WCAG 2.2 AA accessibility — keyboard navigation, focus trapping, AA-compliant colour contrast in both schemes.
* Native WordPress 6.5+ asset strategies (`strategy => 'defer'` + `in_footer => true`) replacing 115 lines of bespoke `script_loader_tag` filters.
* A companion plugin (`plugins/aemi-companion/`) hosts SEO, Open Graph, Twitter Card, Analytics, Bing verification, and custom-script features that WordPress.org Theme Review Team considers plugin territory.
* Quality gates: PHPCS (WordPress + Extra + Docs), PHPStan level 5 + phpstan-wordpress, Rector PHP 8.2, PHPUnit + Brain\Monkey, ESLint 9, Stylelint, Prettier, Playwright, Lighthouse CI.

See `UPGRADE.md` for the 2.x → 3.0.0 migration guide and `CHANGELOG.md` for the full changelog.

## Installation

### Set up development environment

```bash
brew install composer oven-sh/bun/bun git
brew install --cask orbstack            # Docker daemon for wp-env

bun install
composer install

bun run env:start                       # boots WordPress with the theme mounted
```

### Run quality gates locally

```bash
composer run check                      # PHPCS + PHPStan + Rector
bun run lint:js                         # ESLint
bun run lint:css                        # Stylelint
composer run test                       # PHPUnit (13 tests, Brain\Monkey)
bun run theme-check                     # WP.org Theme Review compliance
```

### Make a release

```bash
make all
```

Archive file will be in `dist/`.

### Install on a local WordPress instance

```bash
ln -s "$(pwd)/src/" "path/to/your/wordpress/instance/wp-content/themes/aemi"
```

### Install the companion plugin

```bash
ln -s "$(pwd)/plugins/aemi-companion/" "path/to/your/wordpress/instance/wp-content/plugins/aemi-companion"
```

### Upload to a public site

1. In your admin panel, go to **Appearance → Themes** and click **Add New**.
2. Search "Aemi" or upload the 3.0.0 zip from a GitHub release.
3. Click **Install** then **Activate**.
4. Optionally install **Aemi Companion** from **Plugins → Add New** for SEO, Analytics, and custom scripts.

## Project layout

```
aemi-wp/
├── src/                          # WordPress theme (style.css root)
│   ├── theme.json                # design tokens, palette, typography
│   ├── assets/                   # CSS, JS, fonts
│   ├── inc/                      # PHP partials (functions, structure, customizer)
│   └── *.php                     # template hierarchy
├── plugins/
│   └── aemi-companion/           # companion plugin (SEO + analytics + custom scripts)
├── tests/                        # PHPUnit (Brain\Monkey) + Playwright placeholders
├── .github/workflows/            # CI: lint, static, build, codeql, release
├── composer.json, phpcs.xml.dist, phpstan.neon.dist, rector.php, phpunit.xml.dist
├── package.json, bun.lock        # bun workspaces
├── playwright.config.ts, lighthouserc.json
├── CHANGELOG.md, UPGRADE.md, CONTRIBUTING.md, SECURITY.md
└── README.md (this file)
```

## Copyright

Aemi WordPress Theme, Copyright (c) 2018-2026 Guillaume COQUARD.

Aemi is distributed under the terms of the GNU General Public License v3.0 or later.

## License — GNU GPL 3.0 or later

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with this program. If not, see <https://www.gnu.org/licenses/>.

### Bundled third-party resources

All GPL-compatible.

```plain
Inter Typeface, Copyright (c) 2016-2024 The Inter Project Authors
License: SIL Open Font License 1.1
Source: https://github.com/rsms/inter/
```

```plain
Fira Code Typeface, Copyright (c) 2014, The Fira Code Project Authors
License: SIL Open Font License 1.1
Source: https://github.com/tonsky/FiraCode
```

```plain
jsOnlyLightbox Lightbox, Copyright (c) 2014 Felix HAGSPIEL
License: MIT
Source: http://jslightbox.felixhagspiel.de
```

```plain
Bundled screenshot.jpg, Copyright (c) 2018-2026 Guillaume COQUARD
License: CC0 1.0 Universal (CC0 1.0)
Source: https://github.com/aemi-dev/aemi-wp
```

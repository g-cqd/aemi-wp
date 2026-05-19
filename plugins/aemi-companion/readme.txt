=== Aemi Companion ===
Contributors: guizillanet
Tags: seo, open graph, twitter card, analytics, meta tags
Requires at least: 6.5
Tested up to: 6.7
Requires PHP: 8.2
Stable tag: 1.0.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Companion plugin for the Aemi theme. Adds SEO meta tags, Open Graph, Twitter Cards, Analytics, and custom header/footer scripts as opt-in features.

== Description ==

Aemi Companion is the optional plugin counterpart to the Aemi WordPress theme. It hosts the plugin-territory features that used to live inside the theme prior to 3.0.0:

* Per-post **SEO meta tags** (Author, Description, Keywords).
* Per-post **Open Graph** meta tags (title, description, image, type).
* Per-post **Twitter Card** meta tags (card type, site, creator, title, description, image).
* **Google Analytics 4** (gtag.js) integration with `preconnect` resource hint.
* **Bing Webmaster Tools** site verification meta tag.
* **Custom header / footer scripts** Customizer fields, restricted to users with the `unfiltered_html` capability.

The plugin is theme-agnostic but is designed to be friendly to Aemi. Each feature is enabled via the Customizer and turns off cleanly when the option is empty.

== Installation ==

1. In your admin panel, go to Plugins → Add New.
2. Search for "Aemi Companion" and click "Install".
3. Click "Activate".
4. Visit Appearance → Customize and enable the features you need under Aemi Companion.

== Frequently Asked Questions ==

= Do I have to install this with the Aemi theme? =

No — every feature is opt-in. The plugin will not output anything unless you turn the corresponding option on.

= Why are these features in a plugin rather than the theme? =

WordPress.org Theme Review Guidelines require theme-territory and plugin-territory separation. SEO, Open Graph, Twitter Cards, Analytics, and arbitrary script injection are plugin territory.

= Can I inject arbitrary JavaScript? =

Only users with the `unfiltered_html` capability (administrators on single-site, super-admins on multisite) can save unfiltered script bodies. Other users have their input run through `wp_kses_post` first.

== Changelog ==

= 1.0.0 =
* Initial release. Migrated from Aemi theme 2.x → companion plugin 1.0.0.
* Hardened metabox save handlers with `wp_unslash`, type-appropriate sanitizers, and enum allowlists.
* Dropped legacy Universal Analytics (`analytics.js`) branch — GA4 (gtag.js) only.
* Replaced no-op JS sanitizer with capability-gated sanitization.
* Switched custom scripts to `wp_add_inline_script` for proper script-strategy interaction.

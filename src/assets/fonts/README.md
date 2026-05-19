# Aemi — bundled fonts

This directory holds the **self-hosted** variable font files that the
theme references from `src/assets/css/public/fonts.css` and from
`src/theme.json`'s `settings.typography.fontFamilies[].fontFace`.

The font *files themselves* are **not** committed to the repository.
They are GPL-compatible (OFL 1.1) but binary, and the upstream projects
already serve canonical releases. The release artifact (the `.zip`
uploaded to WordPress.org) **must** include them — the install step
below produces a tree that ends up in the shipped zip.

## Required files

| Path | Source | License | Notes |
|---|---|---|---|
| `Inter.var.woff2` | [`rsms/inter` releases](https://github.com/rsms/inter/releases/latest) → `Inter-4.x/web/InterVariable.woff2` | OFL 1.1 | Variable axes: `wght 100..900`, `slnt 0..-10` |
| `InterDisplay.var.woff2` | same release → `Inter-4.x/web/InterDisplay.woff2` (rename) | OFL 1.1 | Display sub-family — same axes |
| `FiraCode-VF.woff2` | [`tonsky/FiraCode` releases](https://github.com/tonsky/FiraCode/releases/latest) → `Fira_Code_v6.x/woff2/FiraCode-VF.woff2` | OFL 1.1 | `wght 300..700` |

Static-weight fallbacks (`Inter-Regular.woff2`, etc.) are *not*
required: variable fonts cover the full weight axis, the CSS uses
`font-weight: 100 900`, and the legacy 86 static `@font-face`
declarations were intentionally removed (audit finding P-04 / E11).

## Install step (manual, one-time per checkout)

```bash
# From the repo root
curl -L -o /tmp/inter.zip \
  https://github.com/rsms/inter/releases/download/v4.0/Inter-4.0.zip
unzip -p /tmp/inter.zip 'Inter-4.0/web/InterVariable.woff2' \
  > src/assets/fonts/Inter.var.woff2
unzip -p /tmp/inter.zip 'Inter-4.0/web/InterVariable-Italic.woff2' \
  > src/assets/fonts/Inter-Italic.var.woff2
unzip -p /tmp/inter.zip 'Inter-4.0/web/InterDisplay.woff2' \
  > src/assets/fonts/InterDisplay.var.woff2 2>/dev/null || true

curl -L -o /tmp/firacode.zip \
  https://github.com/tonsky/FiraCode/releases/download/6.2/Fira_Code_v6.2.zip
unzip -p /tmp/firacode.zip 'woff2/FiraCode-VF.woff2' \
  > src/assets/fonts/FiraCode-VF.woff2
```

The exact upstream version numbers may move; check the *latest* release
on each upstream project when fetching. CI will eventually script this
as a build-time step.

## Why self-hosted?

Loading webfonts from `rsms.me` / `cdn.jsdelivr.net` / `raw.githubusercontent.com`
was the legacy approach and is forbidden by the WordPress.org Theme
Review Team Guidelines and by GDPR (a third-party origin sees the
visitor's IP before consent). Self-hosting also eliminates the cold-
cache TLS handshake to those origins, which the audit measured as ~800
to 1500 ms LCP regression on 4G.

## Attribution

The required NOTICE-style copyright string is present in `readme.txt`
(`== Copyright ==` section) and in the SIL OFL 1.1 license text bundled
upstream.

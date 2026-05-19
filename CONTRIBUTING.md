# Contributing to Aemi

Thanks for considering a contribution. Aemi targets the WordPress.org
public theme directory, which means every change has to pass Theme Review
Team Guidelines, WordPress Coding Standards, accessibility checks, and a
modest performance bar. This guide explains how.

## Quick start

```bash
# 1. Toolchain (one-time per machine)
brew install composer oven-sh/bun/bun git
brew install --cask orbstack   # Docker daemon for wp-env (or Docker Desktop)

# 2. Project setup
bun install
composer install

# 3. Boot a local WordPress with the theme mounted
bun run env:start
# WordPress: http://localhost:8888  (login: admin / password)

# 4. Run the quality gates
composer run check        # PHPCS + PHPStan + Rector
bun run lint:js
bun run lint:css
bun run theme-check       # WP.org Theme Review compliance
```

Stop the local environment with `bun run env:stop`. Reset it with
`bun run env:destroy`.

## Branching model

- `main` — always releasable.
- `wip-<topic>` — work in progress; squash-merged to `main` via PR.
- `release/<version>` — short-lived stabilization branches around a release.
- `hotfix/<topic>` — urgent fixes against the latest tag.

Never push to `main` directly. Open a PR even for one-line fixes.

## Commit messages — Conventional Commits

```
<type>(<scope>): <subject>

<body>

<footer>
```

| Type      | When to use                                                       |
|-----------|-------------------------------------------------------------------|
| feat      | New user-facing capability                                        |
| fix       | Bug fix                                                           |
| perf      | Performance improvement                                           |
| refactor  | Code change with no behavior change                               |
| docs      | Documentation only                                                |
| test      | Add or improve tests                                              |
| chore     | Tooling, deps, repo hygiene                                       |
| ci        | CI/CD pipeline changes                                            |
| build     | Build system, package manifests                                   |
| style     | Formatting, whitespace, code style                                |
| revert    | Revert a previous commit                                          |
| security  | Security fix or hardening                                         |

Breaking changes: append `!` after the type or include a
`BREAKING CHANGE:` footer.

Examples:
```
feat(customizer): add theme.json palette to override schemes
fix(scripts): escape Customizer-supplied header script
security(metabox): verify capability and nonce before saving OG fields
refactor(structure)!: drop legacy Customizer dropdown control
```

## Pull request checklist

Before opening:

- [ ] Branch is rebased on the latest `main`
- [ ] `composer run check` is green
- [ ] `bun run lint:js`, `bun run lint:css` are green
- [ ] `bun run theme-check` reports no errors or warnings
- [ ] If templates changed, manually verified in the dev environment
- [ ] If user-facing behavior changed, updated `readme.txt` and `CHANGELOG.md`
- [ ] If a Customizer setting was added, renamed, or removed, updated the
      migration notes in `UPGRADE.md`
- [ ] Added/updated tests for non-trivial logic

PR titles follow Conventional Commits.

## Coding standards

- PHP: WordPress + WordPress-Extra + WordPress-Docs (enforced by PHPCS).
- JavaScript: `@wordpress/eslint-plugin` recommended (enforced by ESLint).
- CSS: `@wordpress/stylelint-config` (enforced by Stylelint).
- All user-facing strings use the `aemi` text domain.
- All output is escaped at the point of output (`esc_html`, `esc_attr`,
  `esc_url`, `wp_kses_post`, etc.).
- All admin form submissions verify a nonce **and** a capability.
- No SQL by hand. Use `$wpdb->prepare()` if there is no higher-level API.

## Reporting security issues

See `SECURITY.md`. Do **not** open a public issue for a security finding.

## License

By contributing, you agree your work is licensed under GPL-3.0-or-later.

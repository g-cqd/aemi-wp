# Security Policy

## Supported versions

| Version | Status                                              |
|---------|-----------------------------------------------------|
| 3.x     | Supported (active development)                      |
| 2.x     | Receives critical security fixes only until 2027-01 |
| < 2.0   | Unsupported                                         |

## Reporting a vulnerability

Please **do not** open a public GitHub issue for a security finding. Instead,
use one of these private channels:

1. GitHub Security Advisories (preferred):
   https://github.com/aemi-dev/aemi-wp/security/advisories/new
2. Email the maintainer using the contact details in the `style.css` header.

What to include:

- Affected file(s) and line number(s) if known.
- Steps to reproduce, including WordPress version and theme version.
- Proof-of-concept payload if you have one.
- Whether you would like credit in the changelog and advisory.

You should expect:

- Acknowledgement within 72 hours.
- A triage decision within 7 days.
- A coordinated disclosure timeline, typically 90 days from acknowledgement
  or sooner if a patched release is available.

## Out of scope

- Vulnerabilities in WordPress core or in third-party plugins.
- Issues that require the attacker to already have administrator-level
  capabilities such as `unfiltered_html` or `manage_options`, unless the
  finding bypasses a documented permission boundary.
- Self-XSS that requires the user to paste a payload into their own
  browser console.

## Hardening commitments

Each release passes:

- WordPress Coding Standards (PHPCS) with `WordPress`, `WordPress-Extra`,
  and `WordPress-Docs` rule sets.
- PHPStan static analysis with `szepeviktor/phpstan-wordpress`.
- The WordPress.org **Theme Check** plugin without errors.
- GitHub CodeQL (`security-and-quality` query suite).

Output escaping, nonce verification, and capability checks are enforced
by the lint rules and by reviewer guidelines documented in
`CONTRIBUTING.md`.

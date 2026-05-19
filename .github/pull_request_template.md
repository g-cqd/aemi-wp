<!--
PR title MUST follow Conventional Commits, e.g.:
  feat(customizer): add custom palette to theme.json
  fix(scripts): escape Customizer header_script output
  security(metabox): verify capability before saving OG fields
-->

## Summary

<!-- 1–3 sentences. What changes, and why? -->

## Type of change

- [ ] feat — user-facing capability
- [ ] fix — bug fix
- [ ] perf — performance improvement
- [ ] security — security fix or hardening
- [ ] refactor — internal change, no behavior change
- [ ] docs — documentation only
- [ ] test — add or improve tests
- [ ] ci / build / chore — tooling

## Quality gates

- [ ] `composer run check` is green (PHPCS + PHPStan + Rector)
- [ ] `bun run lint:js` is green
- [ ] `bun run lint:css` is green
- [ ] `bun run theme-check` reports no errors and no warnings
- [ ] Manually verified in `npm run env:start`
- [ ] Tests added or updated for non-trivial logic

## User-facing changes

- [ ] `readme.txt` and `CHANGELOG.md` updated
- [ ] `UPGRADE.md` updated if a Customizer setting was added, renamed, or removed
- [ ] Screenshots attached if a visual change is involved

## Breaking change?

- [ ] No
- [ ] Yes — described below with migration notes

<!-- Migration notes if Yes -->

## Related

<!-- Closes #..., refs #... -->

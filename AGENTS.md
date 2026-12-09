# Agent notes

- Composer monorepo; pnpm + turbo only orchestrate. Edit `packages/*/composer.json`,
  then `pnpm workspace:sync` — never hand-edit `packages/*/package.json`.
- `examples/*` are consumer plugins, not packages: synced like packages
  (`../../packages/*` path repo) like any consumer project.
- Namespaces: `Shotcowboystyle\*`, PSR-4. Run `pnpm check:namespaces` after
  moving or renaming classes (a past half-finished rename broke ~80 files silently).
- PHP style is WPCS (tabs, `array()` allowed either way per package phpcs.xml.dist).
- Every bug fix ships with a test in the owning package (`tests/`, phpunit;
  JS tests are plain node scripts in `tests/js/`).
- Nothing is published (no split repos, no Packagist); projects consume
  packages via a Composer path repo to a local clone (README).
- Open findings live in `REVIEW.md`; tick items there.
- Don't commit `vendor/`, package `composer.lock`s, or `.DS_Store`.

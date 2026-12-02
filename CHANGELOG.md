# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

### Changed

- Relicensed the package under the MIT License.
- Adopted PHP 8.5 idioms: `#[\Override]`, `#[\NoDiscard]` on checker results,
  `array_any()` / `array_find_key()`, first-class callables, and `Page` with-ers.
- Flattened the package into the `Fga` namespace: `Fga\ObjectRef`, `Fga\Checker`,
  `Fga\Trace`, and so on.
- Replaced static support helpers with Composer-loaded functions in `src/functions.php`.
- Adopted PSL Type for wire-format validation and PSL Comparison for `ObjectRef`.

## [0.1.0] - 2026-11-30

### Added

- Framework-agnostic `Checker` and `AccessFilter` contracts.
- Immutable FGA value objects, explain traces, and userset trees.
- Typed exception marker and Melange-compatible error types.
- `FakeChecker` testing utility.

# Contributing

## Requirements

- PHP 8.5 or 8.6 with Composer 2
- [just](https://github.com/casey/just) 1.59 or newer
- Docker and Docker Compose (optional; no local PHP is required)

Both PHP versions are supported. Quality checks run on PHP 8.5.

## Setup

```bash
git clone https://github.com/fga-php/fga.git
cd fga
just install
```

With Docker:

```bash
just docker run install
PHP_VERSION=8.6 just docker run install
```

## Commands

| Command | Description |
| --- | --- |
| `just test [mode]` | Run PHPUnit (`prefer-stable` or `prefer-lowest`). |
| `just quality` | Format, lint, analyze, guard, Rector, and validate. |
| `just qa` | Quality checks and both dependency modes. |
| `just docker test-all` | PHPUnit on PHP 8.5 and 8.6, both dependency modes. |
| `just docker qa` | Full Docker QA matrix. |
| `just coverage` | Run coverage with PCOV. |
| `just fix` | Apply Mago fixes and formatting. |

The full matrix before a pull request is `just docker qa`.

## Guidelines

- Every PHP file starts with `declare(strict_types=1);`.
- Follow the Mago PER-CS formatter; run `just fmt`.
- Keep the package dependency-free at runtime.
- Data objects are `final readonly`; contracts are interfaces.
- The package is flat under `src/`; helpers are plain functions in `src/functions.php`.
- Prefer PHP 8.4/8.5 idioms: `new Foo()->bar()`, `#[\Override]`,
  `#[\NoDiscard]` on important results, native `array_*` helpers, and
  `clone($this, [...])` for with-ers. Use `|>` only when it clarifies a chain.
- Add tests for new behavior.
- Do not commit `composer.lock`, `vendor/`, `var/`, or `.composer-cache/`.

## License

MIT. By contributing, you agree that your contributions are licensed under
the same terms as the project.

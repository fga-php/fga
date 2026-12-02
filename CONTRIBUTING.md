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
- Keep runtime dependencies to the PSL modules that are actually used.
- Data objects are `final readonly`; contracts are interfaces.
- Use PSL-style modules: each type lives in its own namespace with a class and a
  `functions.php` file. Functions are loaded by `src/bootstrap.php`.
- Use functions for stateless constructors, parsers, predicates, transformers,
  and serializers. Keep methods for stateful services and interface contracts.
- Public module functions use `snake_case`; classes and interfaces use
  `PascalCase`; methods use `camelCase`.
- Omit the module name from function names when the namespace already provides
  it: `Fga\Check\request()`, `Fga\Access\set()`, `Fga\Testing\fake()`, and
  `Fga\Trace\node_from_array()`. Keep a type qualifier when several types share
  a module, such as `Fga\Check\contextual_tuple()`.
- Annotate public API with `@api` and implementation details with `@internal`.
- Use `namespace\func()` for same-module calls and `use Fga;` for sibling
  modules.
- Functional factories require public constructors. Put validation in the
  constructor, not in a private factory.
- Do not use `clone($page, [...])` from module functions: `readonly` properties
  are `protected(set)`. Build a new object instead.
- Tests mirror the module layout under `tests/Unit`.
- Prefer PHP 8.4/8.5 idioms: `new Foo()->bar()`, `#[\Override]`,
  `#[\NoDiscard]` on important results, native `array_*` helpers, and `|>`
  only when it clarifies a chain.
- Add tests for new behavior.
- Do not commit `composer.lock`, `vendor/`, `var/`, or `.composer-cache/`.

## License

MIT. By contributing, you agree that your contributions are licensed under
the same terms as the project.

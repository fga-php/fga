# FGA PHP

Framework-agnostic contracts and value objects for fine-grained authorization in PHP.

This package defines the vocabulary shared by FGA drivers and integrations:

- `Fga\Checker` for permission checks, bulk checks, lists, explain, and expand.
- `Fga\AccessFilter` for filtering a query by the objects a subject can access.
- `Fga\ObjectRef` for typed objects, subjects, usersets, and wildcards.
- Immutable request and response objects such as `Page`, `ListResult`, `ContextualTuple`, `Trace`, and `UsersetTree`.
- `Fga\FakeChecker` for tests that must not touch a real authorization backend.

The package uses PSL Type for wire-format validation and PSL Comparison for `ObjectRef` ordering. Drivers such as
[`fga-php/melange`](https://github.com/fga-php/melange) implement the contracts.

## Installation

```bash
composer require fga-php/fga
```

## Usage

```php
use Fga;

/** @var Fga\Checker $checker */
$checker = $container->get(Fga\Checker::class);

$alice = Fga\ObjectRef::of('user', 'alice');
$document = Fga\ObjectRef::of('document', '123');

if ($checker->check($alice, 'can_read', $document)) {
    // ...
}
```

Usersets and wildcards use the same encoding as OpenFGA:

```php
Fga\ObjectRef::userset('team', 'eng', 'member'); // team:eng#member
Fga\ObjectRef::wildcard('user');                 // user:*
```

Pages are immutable; use their with-ers to build the next page request:

```php
$next = new Fga\Page(100)->withAfter($cursor);
$smaller = $next->withLimit(25);
```

## Testing

```php
use Fga;

$fake = new Fga\FakeChecker()
    ->allow(Fga\ObjectRef::of('user', 'alice'), 'can_read', Fga\ObjectRef::of('document', '123'));

$fake->check(Fga\ObjectRef::of('user', 'alice'), 'can_read', Fga\ObjectRef::of('document', '123')); // true
$fake->assertChecked(Fga\ObjectRef::of('user', 'alice'), 'can_read', Fga\ObjectRef::of('document', '123'));
```

## License

MIT. See [LICENSE](LICENSE).

# FGA PHP

Framework-agnostic contracts and value objects for fine-grained authorization in PHP.

This package defines the vocabulary shared by FGA drivers and integrations:

- `Fga\Contracts\Checker` for permission checks, bulk checks, lists, explain, and expand.
- `Fga\Contracts\AccessFilter` for filtering a query by the objects a subject can access.
- `Fga\Data\ObjectRef` for typed objects, subjects, usersets, and wildcards.
- Immutable request and response objects such as `Page`, `ListResult`, `ContextualTuple`, `Trace`, and `UsersetTree`.
- `Fga\Testing\FakeChecker` for tests that must not touch a real authorization backend.

`fga-php/fga` has no runtime dependencies. Drivers such as
[`fga-php/melange`](https://github.com/fga-php/melange) implement the contracts.

## Installation

```bash
composer require fga-php/fga
```

## Usage

```php
use Fga\Contracts\Checker;
use Fga\Data\ObjectRef;

/** @var Checker $checker */
$checker = $container->get(Checker::class);

$alice = ObjectRef::of('user', 'alice');
$document = ObjectRef::of('document', '123');

if ($checker->check($alice, 'can_read', $document)) {
    // ...
}
```

Usersets and wildcards use the same encoding as OpenFGA:

```php
ObjectRef::userset('team', 'eng', 'member'); // team:eng#member
ObjectRef::wildcard('user');                 // user:*
```

## Testing

```php
use Fga\Testing\FakeChecker;

$fake = (new FakeChecker())
    ->allow(ObjectRef::of('user', 'alice'), 'can_read', ObjectRef::of('document', '123'));

$fake->check(ObjectRef::of('user', 'alice'), 'can_read', ObjectRef::of('document', '123')); // true
$fake->assertChecked(ObjectRef::of('user', 'alice'), 'can_read', ObjectRef::of('document', '123'));
```

## License

Proprietary. All rights reserved. See [LICENSE](LICENSE).

# FGA PHP

Framework-agnostic contracts and value objects for fine-grained authorization in PHP.

This package defines the vocabulary shared by FGA drivers and integrations:

- `Fga\Checker` for permission checks, bulk checks, lists, explain, and expand.
- `Fga\AccessFilter` for filtering a query by the objects a subject can access.
- `Fga\ObjectRef\ObjectRef` for typed objects, subjects, usersets, and wildcards.
- Immutable request and response objects such as `Fga\Page\Page`,
  `Fga\ListResult\ListResult`, `Fga\Check\ContextualTuple`, `Fga\Trace\Trace`,
  and `Fga\UsersetTree\UsersetTree`.
- `Fga\Testing\FakeChecker` for tests that must not touch a real authorization backend.

The package uses PSL Type for wire-format validation and PSL Comparison for
`ObjectRef` ordering. Drivers such as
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

$alice = Fga\ObjectRef\of('user', 'alice');
$document = Fga\ObjectRef\of('document', '123');

if ($checker->check($alice, 'can_read', $document)) {
    // ...
}
```

Object references can be built from parts or parsed from the wire format:

```php
Fga\ObjectRef\of('document', '123');             // document:123
Fga\ObjectRef\parse('document:123');             // document:123
Fga\ObjectRef\parse('team:eng#member');          // team:eng#member
Fga\ObjectRef\userset('team', 'eng', 'member');  // team:eng#member
Fga\ObjectRef\wildcard('user');                  // user:*

Fga\ObjectRef\is_wildcard(Fga\ObjectRef\wildcard('user')); // true
Fga\ObjectRef\is_userset(Fga\ObjectRef\userset('team', 'eng', 'member')); // true
Fga\ObjectRef\userset_relation(Fga\ObjectRef\userset('team', 'eng', 'member')); // member
```

Pages are immutable; the module functions build modified copies:

```php
$page = Fga\Page\of(100);
$next = Fga\Page\with_after($page, $cursor);
$smaller = Fga\Page\with_limit($next, 25);
```

`Fga\Page\of(null)` returns `null`, which means "no limit".

## Checks and lists

```php
$requests = [
    Fga\Check\request($alice, 'can_read', $document),
    Fga\Check\request($alice, 'can_write', $document),
];

$decisions = $checker->checkBulk($requests);

$result = $checker->listObjects($alice, 'can_read', 'document', $page);

if (Fga\ListResult\has_more($result)) {
    $next = Fga\ListResult\of($result->ids, $result->nextCursor);
}
```

Contextual tuples are built with `Fga\Check\contextual_tuple()`:

```php
$allowed = $checker->check($alice, 'can_read', $document, [
    Fga\Check\contextual_tuple(
        $alice,
        'ip_allowed',
        Fga\ObjectRef\of('network', 'office'),
    ),
]);
```

## Explain and expand

```php
$trace = $checker->explain($alice, 'can_read', $document);
$wire = Fga\Trace\to_array($trace);

$trace = Fga\Trace\from_array($wire);
$users = Fga\UsersetTree\flatten_users($checker->expand($document, 'can_read'));
```

## Access filters

Checkers that implement `Fga\AccessFilter` can express an access query as SQL:

```php
$set = $checker->accessSet($alice, 'can_read', 'document');

$pdo->query("SELECT * FROM documents WHERE id::text IN ({$set->sql})");
```

## Testing

```php
$fake = Fga\Testing\fake()
    ->allow($alice, 'can_read', $document);

$fake->check($alice, 'can_read', $document); // true
$fake->assertChecked($alice, 'can_read', $document);
```

## Functional API

Stateless operations are plain functions grouped by module. Stateful services
such as `Fga\Checker` and the `FakeChecker` builder keep their methods.

You can import the module namespace once:

```php
use Fga;

$alice = Fga\ObjectRef\of('user', 'alice');
$isWildcard = Fga\ObjectRef\is_wildcard($alice);
```

Or import individual functions:

```php
use Fga\ObjectRef\ObjectRef;
use function Fga\ObjectRef\of;
use function Fga\ObjectRef\is_wildcard;

$alice = of('user', 'alice');
$isWildcard = is_wildcard($alice);
```

The functions work well with pipes:

```php
$hasMore = $result |> Fga\ListResult\has_more(...);
$isWildcard = $alice |> Fga\ObjectRef\is_wildcard(...);
```

All package exceptions implement `Fga\Exception\FgaException`.

## License

MIT. See [LICENSE](LICENSE).

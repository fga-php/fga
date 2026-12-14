# FGA PHP

Framework-agnostic contracts and value objects for fine-grained authorization in PHP.

This package defines the vocabulary shared by FGA drivers and integrations:

- `Fga\Evaluator` for single and batch authorization evaluations.
- Optional capability contracts for search, explain, expand, and SQL access filters.
- Immutable request and response objects such as `Fga\Evaluation\EvaluationRequest`,
  `Fga\Evaluation\Decision`, `Fga\Page\PageRequest`, and `Fga\Options\RequestOptions`.
- `Fga\Testing\FakeEvaluator` for tests that must not touch a real authorization backend.

The model is backend-neutral. Melange, OpenFGA, and an AuthZEN adapter can all implement
the same contracts without forcing their vendor-specific features into the core API.

## Installation

```bash
composer require fga-php/fga
```

## Usage

```php
use Fga;

$alice = Fga\Subject\of('user', 'alice');
$document = Fga\Resource\of('document', '123');
$read = Fga\Action\of('can_read');

/** @var Fga\Evaluator $evaluator */
$decision = $evaluator->evaluate(
    Fga\Evaluation\request($alice, $read, $document),
);

if ($decision->allowed) {
    // ...
}
```

`Decision::$context` carries reasons, obligations, or other information supplied by the
driver.

## Subjects, resources, and actions

```php
Fga\Subject\of('user', 'alice');
Fga\Subject\parse('user:alice');
Fga\Subject\userset('team', 'eng', 'member'); // team:eng#member
Fga\Subject\wildcard('user');                  // user:*
Fga\Subject\type('user');                      // subject search filter

Fga\Resource\of('document', '123');
Fga\Resource\parse('document:123');
Fga\Resource\type('document');                 // resource search filter

Fga\Action\of('can_read');
```

Usersets and wildcards are encoded in the subject identifier, matching the OpenFGA wire
format. Userset identifiers are validated as `type:id#relation`: the object ID and relation
must both be non-empty, the object ID cannot contain `#` or be `*`, and the relation must be
a valid FGA relation.

## Batch evaluations

```php
$result = $evaluator->evaluateAll(
    Fga\Evaluation\Batch\request(
        [
            Fga\Evaluation\of($alice, $read, $document),
            Fga\Evaluation\of($alice, Fga\Action\of('can_write'), $document),
        ],
        semantic: Fga\Evaluation\Batch\BatchSemantic::DenyOnFirstDeny,
    ),
);
```

`ExecuteAll` returns every decision. `DenyOnFirstDeny` and `PermitOnFirstPermit` return a
truncated list at the short-circuit point.

## Contextual tuples

```php
$options = Fga\Options\of(
    contextualTuples: [
        Fga\Options\contextual_tuple($alice, 'editor', $document),
    ],
);

$decision = $evaluator->evaluate(
    Fga\Evaluation\request($alice, $read, $document, options: $options),
);
```

Contextual tuples are a first-class FGA feature. Drivers that do not support them must
throw `Fga\Exception\UnsupportedOperation` instead of silently ignoring them.

## Driver-specific options

`RequestOptions::$extensions` is a string-keyed array of
`Fga\Options\RequestExtension` objects. A driver reads and validates its own key.

```php
$options = Fga\Options\of(extensions: [
    'openfga' => new OpenFga\Options(
        consistency: OpenFga\Consistency::HigherConsistency,
    ),
]);
```

Vendor-specific settings such as OpenFGA consistency or authorization model IDs do not
belong in the common contract.

## Search

Drivers may implement one or more search capabilities:

```php
if ($evaluator instanceof Fga\ResourceSearcher) {
    $result = $evaluator->searchResources(
        Fga\Search\resource_request(
            subject: $alice,
            action: $read,
            resource: Fga\Resource\type('document'),
            page: Fga\Page\request(limit: 50),
        ),
    );

    foreach ($result->results as $resource) {
        echo $resource->id;
    }
}
```

- `Fga\SubjectSearcher`
- `Fga\ResourceSearcher`
- `Fga\ActionSearcher`

Pagination uses `Fga\Page\PageRequest` and `Fga\Page\PageInfo`. An empty
`PageInfo::$nextCursor` means the end of the result set.

## Explain and expand

```php
if ($evaluator instanceof Fga\Explainer) {
    $trace = $evaluator->explain(
        Fga\Evaluation\request($alice, $read, $document),
    );
}

if ($evaluator instanceof Fga\Expander) {
    $tree = $evaluator->expand(
        Fga\Expand\request($document, $read),
    );

    $subjects = Fga\UsersetTree\flatten_users($tree);
}
```

`flatten_users()` evaluates the tree and returns a sorted list of direct subject strings.
Union, intersection, and difference nodes are evaluated as set operations over those literal
strings. It does not resolve `computed` or `tuple_to_userset` leaves, and it treats wildcard
or userset subjects such as `user:*` and `team:eng#member` as opaque strings rather than
expanding them. Truncated leaf lists remain truncated. The helper is not an authorization
check; use `Fga\Evaluator` for decisions.

## Access filters

Evaluators that implement `Fga\AccessFilter` can express an access query as SQL:

```php
$set = $evaluator->accessSet(
    $alice,
    $read,
    Fga\Resource\type('document'),
);

$pdo->query("SELECT * FROM documents WHERE id::text IN ({$set->sql})", $set->bindings);
```

## Testing

```php
$fake = Fga\Testing\fake()
    ->allow($alice, $read, $document);

$fake->evaluate(Fga\Evaluation\request($alice, $read, $document))->allowed; // true
$fake->assertEvaluated($alice, $read, $document);
```

`FakeEvaluator` implements every capability contract, records evaluations, and can be
configured with search results, explain traces, expand trees, and access sets.

## Functional API

Stateless operations are plain functions grouped by module. Stateful services such as
`Fga\Evaluator` keep their methods.

```php
use Fga;

$alice = Fga\Subject\of('user', 'alice');
$isWildcard = Fga\Subject\is_wildcard($alice);
```

Each module has a `functions.php` file loaded by Composer.

All package exceptions implement `Fga\Exception\FgaException`.

## License

MIT. See [LICENSE](LICENSE).

# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

## [0.4.0] - 2026-12-14

### Changed

- Split batch evaluation into the `Fga\Evaluation\Batch` submodule. `BatchRequest`,
  `BatchResult`, `BatchSemantic`, and `Fga\Evaluation\Batch\request()`/`result()` replace
  `EvaluationsRequest`, `EvaluationsResult`, `EvaluationsSemantic`, and
  `Fga\Evaluation\batch()`/`result()`. `BatchResult::$decisions` replaces
  `EvaluationsResult::$evaluations`.
- Renamed `Decision::$decision` to `Decision::$allowed`.

### Fixed

- `Fga\UsersetTree\flatten_users()` now evaluates intersection and difference nodes
  correctly instead of unioning every branch and ignoring the subtract side. The helper
  documents that wildcard/userset subjects are compared literally and that computed or
  tuple-to-userset leaves are not resolved.
- `Fga\Subject\of()`, `Fga\Subject\parse()`, and `Fga\Subject\userset()` now reject
  malformed userset references, including empty object IDs or relations, multiple
  separators, invalid relation names, and wildcard object IDs.
  `Fga\Subject\userset_relation()` now returns `null` for malformed identifiers.

## [0.3.1] - 2026-12-08

### Changed

- Refined PHPDoc types for non-empty identifiers and action names, non-negative pagination
  and expand values, typed trace and userset values, and exact serialization shapes.
- Moved runtime validation into the module factory and parser functions (`of`, `parse`,
  `userset`, `wildcard`, `request`, `info`, and `set`). Value object constructors keep their
  promoted properties and now describe already-validated values.

## [0.3.0] - 2026-12-07

### Changed

- Replaced `Fga\Checker` with `Fga\Evaluator`, with `evaluate()` and `evaluateAll()`
  returning `Decision` and `EvaluationsResult` objects.
- Replaced `Fga\ObjectRef` with `Fga\Subject` and `Fga\Resource`; usersets and wildcards
  are now subject helpers.
- Added `Fga\Action`, `Fga\Evaluation`, `Fga\Options\RequestOptions`, and
  `Fga\Options\ContextualTuple` as first-class FGA concepts.
- Added the `SubjectSearcher`, `ResourceSearcher`, `ActionSearcher`, `Explainer`,
  `Expander`, and `AccessFilter` capability contracts.
- Added `Fga\Page\PageRequest` and `Fga\Page\PageInfo` for cursor pagination.
- Added `Fga\Testing\FakeEvaluator` and renamed the testing factory to
  `Fga\Testing\fake()`.
- Added driver-specific request extensions through
  `Fga\Options\RequestExtension`.

### Removed

- `Fga\Checker`
- `Fga\ObjectRef\ObjectRef`
- `Fga\Check\CheckRequest`, `Fga\Check\ContextualTuple`, and the `Fga\Check` module
- `Fga\ListResult\ListResult` and the `Fga\ListResult` module
- `Fga\Page\Page` and its cursor helper functions
- `Fga\Testing\FakeChecker`

## [0.2.0] - 2026-12-02

### Changed

- Reorganized the package into PSL-style modules: each type lives in its own
  namespace with a class and a `functions.php` module file.
- Replaced static constructors and convenience methods with module functions,
  such as `Fga\ObjectRef\of()` and `Fga\Page\with_after()`.
- Simplified module function names where the namespace already provides context:
  `Fga\Check\request()`, `Fga\Access\set()`, `Fga\Testing\fake()`, and the
  `Fga\Trace\node_*` / `tuple_*` / `subject_*` helpers.
- Added `src/bootstrap.php` and Composer `files` autoloading for module functions.
- Moved runtime exceptions to `Fga\Exception` and the testing fake to
  `Fga\Testing`.
- Moved PSL Type wire shapes to the internal `Fga\Internal\Type` module.
- Kept `Fga\Checker` and `Fga\AccessFilter` as the root contracts.

### Breaking

The public API is a clean break. There are no aliases or method shims.

| Before | After |
|---|---|
| `Fga\ObjectRef` | `Fga\ObjectRef\ObjectRef` |
| `Fga\ObjectRef::of()` | `Fga\ObjectRef\of()` |
| `Fga\ObjectRef::parse()` | `Fga\ObjectRef\parse()` |
| `Fga\ObjectRef::userset()` | `Fga\ObjectRef\userset()` |
| `Fga\ObjectRef::wildcard()` | `Fga\ObjectRef\wildcard()` |
| `->isWildcard()` | `Fga\ObjectRef\is_wildcard()` |
| `->isUserset()` | `Fga\ObjectRef\is_userset()` |
| `->usersetRelation()` | `Fga\ObjectRef\userset_relation()` |
| `Fga\Page` | `Fga\Page\Page` |
| `Fga\Page::of()` | `Fga\Page\of()` |
| `->withAfter()` | `Fga\Page\with_after()` |
| `->withLimit()` | `Fga\Page\with_limit()` |
| `Fga\ListResult` | `Fga\ListResult\ListResult` |
| `->hasMore()` | `Fga\ListResult\has_more()` |
| `->isEmpty()` | `Fga\ListResult\is_empty()` |
| `Fga\CheckRequest` | `Fga\Check\CheckRequest` |
| `new CheckRequest(...)` | `Fga\Check\request(...)` |
| `Fga\ContextualTuple` | `Fga\Check\ContextualTuple` |
| `new ContextualTuple(...)` | `Fga\Check\contextual_tuple(...)` |
| `Fga\AccessSet` | `Fga\Access\AccessSet` |
| `new AccessSet(...)` | `Fga\Access\set(...)` |
| `Fga\Trace` | `Fga\Trace\Trace` |
| `Fga\Trace::fromArray()` | `Fga\Trace\from_array()` |
| `->toArray()` | `Fga\Trace\to_array()` |
| `Fga\TraceNode` | `Fga\Trace\TraceNode` |
| `Fga\TraceNode::fromArray()` | `Fga\Trace\node_from_array()` |
| `Fga\TraceNode::toArray()` | `Fga\Trace\node_to_array()` |
| `Fga\TupleRef` | `Fga\Trace\TupleRef` |
| `Fga\TupleRef::fromArray()` | `Fga\Trace\tuple_from_array()` |
| `Fga\TupleRef::toArray()` | `Fga\Trace\tuple_to_array()` |
| `Fga\SubjectRef` | `Fga\Trace\SubjectRef` |
| `Fga\SubjectRef::fromArray()` | `Fga\Trace\subject_from_array()` |
| `Fga\SubjectRef::toArray()` | `Fga\Trace\subject_to_array()` |
| `Fga\UsersetTree` | `Fga\UsersetTree\UsersetTree` |
| `Fga\UsersetTree::fromArray()` | `Fga\UsersetTree\from_array()` |
| `->flattenUsers()` | `Fga\UsersetTree\flatten_users()` |
| `Fga\UsersetTreeNode` | `Fga\UsersetTree\UsersetTreeNode` |
| `Fga\Leaf` | `Fga\UsersetTree\Leaf` |
| `Fga\Nodes` | `Fga\UsersetTree\Nodes` |
| `Fga\Difference` | `Fga\UsersetTree\Difference` |
| `Fga\Computed` | `Fga\UsersetTree\Computed` |
| `Fga\TupleToUserset` | `Fga\UsersetTree\TupleToUserset` |
| `Fga\Users` | `Fga\UsersetTree\Users` |
| `Fga\FakeChecker` | `Fga\Testing\FakeChecker` |
| `Fga\FgaException` | `Fga\Exception\FgaException` |
| `Fga\InvalidContextualTuple` | `Fga\Exception\InvalidContextualTuple` |
| `Fga\MissingFunction` | `Fga\Exception\MissingFunction` |
| `Fga\MissingTuplesView` | `Fga\Exception\MissingTuplesView` |
| `Fga\QueryFailed` | `Fga\Exception\QueryFailed` |
| `Fga\RelationNotExposed` | `Fga\Exception\RelationNotExposed` |
| `Fga\ResolutionTooComplex` | `Fga\Exception\ResolutionTooComplex` |
| `Fga\UnsupportedOperation` | `Fga\Exception\UnsupportedOperation` |
| `Fga\Checker` | stays `Fga\Checker` |
| `Fga\AccessFilter` | stays `Fga\AccessFilter` |

## [0.1.0] - 2026-11-30

### Added

- Framework-agnostic `Checker` and `AccessFilter` contracts.
- Immutable FGA value objects, explain traces, and userset trees.
- Typed exception marker and Melange-compatible error types.
- `FakeChecker` testing utility.

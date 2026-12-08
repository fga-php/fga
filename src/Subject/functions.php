<?php

declare(strict_types=1);

namespace Fga\Subject;

use Fga;
use InvalidArgumentException;

use function sprintf;
use function strlen;
use function strpos;
use function substr;

/**
 * Create a subject from a type and identifier.
 *
 * Identifiers containing `#` are validated as usersets.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function of(string $type, string|int $id, array $properties = []): Subject
{
    return new Subject(Fga\Internal\Validation\type($type), Fga\Internal\Validation\subject_id($id), $properties);
}

/**
 * Parse a `type:id` subject reference.
 *
 * Userset suffixes are validated as `id#relation`.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function parse(string $value, array $properties = []): Subject
{
    $separator = strpos($value, ':');

    if ($separator === false || $separator === 0 || $separator === (strlen($value) - 1)) {
        throw new InvalidArgumentException(sprintf('Invalid FGA subject reference "%s"; expected "type:id".', $value));
    }

    return new Subject(
        Fga\Internal\Validation\type(substr($value, 0, $separator)),
        Fga\Internal\Validation\subject_id(substr($value, $separator + 1)),
        $properties,
    );
}

/**
 * Create a subject type for a search request.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function type(string $type, array $properties = []): SubjectType
{
    return new SubjectType(Fga\Internal\Validation\type($type), $properties);
}

/**
 * Create a userset subject (`type:id#relation`).
 *
 * The object ID cannot be empty, contain `#`, or be `*`.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function userset(string $type, string|int $id, string $relation, array $properties = []): Subject
{
    return new Subject(
        Fga\Internal\Validation\type($type),
        Fga\Internal\Validation\userset_id($id, $relation),
        $properties,
    );
}

/**
 * Create a wildcard subject (`type:*`).
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function wildcard(string $type, array $properties = []): Subject
{
    return new Subject(Fga\Internal\Validation\type($type), '*', $properties);
}

/**
 * Whether the subject is a wildcard.
 *
 * @assert-if-true '*' $subject->id
 *
 * @api
 */
function is_wildcard(Subject $subject): bool
{
    return $subject->id === '*';
}

/**
 * Whether the subject is a userset.
 *
 * @api
 */
function is_userset(Subject $subject): bool
{
    return namespace\userset_relation($subject) !== null;
}

/**
 * The userset relation encoded in the identifier, if any.
 *
 * Returns `null` for plain, wildcard, or malformed identifiers.
 *
 * @api
 */
function userset_relation(Subject $subject): ?string
{
    return Fga\Internal\Validation\userset_relation_from_id($subject->id);
}

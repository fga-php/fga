<?php

declare(strict_types=1);

namespace Fga\ObjectRef;

use InvalidArgumentException;

use function preg_match;
use function sprintf;
use function strlen;
use function strpos;
use function strrpos;
use function substr;

/**
 * Create an object reference from a type and identifier.
 *
 * @api
 */
function of(string $type, string|int $id): ObjectRef
{
    return new ObjectRef($type, (string) $id);
}

/**
 * Parse a `type:id` reference.
 *
 * @api
 */
function parse(string $value): ObjectRef
{
    $separator = strpos($value, ':');

    if ($separator === false || $separator === 0 || $separator === (strlen($value) - 1)) {
        throw new InvalidArgumentException(sprintf('Invalid FGA object reference "%s"; expected "type:id".', $value));
    }

    return new ObjectRef(substr($value, 0, $separator), substr($value, $separator + 1));
}

/**
 * Create a userset reference (`type:id#relation`).
 *
 * @api
 */
function userset(string $type, string|int $id, string $relation): ObjectRef
{
    if (!namespace\valid_relation($relation)) {
        throw new InvalidArgumentException(sprintf('Invalid FGA relation "%s".', $relation));
    }

    return new ObjectRef($type, $id . '#' . $relation);
}

/**
 * Create a wildcard reference (`type:*`).
 *
 * @api
 */
function wildcard(string $type): ObjectRef
{
    return new ObjectRef($type, '*');
}

/**
 * Whether the reference is a wildcard.
 *
 * @api
 */
function is_wildcard(ObjectRef $ref): bool
{
    return $ref->id === '*';
}

/**
 * Whether the reference is a userset.
 *
 * @api
 */
function is_userset(ObjectRef $ref): bool
{
    return namespace\userset_relation($ref) !== null;
}

/**
 * The userset relation encoded in the identifier, if any.
 *
 * @api
 */
function userset_relation(ObjectRef $ref): ?string
{
    $separator = strrpos($ref->id, '#');

    if ($separator === false) {
        return null;
    }

    return substr($ref->id, $separator + 1);
}

/**
 * @internal
 */
function valid_relation(string $relation): bool
{
    return preg_match('/\A[A-Za-z0-9_.-]+\z/', $relation) === 1;
}

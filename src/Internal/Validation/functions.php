<?php

declare(strict_types=1);

namespace Fga\Internal\Validation;

use InvalidArgumentException;
use Psl\Type;
use Psl\Type\Exception\CoercionException;

use function preg_match;
use function sprintf;
use function str_contains;
use function strlen;
use function strpos;
use function substr;

use const PHP_INT_MAX;

/**
 * @internal
 *
 * @return non-empty-string
 */
function non_empty_string(string $value, string $message): string
{
    if (!Type\non_empty_string()->matches($value)) {
        throw new InvalidArgumentException($message);
    }

    return $value;
}

/**
 * @internal
 *
 * @return non-empty-string
 */
function type(string $type): string
{
    $type = namespace\non_empty_string($type, sprintf('Invalid FGA object type "%s".', $type));

    if (preg_match('/\A[A-Za-z0-9_.-]+\z/', $type) !== 1) {
        throw new InvalidArgumentException(sprintf('Invalid FGA object type "%s".', $type));
    }

    return $type;
}

/**
 * @internal
 *
 * @return non-empty-string
 */
function id(string|int $id): string
{
    try {
        return Type\non_empty_string()->coerce($id);
    } catch (CoercionException $exception) {
        throw new InvalidArgumentException('The FGA object ID cannot be empty.', 0, $exception);
    }
}

/**
 * @internal
 */
function valid_relation(string $relation): bool
{
    return preg_match('/\A[A-Za-z0-9_.-]+\z/', $relation) === 1;
}

/**
 * @internal
 *
 * @return non-empty-string
 */
function relation(string $relation): string
{
    $relation = namespace\non_empty_string($relation, sprintf('Invalid FGA relation "%s".', $relation));

    if (!namespace\valid_relation($relation)) {
        throw new InvalidArgumentException(sprintf('Invalid FGA relation "%s".', $relation));
    }

    return $relation;
}

/**
 * @internal
 *
 * The relation encoded in a `type:id#relation` subject identifier, if valid.
 */
function userset_relation_from_id(string $id): ?string
{
    $separator = strpos($id, '#');

    if ($separator === false || $separator === 0 || $separator === (strlen($id) - 1)) {
        return null;
    }

    if (strpos($id, '#', $separator + 1) !== false) {
        return null;
    }

    $objectId = substr($id, 0, $separator);
    $relation = substr($id, $separator + 1);

    if ($objectId === '*' || !namespace\valid_relation($relation)) {
        return null;
    }

    return $relation;
}

/**
 * @internal
 *
 * @return non-empty-string
 */
function subject_id(string|int $id): string
{
    $id = namespace\id($id);

    if (!str_contains($id, '#')) {
        return $id;
    }

    if (namespace\userset_relation_from_id($id) === null) {
        throw new InvalidArgumentException(sprintf('Invalid FGA userset reference "%s".', $id));
    }

    return $id;
}

/**
 * @internal
 *
 * @return non-empty-string
 */
function userset_id(string|int $id, string $relation): string
{
    $id = namespace\id($id);

    if ($id === '*' || str_contains($id, '#')) {
        throw new InvalidArgumentException(sprintf('Invalid FGA userset object ID "%s".', $id));
    }

    return $id . '#' . namespace\relation($relation);
}

/**
 * @internal
 *
 * @return int<0, max>
 */
function non_negative_int(int $value, string $message): int
{
    if (!Type\int_range(0, PHP_INT_MAX)->matches($value)) {
        throw new InvalidArgumentException($message);
    }

    return $value;
}

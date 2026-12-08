<?php

declare(strict_types=1);

namespace Fga\Internal\Validation;

use InvalidArgumentException;
use Psl\Type;
use Psl\Type\Exception\CoercionException;

use function preg_match;
use function sprintf;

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
 *
 * @return non-empty-string
 */
function relation(string $relation): string
{
    $relation = namespace\non_empty_string($relation, sprintf('Invalid FGA relation "%s".', $relation));

    if (preg_match('/\A[A-Za-z0-9_.-]+\z/', $relation) !== 1) {
        throw new InvalidArgumentException(sprintf('Invalid FGA relation "%s".', $relation));
    }

    return $relation;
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

<?php

declare(strict_types=1);

namespace Fga\Internal\Validation;

use InvalidArgumentException;

use function preg_match;
use function sprintf;

/**
 * @internal
 */
function type(string $type): void
{
    if (preg_match('/\A[A-Za-z0-9_.-]+\z/', $type) !== 1) {
        throw new InvalidArgumentException(sprintf('Invalid FGA object type "%s".', $type));
    }
}

/**
 * @internal
 */
function id(string $id): void
{
    if ($id === '') {
        throw new InvalidArgumentException('The FGA object ID cannot be empty.');
    }
}

/**
 * @internal
 */
function relation(string $relation): void
{
    if (preg_match('/\A[A-Za-z0-9_.-]+\z/', $relation) !== 1) {
        throw new InvalidArgumentException(sprintf('Invalid FGA relation "%s".', $relation));
    }
}

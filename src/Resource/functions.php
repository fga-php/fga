<?php

declare(strict_types=1);

namespace Fga\Resource;

use Fga;
use InvalidArgumentException;

use function sprintf;
use function strlen;
use function strpos;
use function substr;

/**
 * Create a resource from a type and identifier.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function of(string $type, string|int $id, array $properties = []): Resource
{
    return new Resource(Fga\Internal\Validation\type($type), Fga\Internal\Validation\id($id), $properties);
}

/**
 * Parse a `type:id` resource reference.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function parse(string $value, array $properties = []): Resource
{
    $separator = strpos($value, ':');

    if ($separator === false || $separator === 0 || $separator === (strlen($value) - 1)) {
        throw new InvalidArgumentException(sprintf('Invalid FGA resource reference "%s"; expected "type:id".', $value));
    }

    return new Resource(
        Fga\Internal\Validation\type(substr($value, 0, $separator)),
        Fga\Internal\Validation\id(substr($value, $separator + 1)),
        $properties,
    );
}

/**
 * Create a resource type for a search request.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function type(string $type, array $properties = []): ResourceType
{
    return new ResourceType(Fga\Internal\Validation\type($type), $properties);
}

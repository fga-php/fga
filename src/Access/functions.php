<?php

declare(strict_types=1);

namespace Fga\Access;

use Fga;

use function array_values;

/**
 * Create an access set.
 *
 * @param array<int, mixed> $bindings
 *
 * @api
 */
function set(string $sql, array $bindings = []): AccessSet
{
    return new AccessSet(
        Fga\Internal\Validation\non_empty_string($sql, 'The access set SQL cannot be empty.'),
        array_values($bindings),
    );
}

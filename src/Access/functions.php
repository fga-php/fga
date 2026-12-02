<?php

declare(strict_types=1);

namespace Fga\Access;

/**
 * Create an access set.
 *
 * @param array<int, mixed> $bindings
 *
 * @api
 */
function access_set(string $sql, array $bindings = []): AccessSet
{
    return new AccessSet($sql, $bindings);
}

<?php

declare(strict_types=1);

namespace Fga\Access;

/**
 * A SQL subquery that returns the accessible object IDs.
 *
 * @api
 */
final readonly class AccessSet
{
    /**
     * @param string $sql subquery returning a single `object_id` text column
     * @param array<int, mixed> $bindings positional `?` bindings
     */
    public function __construct(
        public string $sql,
        public array $bindings = [],
    ) {}
}

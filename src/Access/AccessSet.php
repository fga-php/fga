<?php

declare(strict_types=1);

namespace Fga\Access;

/**
 * A SQL subquery that returns the accessible object IDs.
 *
 * Prefer `Fga\Access\set()` when validating untrusted input.
 *
 * @api
 */
final readonly class AccessSet
{
    /**
     * @param non-empty-string $sql subquery returning a single `object_id` text column
     * @param list<mixed> $bindings positional `?` bindings
     */
    public function __construct(
        public string $sql,
        public array $bindings = [],
    ) {}
}

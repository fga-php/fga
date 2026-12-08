<?php

declare(strict_types=1);

namespace Fga\Page;

/**
 * Pagination metadata returned by a search request.
 *
 * An empty `nextCursor` means the end of the result set.
 *
 * Prefer `Fga\Page\info()` when validating untrusted input.
 *
 * @api
 */
final readonly class PageInfo
{
    /**
     * @param int<0, max>|null $count
     * @param int<0, max>|null $total
     * @param array<string, mixed> $properties
     */
    public function __construct(
        public string $nextCursor,
        public ?int $count = null,
        public ?int $total = null,
        public array $properties = [],
    ) {}
}

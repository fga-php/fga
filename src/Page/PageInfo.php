<?php

declare(strict_types=1);

namespace Fga\Page;

use InvalidArgumentException;

/**
 * Pagination metadata returned by a search request.
 *
 * An empty `nextCursor` means the end of the result set.
 *
 * @api
 */
final readonly class PageInfo
{
    /**
     * @param array<string, mixed> $properties
     */
    public function __construct(
        public string $nextCursor,
        public ?int $count = null,
        public ?int $total = null,
        public array $properties = [],
    ) {
        if ($count !== null && $count < 0) {
            throw new InvalidArgumentException('The page count cannot be negative.');
        }

        if ($total !== null && $total < 0) {
            throw new InvalidArgumentException('The page total cannot be negative.');
        }
    }
}

<?php

declare(strict_types=1);

namespace Fga\Page;

use InvalidArgumentException;

/**
 * Cursor pagination options for a search request.
 *
 * @api
 */
final readonly class PageRequest
{
    /**
     * @param array<string, mixed> $properties
     */
    public function __construct(
        public ?string $cursor = null,
        public ?int $limit = null,
        public array $properties = [],
    ) {
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('The page limit cannot be negative.');
        }
    }
}

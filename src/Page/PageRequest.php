<?php

declare(strict_types=1);

namespace Fga\Page;

/**
 * Cursor pagination options for a search request.
 *
 * Prefer `Fga\Page\request()` when validating untrusted input.
 *
 * @api
 */
final readonly class PageRequest
{
    /**
     * @param int<0, max>|null $limit
     * @param array<string, mixed> $properties
     */
    public function __construct(
        public ?string $cursor = null,
        public ?int $limit = null,
        public array $properties = [],
    ) {}
}

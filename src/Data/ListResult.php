<?php

declare(strict_types=1);

namespace Fga\Data;

/**
 * One page of object or subject IDs.
 */
final readonly class ListResult
{
    /**
     * @param list<string> $ids
     */
    public function __construct(
        public array $ids,
        public ?string $nextCursor = null,
    ) {}

    public function hasMore(): bool
    {
        return $this->nextCursor !== null;
    }

    public function isEmpty(): bool
    {
        return $this->ids === [];
    }
}

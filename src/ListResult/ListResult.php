<?php

declare(strict_types=1);

namespace Fga\ListResult;

/**
 * One page of object or subject IDs.
 *
 * @api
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
}

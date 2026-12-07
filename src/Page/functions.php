<?php

declare(strict_types=1);

namespace Fga\Page;

/**
 * Create a page request.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function request(?string $cursor = null, ?int $limit = null, array $properties = []): PageRequest
{
    return new PageRequest($cursor, $limit, $properties);
}

/**
 * Create page metadata.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function info(string $nextCursor, ?int $count = null, ?int $total = null, array $properties = []): PageInfo
{
    return new PageInfo($nextCursor, $count, $total, $properties);
}

/**
 * Whether another page is available.
 *
 * @api
 */
function has_more(PageInfo $page): bool
{
    return $page->nextCursor !== '';
}

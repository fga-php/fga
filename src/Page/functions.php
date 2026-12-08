<?php

declare(strict_types=1);

namespace Fga\Page;

use Fga;

/**
 * Create a page request.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function request(?string $cursor = null, ?int $limit = null, array $properties = []): PageRequest
{
    return new PageRequest(
        $cursor,
        $limit === null ? null : Fga\Internal\Validation\non_negative_int($limit, 'The page limit cannot be negative.'),
        $properties,
    );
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
    return new PageInfo(
        $nextCursor,
        $count === null ? null : Fga\Internal\Validation\non_negative_int($count, 'The page count cannot be negative.'),
        $total === null ? null : Fga\Internal\Validation\non_negative_int($total, 'The page total cannot be negative.'),
        $properties,
    );
}

/**
 * Whether another page is available.
 *
 * @assert-if-true non-empty-string $page->nextCursor
 * @assert-if-false '' $page->nextCursor
 *
 * @api
 */
function has_more(PageInfo $page): bool
{
    return $page->nextCursor !== '';
}

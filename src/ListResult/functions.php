<?php

declare(strict_types=1);

namespace Fga\ListResult;

/**
 * Create a list result.
 *
 * @param list<string> $ids
 *
 * @api
 */
function of(array $ids, ?string $nextCursor = null): ListResult
{
    return new ListResult($ids, $nextCursor);
}

/**
 * Whether the result has another page.
 *
 * @api
 */
function has_more(ListResult $result): bool
{
    return $result->nextCursor !== null;
}

/**
 * Whether the result contains no IDs.
 *
 * @api
 */
function is_empty(ListResult $result): bool
{
    return $result->ids === [];
}

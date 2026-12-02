<?php

declare(strict_types=1);

namespace Fga\Page;

/**
 * Create a page, or no page when the limit is null.
 *
 * @api
 */
function of(?int $limit, ?string $after = null): ?Page
{
    if ($limit === null) {
        return null;
    }

    return new Page($limit, $after);
}

/**
 * Return a copy of the page with a new cursor.
 *
 * @api
 */
function with_after(Page $page, ?string $after): Page
{
    return new Page($page->limit, $after);
}

/**
 * Return a copy of the page with a new limit.
 *
 * @api
 */
function with_limit(Page $page, int $limit): Page
{
    return new Page($limit, $page->after);
}

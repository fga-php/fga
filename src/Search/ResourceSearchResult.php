<?php

declare(strict_types=1);

namespace Fga\Search;

use Fga\Page\PageInfo;
use Fga\Resource\Resource;

/**
 * The resources returned by a resource search.
 *
 * @api
 */
final readonly class ResourceSearchResult
{
    /**
     * @param list<Resource> $results
     * @param array<string, mixed> $context
     */
    public function __construct(
        public array $results,
        public ?PageInfo $page = null,
        public array $context = [],
    ) {}
}

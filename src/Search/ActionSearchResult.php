<?php

declare(strict_types=1);

namespace Fga\Search;

use Fga\Action\Action;
use Fga\Page\PageInfo;

/**
 * The actions returned by an action search.
 *
 * @api
 */
final readonly class ActionSearchResult
{
    /**
     * @param list<Action> $results
     * @param array<string, mixed> $context
     */
    public function __construct(
        public array $results,
        public ?PageInfo $page = null,
        public array $context = [],
    ) {}
}

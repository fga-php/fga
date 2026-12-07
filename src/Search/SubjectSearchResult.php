<?php

declare(strict_types=1);

namespace Fga\Search;

use Fga\Page\PageInfo;
use Fga\Subject\Subject;

/**
 * The subjects returned by a subject search.
 *
 * @api
 */
final readonly class SubjectSearchResult
{
    /**
     * @param list<Subject> $results
     * @param array<string, mixed> $context
     */
    public function __construct(
        public array $results,
        public ?PageInfo $page = null,
        public array $context = [],
    ) {}
}

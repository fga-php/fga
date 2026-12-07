<?php

declare(strict_types=1);

namespace Fga\Search;

use Fga\Options\RequestOptions;
use Fga\Page\PageRequest;
use Fga\Resource\Resource;
use Fga\Subject\Subject;

/**
 * A request for the actions a subject may perform on a resource.
 *
 * @api
 */
final readonly class ActionSearchRequest
{
    /**
     * @param array<string, mixed> $context
     */
    public function __construct(
        public Subject $subject,
        public Resource $resource,
        public array $context = [],
        public RequestOptions $options = new RequestOptions(),
        public ?PageRequest $page = null,
    ) {}
}

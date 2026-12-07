<?php

declare(strict_types=1);

namespace Fga\Search;

use Fga\Action\Action;
use Fga\Options\RequestOptions;
use Fga\Page\PageRequest;
use Fga\Resource\ResourceType;
use Fga\Subject\Subject;

/**
 * A request for the resources a subject may access.
 *
 * @api
 */
final readonly class ResourceSearchRequest
{
    /**
     * @param array<string, mixed> $context
     */
    public function __construct(
        public Subject $subject,
        public Action $action,
        public ResourceType $resource,
        public array $context = [],
        public RequestOptions $options = new RequestOptions(),
        public ?PageRequest $page = null,
    ) {}
}

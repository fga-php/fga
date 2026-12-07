<?php

declare(strict_types=1);

namespace Fga\Search;

use Fga\Action\Action;
use Fga\Options\RequestOptions;
use Fga\Page\PageRequest;
use Fga\Resource\Resource;
use Fga\Subject\SubjectType;

/**
 * A request for the subjects that may perform an action on a resource.
 *
 * @api
 */
final readonly class SubjectSearchRequest
{
    /**
     * @param array<string, mixed> $context
     */
    public function __construct(
        public SubjectType $subject,
        public Action $action,
        public Resource $resource,
        public array $context = [],
        public RequestOptions $options = new RequestOptions(),
        public ?PageRequest $page = null,
    ) {}
}

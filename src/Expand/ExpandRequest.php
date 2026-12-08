<?php

declare(strict_types=1);

namespace Fga\Expand;

use Fga\Action\Action;
use Fga\Options\RequestOptions;
use Fga\Resource\Resource;

/**
 * A request to expand a resource action into a userset tree.
 *
 * Prefer `Fga\Expand\request()` when validating untrusted input.
 *
 * @api
 */
final readonly class ExpandRequest
{
    /**
     * @param int<0, max>|null $maxLeaf
     */
    public function __construct(
        public Resource $resource,
        public Action $action,
        public ?string $subjectType = null,
        public ?int $maxLeaf = null,
        public RequestOptions $options = new RequestOptions(),
    ) {}
}

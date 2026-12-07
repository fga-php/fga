<?php

declare(strict_types=1);

namespace Fga\Options;

use Fga\Action\Action;
use Fga\Resource\Resource;
use Fga\Subject\Subject;

/**
 * A temporary relationship tuple supplied for a single request.
 *
 * @api
 */
final readonly class ContextualTuple
{
    public function __construct(
        public Subject $subject,
        public Action $action,
        public Resource $resource,
    ) {}
}

<?php

declare(strict_types=1);

namespace Fga\Evaluation;

use Fga\Action\Action;
use Fga\Resource\Resource;
use Fga\Subject\Subject;

/**
 * One authorization evaluation.
 *
 * @api
 */
final readonly class Evaluation
{
    /**
     * @param array<string, mixed> $context
     */
    public function __construct(
        public Subject $subject,
        public Action $action,
        public Resource $resource,
        public array $context = [],
    ) {}
}

<?php

declare(strict_types=1);

namespace Fga\Evaluation\Batch;

use Fga\Evaluation\Decision;

/**
 * The decisions for a batch of evaluations, in request order.
 *
 * @api
 */
final readonly class BatchResult
{
    /**
     * @param list<Decision> $decisions
     */
    public function __construct(
        public array $decisions,
    ) {}
}

<?php

declare(strict_types=1);

namespace Fga\Evaluation;

/**
 * The decisions for a batch of evaluations, in request order.
 *
 * @api
 */
final readonly class EvaluationsResult
{
    /**
     * @param list<Decision> $evaluations
     */
    public function __construct(
        public array $evaluations,
    ) {}
}

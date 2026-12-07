<?php

declare(strict_types=1);

namespace Fga\Evaluation;

use Fga\Options\RequestOptions;

/**
 * A batch of evaluations with shared options.
 *
 * @api
 */
final readonly class EvaluationsRequest
{
    /**
     * @param list<Evaluation> $evaluations
     */
    public function __construct(
        public array $evaluations,
        public RequestOptions $options = new RequestOptions(),
        public EvaluationsSemantic $semantic = EvaluationsSemantic::ExecuteAll,
    ) {}
}

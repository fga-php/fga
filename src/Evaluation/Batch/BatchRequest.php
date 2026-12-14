<?php

declare(strict_types=1);

namespace Fga\Evaluation\Batch;

use Fga\Evaluation\Evaluation;
use Fga\Options\RequestOptions;

/**
 * A batch of evaluations with shared options.
 *
 * @api
 */
final readonly class BatchRequest
{
    /**
     * @param list<Evaluation> $evaluations
     */
    public function __construct(
        public array $evaluations,
        public RequestOptions $options = new RequestOptions(),
        public BatchSemantic $semantic = BatchSemantic::ExecuteAll,
    ) {}
}

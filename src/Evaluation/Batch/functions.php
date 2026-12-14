<?php

declare(strict_types=1);

namespace Fga\Evaluation\Batch;

use Fga\Evaluation\Decision;
use Fga\Evaluation\Evaluation;
use Fga\Options\RequestOptions;

/**
 * Create a batch evaluation request.
 *
 * @param list<Evaluation> $evaluations
 *
 * @api
 */
function request(
    array $evaluations,
    RequestOptions $options = new RequestOptions(),
    BatchSemantic $semantic = BatchSemantic::ExecuteAll,
): BatchRequest {
    return new BatchRequest($evaluations, $options, $semantic);
}

/**
 * Create a batch result.
 *
 * @param list<Decision> $decisions
 *
 * @api
 */
function result(array $decisions): BatchResult
{
    return new BatchResult($decisions);
}

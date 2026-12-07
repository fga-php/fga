<?php

declare(strict_types=1);

namespace Fga\Evaluation;

use Fga\Options\RequestOptions;

/**
 * A single evaluation request with its options.
 *
 * @api
 */
final readonly class EvaluationRequest
{
    public function __construct(
        public Evaluation $evaluation,
        public RequestOptions $options = new RequestOptions(),
    ) {}
}

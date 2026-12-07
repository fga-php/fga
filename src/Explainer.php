<?php

declare(strict_types=1);

namespace Fga;

use Fga\Evaluation\EvaluationRequest;
use Fga\Trace\Trace;
use NoDiscard;

/**
 * A backend that can explain why an evaluation succeeded or failed.
 *
 * @api
 */
interface Explainer
{
    #[NoDiscard]
    public function explain(EvaluationRequest $request, ?int $maxNodes = null): Trace;
}

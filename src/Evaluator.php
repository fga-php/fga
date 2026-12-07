<?php

declare(strict_types=1);

namespace Fga;

use Fga\Evaluation\Decision;
use Fga\Evaluation\EvaluationRequest;
use Fga\Evaluation\EvaluationsRequest;
use Fga\Evaluation\EvaluationsResult;
use NoDiscard;

/**
 * The authorization operations every FGA backend exposes.
 *
 * Implementations must treat a denied permission as a normal result, not an
 * exception. Exceptions describe failures of the authorization system itself.
 *
 * @api
 */
interface Evaluator
{
    /**
     * Determine whether the subject may perform the action on the resource.
     */
    #[NoDiscard]
    public function evaluate(EvaluationRequest $request): Decision;

    /**
     * Evaluate several independent requests in one backend call when supported.
     */
    #[NoDiscard]
    public function evaluateAll(EvaluationsRequest $request): EvaluationsResult;
}

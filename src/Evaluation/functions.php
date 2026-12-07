<?php

declare(strict_types=1);

namespace Fga\Evaluation;

use Fga\Action\Action;
use Fga\Options\RequestOptions;
use Fga\Resource\Resource;
use Fga\Subject\Subject;

/**
 * Create an evaluation.
 *
 * @param array<string, mixed> $context
 *
 * @api
 */
function of(Subject $subject, Action $action, Resource $resource, array $context = []): Evaluation
{
    return new Evaluation($subject, $action, $resource, $context);
}

/**
 * Create a single evaluation request.
 *
 * @param array<string, mixed> $context
 *
 * @api
 */
function request(
    Subject $subject,
    Action $action,
    Resource $resource,
    array $context = [],
    RequestOptions $options = new RequestOptions(),
): EvaluationRequest {
    return new EvaluationRequest(namespace\of($subject, $action, $resource, $context), $options);
}

/**
 * Create a batch evaluation request.
 *
 * @param list<Evaluation> $evaluations
 *
 * @api
 */
function batch(
    array $evaluations,
    RequestOptions $options = new RequestOptions(),
    EvaluationsSemantic $semantic = EvaluationsSemantic::ExecuteAll,
): EvaluationsRequest {
    return new EvaluationsRequest($evaluations, $options, $semantic);
}

/**
 * Create an allowed decision.
 *
 * @param array<string, mixed> $context
 *
 * @api
 */
function allow(array $context = []): Decision
{
    return new Decision(true, $context);
}

/**
 * Create a denied decision.
 *
 * @param array<string, mixed> $context
 *
 * @api
 */
function deny(array $context = []): Decision
{
    return new Decision(false, $context);
}

/**
 * Create a decision.
 *
 * @param array<string, mixed> $context
 *
 * @api
 */
function decide(bool $decision, array $context = []): Decision
{
    return new Decision($decision, $context);
}

/**
 * Create a batch result.
 *
 * @param list<Decision> $decisions
 *
 * @api
 */
function result(array $decisions): EvaluationsResult
{
    return new EvaluationsResult($decisions);
}

<?php

declare(strict_types=1);

namespace Fga\Evaluation;

/**
 * How a batch of evaluations is executed.
 *
 * @api
 */
enum EvaluationsSemantic: string
{
    case ExecuteAll = 'execute_all';
    case DenyOnFirstDeny = 'deny_on_first_deny';
    case PermitOnFirstPermit = 'permit_on_first_permit';
}

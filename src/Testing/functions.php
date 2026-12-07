<?php

declare(strict_types=1);

namespace Fga\Testing;

/**
 * Create an in-memory evaluator for tests.
 *
 * @api
 */
function fake(?FakeEvaluator $fake = null): FakeEvaluator
{
    return $fake ?? new FakeEvaluator();
}

<?php

declare(strict_types=1);

namespace Fga\Testing;

/**
 * Create an in-memory checker for tests.
 *
 * @api
 */
function fake(): FakeChecker
{
    return new FakeChecker();
}

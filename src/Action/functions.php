<?php

declare(strict_types=1);

namespace Fga\Action;

/**
 * Create an action.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function of(string $name, array $properties = []): Action
{
    return new Action($name, $properties);
}

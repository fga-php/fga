<?php

declare(strict_types=1);

namespace Fga\Action;

use Fga;

use function sprintf;

/**
 * Create an action.
 *
 * @param array<string, mixed> $properties
 *
 * @api
 */
function of(string $name, array $properties = []): Action
{
    return new Action(
        Fga\Internal\Validation\non_empty_string($name, sprintf('Invalid FGA action name "%s".', $name)),
        $properties,
    );
}

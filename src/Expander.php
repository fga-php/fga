<?php

declare(strict_types=1);

namespace Fga;

use Fga\Expand\ExpandRequest;
use Fga\UsersetTree\UsersetTree;
use NoDiscard;

/**
 * A backend that can expand a resource action into a userset tree.
 *
 * @api
 */
interface Expander
{
    #[NoDiscard]
    public function expand(ExpandRequest $request): UsersetTree;
}

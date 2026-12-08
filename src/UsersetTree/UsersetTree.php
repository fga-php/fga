<?php

declare(strict_types=1);

namespace Fga\UsersetTree;

/**
 * The root of an OpenFGA-compatible expand response.
 *
 * Prefer `Fga\UsersetTree\from_array()` when hydrating wire data.
 *
 * @api
 */
final readonly class UsersetTree
{
    public function __construct(
        public ?UsersetTreeNode $root = null,
    ) {}
}

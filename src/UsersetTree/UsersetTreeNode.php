<?php

declare(strict_types=1);

namespace Fga\UsersetTree;

/**
 * A node in an OpenFGA-shaped userset tree.
 *
 * Exactly one of `leaf`, `difference`, `union`, or `intersection` is set.
 *
 * @api
 */
final readonly class UsersetTreeNode
{
    /**
     * @param non-empty-string $name
     */
    public function __construct(
        public string $name,
        public ?Leaf $leaf = null,
        public ?Difference $difference = null,
        public ?Nodes $union = null,
        public ?Nodes $intersection = null,
    ) {}
}

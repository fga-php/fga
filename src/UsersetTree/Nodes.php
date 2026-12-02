<?php

declare(strict_types=1);

namespace Fga\UsersetTree;

/**
 * The shared union/intersection envelope.
 *
 * @api
 */
final readonly class Nodes
{
    /**
     * @param list<UsersetTreeNode> $nodes
     */
    public function __construct(
        public array $nodes,
    ) {}
}

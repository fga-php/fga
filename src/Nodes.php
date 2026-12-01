<?php

declare(strict_types=1);

namespace Fga;

use Fga;

/**
 * The shared union/intersection envelope.
 */
final readonly class Nodes
{
    /**
     * @param list<UsersetTreeNode> $nodes
     */
    public function __construct(
        public array $nodes,
    ) {}

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $data = Fga\nodes_type()->assert($data);

        $nodes = [];
        foreach ($data['nodes'] ?? [] as $item) {
            $nodes[] = UsersetTreeNode::fromArray($item);
        }

        return new self($nodes);
    }
}

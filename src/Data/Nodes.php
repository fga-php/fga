<?php

declare(strict_types=1);

namespace Fga\Data;

use Fga\Support\Hydrator;

use function is_array;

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
        $nodes = [];
        foreach (Hydrator::array($data, 'nodes') as $item) {
            if (!is_array($item)) {
                continue;
            }

            $nodes[] = UsersetTreeNode::fromArray($item);
        }

        return new self($nodes);
    }
}

<?php

declare(strict_types=1);

namespace Fga;

use Fga;

use function is_array;

/**
 * A node in an OpenFGA-shaped userset tree.
 *
 * Exactly one of `leaf`, `difference`, `union`, or `intersection` is set.
 */
final readonly class UsersetTreeNode
{
    public function __construct(
        public string $name,
        public ?Leaf $leaf = null,
        public ?Difference $difference = null,
        public ?Nodes $union = null,
        public ?Nodes $intersection = null,
    ) {}

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $data = Fga\userset_tree_node_type()->assert($data);
        $leaf = $data['leaf'] ?? null;
        $difference = $data['difference'] ?? null;
        $union = $data['union'] ?? null;
        $intersection = $data['intersection'] ?? null;

        return new self(
            $data['name'],
            is_array($leaf) ? Leaf::fromArray($leaf) : null,
            is_array($difference) ? Difference::fromArray($difference) : null,
            is_array($union) ? Nodes::fromArray($union) : null,
            is_array($intersection) ? Nodes::fromArray($intersection) : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Fga\Data;

use Fga\Support\Hydrator;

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
        $leaf = Hydrator::array($data, 'leaf');
        $difference = Hydrator::array($data, 'difference');
        $union = Hydrator::array($data, 'union');
        $intersection = Hydrator::array($data, 'intersection');

        return new self(
            Hydrator::string($data, 'name'),
            $leaf === [] ? null : Leaf::fromArray($leaf),
            $difference === [] ? null : Difference::fromArray($difference),
            $union === [] ? null : Nodes::fromArray($union),
            $intersection === [] ? null : Nodes::fromArray($intersection),
        );
    }
}

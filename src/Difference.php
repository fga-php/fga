<?php

declare(strict_types=1);

namespace Fga;

use Fga;

use function is_array;

/**
 * The base and subtract halves of an exclusion.
 */
final readonly class Difference
{
    public function __construct(
        public ?UsersetTreeNode $base = null,
        public ?UsersetTreeNode $subtract = null,
    ) {}

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $data = Fga\difference_type()->assert($data);
        $base = $data['base'] ?? null;
        $subtract = $data['subtract'] ?? null;

        return new self(
            is_array($base) ? UsersetTreeNode::fromArray($base) : null,
            is_array($subtract) ? UsersetTreeNode::fromArray($subtract) : null,
        );
    }
}

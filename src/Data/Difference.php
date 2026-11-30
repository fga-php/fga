<?php

declare(strict_types=1);

namespace Fga\Data;

use Fga\Support\Hydrator;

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
        $base = Hydrator::array($data, 'base');
        $subtract = Hydrator::array($data, 'subtract');

        return new self(
            $base === [] ? null : UsersetTreeNode::fromArray($base),
            $subtract === [] ? null : UsersetTreeNode::fromArray($subtract),
        );
    }
}

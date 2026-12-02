<?php

declare(strict_types=1);

namespace Fga\UsersetTree;

/**
 * The base and subtract halves of an exclusion.
 *
 * @api
 */
final readonly class Difference
{
    public function __construct(
        public ?UsersetTreeNode $base = null,
        public ?UsersetTreeNode $subtract = null,
    ) {}
}

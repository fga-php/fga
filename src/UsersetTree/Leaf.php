<?php

declare(strict_types=1);

namespace Fga\UsersetTree;

/**
 * An expand leaf: resolved users, a computed pointer, or a TTU pointer.
 *
 * @api
 */
final readonly class Leaf
{
    public function __construct(
        public ?Users $users = null,
        public ?Computed $computed = null,
        public ?TupleToUserset $tupleToUserset = null,
    ) {}
}

<?php

declare(strict_types=1);

namespace Fga\Data;

use Fga\Support\Hydrator;

/**
 * An expand leaf: resolved users, a computed pointer, or a TTU pointer.
 */
final readonly class Leaf
{
    public function __construct(
        public ?Users $users = null,
        public ?Computed $computed = null,
        public ?TupleToUserset $tupleToUserset = null,
    ) {}

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $users = Hydrator::array($data, 'users');
        $computed = Hydrator::array($data, 'computed');
        $tupleToUserset = Hydrator::array($data, 'tuple_to_userset');

        return new self(
            $users === [] ? null : Users::fromArray($users),
            $computed === [] ? null : Computed::fromArray($computed),
            $tupleToUserset === [] ? null : TupleToUserset::fromArray($tupleToUserset),
        );
    }
}

<?php

declare(strict_types=1);

namespace Fga;

use Fga;

use function is_array;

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
        $data = Fga\leaf_type()->assert($data);
        $users = $data['users'] ?? null;
        $computed = $data['computed'] ?? null;
        $tupleToUserset = $data['tuple_to_userset'] ?? null;

        return new self(
            is_array($users) ? Users::fromArray($users) : null,
            is_array($computed) ? Computed::fromArray($computed) : null,
            is_array($tupleToUserset) ? TupleToUserset::fromArray($tupleToUserset) : null,
        );
    }
}

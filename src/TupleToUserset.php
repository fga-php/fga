<?php

declare(strict_types=1);

namespace Fga;

use Fga;

/**
 * A tuple-to-userset pointer in an expand tree.
 */
final readonly class TupleToUserset
{
    /**
     * @param list<Computed> $computed
     */
    public function __construct(
        public string $tupleset,
        public array $computed,
    ) {}

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $data = Fga\tuple_to_userset_type()->assert($data);

        $computed = [];
        foreach ($data['computed'] ?? [] as $item) {
            $computed[] = Computed::fromArray($item);
        }

        return new self($data['tupleset'], $computed);
    }
}

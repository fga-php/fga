<?php

declare(strict_types=1);

namespace Fga\Data;

use Fga\Support\Hydrator;

use function is_array;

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
        $computed = [];
        foreach (Hydrator::array($data, 'computed') as $item) {
            if (!is_array($item)) {
                continue;
            }

            $computed[] = Computed::fromArray($item);
        }

        return new self(Hydrator::string($data, 'tupleset'), $computed);
    }
}

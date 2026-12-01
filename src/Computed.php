<?php

declare(strict_types=1);

namespace Fga;

use Fga;

/**
 * A pointer to another object relation that the caller can expand.
 */
final readonly class Computed
{
    public function __construct(
        public string $userset,
    ) {}

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $data = Fga\computed_type()->assert($data);

        return new self($data['userset']);
    }
}

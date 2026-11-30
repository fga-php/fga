<?php

declare(strict_types=1);

namespace Fga\Data;

use Fga\Support\Hydrator;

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
        return new self(Hydrator::string($data, 'userset'));
    }
}

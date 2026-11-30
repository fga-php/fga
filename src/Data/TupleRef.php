<?php

declare(strict_types=1);

namespace Fga\Data;

use Fga\Support\Hydrator;

/**
 * A tuple row that contributed to an explain decision.
 */
final readonly class TupleRef
{
    public function __construct(
        public string $subjectType,
        public string $subjectId,
        public string $relation,
        public string $objectType,
        public string $objectId,
    ) {}

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Hydrator::string($data, 'subject_type'),
            Hydrator::string($data, 'subject_id'),
            Hydrator::string($data, 'relation'),
            Hydrator::string($data, 'object_type'),
            Hydrator::string($data, 'object_id'),
        );
    }
}

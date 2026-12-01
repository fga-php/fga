<?php

declare(strict_types=1);

namespace Fga;

use Fga;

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
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return [
            'subject_type' => $this->subjectType,
            'subject_id' => $this->subjectId,
            'relation' => $this->relation,
            'object_type' => $this->objectType,
            'object_id' => $this->objectId,
        ];
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $data = Fga\tuple_ref_type()->assert($data);

        return new self(
            $data['subject_type'],
            $data['subject_id'],
            $data['relation'],
            $data['object_type'],
            $data['object_id'],
        );
    }
}

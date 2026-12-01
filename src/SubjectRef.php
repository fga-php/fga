<?php

declare(strict_types=1);

namespace Fga;

use Fga;

/**
 * A subject named by an explain wildcard node.
 */
final readonly class SubjectRef
{
    public function __construct(
        public string $type,
        public string $id,
    ) {}

    /**
     * @return array{type: string, id: string}
     */
    public function toArray(): array
    {
        return ['type' => $this->type, 'id' => $this->id];
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $data = Fga\subject_ref_type()->assert($data);

        return new self($data['type'], $data['id']);
    }
}

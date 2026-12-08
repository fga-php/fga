<?php

declare(strict_types=1);

namespace Fga\Subject;

use Override;
use Stringable;

/**
 * A typed authorization subject.
 *
 * Usersets are encoded as `type:id#relation`, and wildcards as `type:*`.
 *
 * Prefer `Fga\Subject\of()`, `Fga\Subject\parse()`, `Fga\Subject\userset()`, or
 * `Fga\Subject\wildcard()` when validating untrusted input.
 *
 * @api
 */
final readonly class Subject implements Stringable
{
    /**
     * @param non-empty-string $type
     * @param non-empty-string $id
     * @param array<string, mixed> $properties
     */
    public function __construct(
        public string $type,
        public string $id,
        public array $properties = [],
    ) {}

    /**
     * @return non-empty-string
     */
    #[Override]
    public function __toString(): string
    {
        return $this->type . ':' . $this->id;
    }
}

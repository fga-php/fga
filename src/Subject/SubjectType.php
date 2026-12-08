<?php

declare(strict_types=1);

namespace Fga\Subject;

use Override;
use Stringable;

/**
 * A subject type used when searching for subjects.
 *
 * Prefer `Fga\Subject\type()` when validating untrusted input.
 *
 * @api
 */
final readonly class SubjectType implements Stringable
{
    /**
     * @param non-empty-string $type
     * @param array<string, mixed> $properties
     */
    public function __construct(
        public string $type,
        public array $properties = [],
    ) {}

    /**
     * @return non-empty-string
     */
    #[Override]
    public function __toString(): string
    {
        return $this->type;
    }
}

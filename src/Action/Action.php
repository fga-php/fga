<?php

declare(strict_types=1);

namespace Fga\Action;

use Override;
use Stringable;

/**
 * The operation a subject is attempting on a resource.
 *
 * Prefer `Fga\Action\of()` when validating untrusted input.
 *
 * @api
 */
final readonly class Action implements Stringable
{
    /**
     * @param non-empty-string $name
     * @param array<string, mixed> $properties
     */
    public function __construct(
        public string $name,
        public array $properties = [],
    ) {}

    /**
     * @return non-empty-string
     */
    #[Override]
    public function __toString(): string
    {
        return $this->name;
    }
}

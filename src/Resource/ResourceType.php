<?php

declare(strict_types=1);

namespace Fga\Resource;

use Override;
use Stringable;

/**
 * A resource type used when searching for resources.
 *
 * Prefer `Fga\Resource\type()` when validating untrusted input.
 *
 * @api
 */
final readonly class ResourceType implements Stringable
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

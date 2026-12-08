<?php

declare(strict_types=1);

namespace Fga\Resource;

use Override;
use Stringable;

/**
 * A typed authorization resource.
 *
 * Prefer `Fga\Resource\of()` or `Fga\Resource\parse()` when validating untrusted input.
 *
 * @api
 */
final readonly class Resource implements Stringable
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

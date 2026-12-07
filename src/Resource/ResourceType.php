<?php

declare(strict_types=1);

namespace Fga\Resource;

use Fga;
use Override;
use Stringable;

/**
 * A resource type used when searching for resources.
 *
 * @api
 */
final readonly class ResourceType implements Stringable
{
    /**
     * @param array<string, mixed> $properties
     */
    public function __construct(
        public string $type,
        public array $properties = [],
    ) {
        Fga\Internal\Validation\type($type);
    }

    #[Override]
    public function __toString(): string
    {
        return $this->type;
    }
}

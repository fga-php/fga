<?php

declare(strict_types=1);

namespace Fga\Resource;

use Fga;
use Override;
use Stringable;

/**
 * A typed authorization resource.
 *
 * @api
 */
final readonly class Resource implements Stringable
{
    /**
     * @param array<string, mixed> $properties
     */
    public function __construct(
        public string $type,
        public string $id,
        public array $properties = [],
    ) {
        Fga\Internal\Validation\type($type);
        Fga\Internal\Validation\id($id);
    }

    #[Override]
    public function __toString(): string
    {
        return $this->type . ':' . $this->id;
    }
}

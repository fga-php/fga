<?php

declare(strict_types=1);

namespace Fga\Subject;

use Fga;
use Override;
use Stringable;

/**
 * A subject type used when searching for subjects.
 *
 * @api
 */
final readonly class SubjectType implements Stringable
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

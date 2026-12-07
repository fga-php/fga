<?php

declare(strict_types=1);

namespace Fga\Action;

use InvalidArgumentException;
use Override;
use Stringable;

use function sprintf;

/**
 * The operation a subject is attempting on a resource.
 *
 * @api
 */
final readonly class Action implements Stringable
{
    /**
     * @param array<string, mixed> $properties
     */
    public function __construct(
        public string $name,
        public array $properties = [],
    ) {
        if ($name === '') {
            throw new InvalidArgumentException(sprintf('Invalid FGA action name "%s".', $name));
        }
    }

    #[Override]
    public function __toString(): string
    {
        return $this->name;
    }
}

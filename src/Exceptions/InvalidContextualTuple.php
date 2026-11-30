<?php

declare(strict_types=1);

namespace Fga\Exceptions;

use RuntimeException;
use Throwable;

use function sprintf;

/**
 * A contextual tuple is structurally invalid.
 */
final class InvalidContextualTuple extends RuntimeException implements FgaException
{
    public static function atIndex(int $index, string $reason, ?Throwable $previous = null): self
    {
        return new self(sprintf('Contextual tuple %d is invalid: %s', $index, $reason), 0, $previous);
    }
}

<?php

declare(strict_types=1);

namespace Fga\Exceptions;

use RuntimeException;

use function sprintf;

/**
 * The selected checker does not support the requested operation.
 */
final class UnsupportedOperation extends RuntimeException implements FgaException
{
    public static function create(string $operation, string $reason): self
    {
        return new self(sprintf('%s is not supported: %s', $operation, $reason));
    }
}

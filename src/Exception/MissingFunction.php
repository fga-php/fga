<?php

declare(strict_types=1);

namespace Fga\Exception;

use RuntimeException;
use Throwable;

use function sprintf;

/**
 * The generated authorization SQL functions are not installed.
 *
 * @api
 */
final class MissingFunction extends RuntimeException implements FgaException
{
    public static function named(string $function, ?Throwable $previous = null): self
    {
        return new self(
            sprintf('The authorization function "%s" is missing. Run the FGA migration first.', $function),
            0,
            $previous,
        );
    }
}

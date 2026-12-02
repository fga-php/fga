<?php

declare(strict_types=1);

namespace Fga\Exception;

use RuntimeException;
use Throwable;

use function sprintf;

/**
 * The authorization database query failed for an unclassified reason.
 *
 * @api
 */
final class QueryFailed extends RuntimeException implements FgaException
{
    public static function for(string $operation, Throwable $previous): self
    {
        return new self(
            sprintf('The authorization query "%s" failed: %s', $operation, $previous->getMessage()),
            0,
            $previous,
        );
    }
}

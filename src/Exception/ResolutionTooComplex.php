<?php

declare(strict_types=1);

namespace Fga\Exception;

use RuntimeException;

/**
 * The authorization model needed more resolution steps than allowed.
 *
 * @api
 */
final class ResolutionTooComplex extends RuntimeException implements FgaException
{
    public static function atDepth(?string $message = null): self
    {
        return new self($message ?? 'Permission resolution is too complex: depth limit exceeded.');
    }
}

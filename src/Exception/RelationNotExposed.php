<?php

declare(strict_types=1);

namespace Fga\Exception;

use RuntimeException;

/**
 * The relation exists in the model but the SQL API exposure omits it.
 *
 * @api
 */
final class RelationNotExposed extends RuntimeException implements FgaException
{
    public static function fromMessage(string $message): self
    {
        return new self($message);
    }
}

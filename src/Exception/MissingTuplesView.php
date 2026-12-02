<?php

declare(strict_types=1);

namespace Fga\Exception;

use RuntimeException;
use Throwable;

/**
 * The melange_tuples view or table does not exist.
 *
 * @api
 */
final class MissingTuplesView extends RuntimeException implements FgaException
{
    public static function create(?Throwable $previous = null): self
    {
        return new self(
            'The melange_tuples view/table was not found. Create it over the domain tables before checking permissions.',
            0,
            $previous,
        );
    }
}

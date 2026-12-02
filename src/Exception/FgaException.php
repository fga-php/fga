<?php

declare(strict_types=1);

namespace Fga\Exception;

use Throwable;

/**
 * Marker interface implemented by every exception from an FGA package.
 *
 * @api
 */
interface FgaException extends Throwable {}

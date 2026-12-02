<?php

declare(strict_types=1);

namespace Fga\Page;

use InvalidArgumentException;

/**
 * Cursor pagination options. A null Page means "no limit".
 *
 * @api
 */
final readonly class Page
{
    public function __construct(
        public int $limit = 100,
        public ?string $after = null,
    ) {
        if ($limit < 1) {
            throw new InvalidArgumentException('The page limit must be at least 1.');
        }
    }
}

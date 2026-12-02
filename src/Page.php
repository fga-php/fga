<?php

declare(strict_types=1);

namespace Fga;

use InvalidArgumentException;

/**
 * Cursor pagination options. A null Page means "no limit".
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

    public static function of(?int $limit, ?string $after = null): ?self
    {
        if ($limit === null) {
            return null;
        }

        return new self($limit, $after);
    }

    public function withAfter(?string $after): self
    {
        return clone($this, ['after' => $after]);
    }

    public function withLimit(int $limit): self
    {
        if ($limit < 1) {
            throw new InvalidArgumentException('The page limit must be at least 1.');
        }

        return clone($this, ['limit' => $limit]);
    }
}

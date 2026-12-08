<?php

declare(strict_types=1);

namespace Fga\UsersetTree;

/**
 * A pointer to another object relation that the caller can expand.
 *
 * @api
 */
final readonly class Computed
{
    /**
     * @param non-empty-string $userset
     */
    public function __construct(
        public string $userset,
    ) {}
}

<?php

declare(strict_types=1);

namespace Fga\Evaluation;

/**
 * The result of one authorization evaluation.
 *
 * @api
 */
final readonly class Decision
{
    /**
     * @param array<string, mixed> $context
     */
    public function __construct(
        public bool $decision,
        public array $context = [],
    ) {}
}

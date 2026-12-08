<?php

declare(strict_types=1);

namespace Fga\Trace;

/**
 * The root of an explain response.
 *
 * Prefer `Fga\Trace\from_array()` when hydrating wire data.
 *
 * @api
 */
final readonly class Trace
{
    /**
     * @param non-empty-string $object
     * @param non-empty-string $relation
     * @param non-empty-string|null $subject
     * @param int<0, max> $nodeCount
     */
    public function __construct(
        public string $object,
        public string $relation,
        public ?string $subject = null,
        public ?bool $result = null,
        public ?TraceNode $root = null,
        public bool $truncated = false,
        public int $nodeCount = 0,
    ) {}
}

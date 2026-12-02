<?php

declare(strict_types=1);

namespace Fga\Trace;

/**
 * The root of an explain response.
 *
 * @api
 */
final readonly class Trace
{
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

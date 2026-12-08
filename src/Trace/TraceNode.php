<?php

declare(strict_types=1);

namespace Fga\Trace;

/**
 * One step in an explain resolution tree.
 *
 * `type` is one of direct, implied, userset, ttu, union, intersection,
 * exclusion, wildcard, cycle, or truncated.
 *
 * @api
 */
final readonly class TraceNode
{
    /**
     * @param non-empty-string $type
     * @param list<TupleRef> $evidence
     * @param list<TraceNode> $children
     * @param list<SubjectRef> $users
     */
    public function __construct(
        public string $type,
        public ?string $label = null,
        public array $evidence = [],
        public array $children = [],
        public array $users = [],
        public ?bool $result = null,
    ) {}
}

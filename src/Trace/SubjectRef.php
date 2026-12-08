<?php

declare(strict_types=1);

namespace Fga\Trace;

/**
 * A subject named by an explain wildcard node.
 *
 * @api
 */
final readonly class SubjectRef
{
    /**
     * @param non-empty-string $type
     * @param non-empty-string $id
     */
    public function __construct(
        public string $type,
        public string $id,
    ) {}
}

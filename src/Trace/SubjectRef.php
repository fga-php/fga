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
    public function __construct(
        public string $type,
        public string $id,
    ) {}
}

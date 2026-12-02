<?php

declare(strict_types=1);

namespace Fga\Trace;

/**
 * A tuple row that contributed to an explain decision.
 *
 * @api
 */
final readonly class TupleRef
{
    public function __construct(
        public string $subjectType,
        public string $subjectId,
        public string $relation,
        public string $objectType,
        public string $objectId,
    ) {}
}

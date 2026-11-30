<?php

declare(strict_types=1);

namespace Fga\Data;

/**
 * A temporary tuple supplied for a single check or list call.
 */
final readonly class ContextualTuple
{
    public function __construct(
        public ObjectRef $subject,
        public string $relation,
        public ObjectRef $object,
    ) {}
}

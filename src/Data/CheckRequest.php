<?php

declare(strict_types=1);

namespace Fga\Data;

/**
 * One request in a bulk permission check.
 */
final readonly class CheckRequest
{
    public function __construct(
        public ObjectRef $subject,
        public string $relation,
        public ObjectRef $object,
    ) {}
}

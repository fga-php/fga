<?php

declare(strict_types=1);

namespace Fga\Check;

use Fga\ObjectRef\ObjectRef;

/**
 * A temporary tuple supplied for a single check or list call.
 *
 * @api
 */
final readonly class ContextualTuple
{
    public function __construct(
        public ObjectRef $subject,
        public string $relation,
        public ObjectRef $object,
    ) {}
}

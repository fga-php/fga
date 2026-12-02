<?php

declare(strict_types=1);

namespace Fga\Check;

use Fga\ObjectRef\ObjectRef;

/**
 * One request in a bulk permission check.
 *
 * @api
 */
final readonly class CheckRequest
{
    public function __construct(
        public ObjectRef $subject,
        public string $relation,
        public ObjectRef $object,
    ) {}
}

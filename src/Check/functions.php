<?php

declare(strict_types=1);

namespace Fga\Check;

use Fga\ObjectRef\ObjectRef;

/**
 * Create a bulk-check request.
 *
 * @api
 */
function check_request(ObjectRef $subject, string $relation, ObjectRef $object): CheckRequest
{
    return new CheckRequest($subject, $relation, $object);
}

/**
 * Create a contextual tuple.
 *
 * @api
 */
function contextual_tuple(ObjectRef $subject, string $relation, ObjectRef $object): ContextualTuple
{
    return new ContextualTuple($subject, $relation, $object);
}

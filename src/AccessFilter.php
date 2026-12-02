<?php

declare(strict_types=1);

namespace Fga;

use Fga\Access\AccessSet;
use Fga\ObjectRef\ObjectRef;

/**
 * A checker that can express "objects this subject may access" as SQL.
 *
 * The returned subquery is meant to be embedded in an application query:
 *
 *     WHERE documents.id::text IN ({$set->sql})
 *
 * Bindings use positional `?` placeholders.
 *
 * @api
 */
interface AccessFilter
{
    public function accessSet(ObjectRef $subject, string $relation, string $objectType): AccessSet;
}

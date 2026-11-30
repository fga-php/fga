<?php

declare(strict_types=1);

namespace Fga\Contracts;

use Fga\Data\AccessSet;
use Fga\Data\ObjectRef;

/**
 * A checker that can express "objects this subject may access" as SQL.
 *
 * The returned subquery is meant to be embedded in an application query:
 *
 *     WHERE documents.id::text IN ({$set->sql})
 *
 * Bindings use positional `?` placeholders.
 */
interface AccessFilter
{
    public function accessSet(ObjectRef $subject, string $relation, string $objectType): AccessSet;
}

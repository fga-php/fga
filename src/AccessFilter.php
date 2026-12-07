<?php

declare(strict_types=1);

namespace Fga;

use Fga\Access\AccessSet;
use Fga\Action\Action;
use Fga\Options\RequestOptions;
use Fga\Resource\ResourceType;
use Fga\Subject\Subject;

/**
 * An evaluator that can express "objects this subject may access" as SQL.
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
    public function accessSet(
        Subject $subject,
        Action $action,
        ResourceType $resourceType,
        RequestOptions $options = new RequestOptions(),
    ): AccessSet;
}

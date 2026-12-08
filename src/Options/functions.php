<?php

declare(strict_types=1);

namespace Fga\Options;

use Fga;
use Fga\Action\Action;
use Fga\Resource\Resource;
use Fga\Subject\Subject;

use function is_string;

/**
 * Create request options.
 *
 * @param list<ContextualTuple> $contextualTuples
 * @param array<string, RequestExtension> $extensions
 *
 * @api
 */
function of(array $contextualTuples = [], array $extensions = []): RequestOptions
{
    return new RequestOptions($contextualTuples, $extensions);
}

/**
 * Create a contextual tuple.
 *
 * @api
 */
function contextual_tuple(Subject $subject, Action|string $action, Resource $resource): ContextualTuple
{
    return new ContextualTuple($subject, is_string($action) ? Fga\Action\of($action) : $action, $resource);
}

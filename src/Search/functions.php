<?php

declare(strict_types=1);

namespace Fga\Search;

use Fga\Action\Action;
use Fga\Options\RequestOptions;
use Fga\Page\PageInfo;
use Fga\Page\PageRequest;
use Fga\Resource\Resource;
use Fga\Resource\ResourceType;
use Fga\Subject\Subject;
use Fga\Subject\SubjectType;

/**
 * Create a subject search request.
 *
 * @param array<string, mixed> $context
 *
 * @api
 */
function subject_request(
    SubjectType $subject,
    Action $action,
    Resource $resource,
    array $context = [],
    RequestOptions $options = new RequestOptions(),
    ?PageRequest $page = null,
): SubjectSearchRequest {
    return new SubjectSearchRequest($subject, $action, $resource, $context, $options, $page);
}

/**
 * Create a subject search result.
 *
 * @param list<Subject> $results
 * @param array<string, mixed> $context
 *
 * @api
 */
function subject_result(array $results, ?PageInfo $page = null, array $context = []): SubjectSearchResult
{
    return new SubjectSearchResult($results, $page, $context);
}

/**
 * Create a resource search request.
 *
 * @param array<string, mixed> $context
 *
 * @api
 */
function resource_request(
    Subject $subject,
    Action $action,
    ResourceType $resource,
    array $context = [],
    RequestOptions $options = new RequestOptions(),
    ?PageRequest $page = null,
): ResourceSearchRequest {
    return new ResourceSearchRequest($subject, $action, $resource, $context, $options, $page);
}

/**
 * Create a resource search result.
 *
 * @param list<Resource> $results
 * @param array<string, mixed> $context
 *
 * @api
 */
function resource_result(array $results, ?PageInfo $page = null, array $context = []): ResourceSearchResult
{
    return new ResourceSearchResult($results, $page, $context);
}

/**
 * Create an action search request.
 *
 * @param array<string, mixed> $context
 *
 * @api
 */
function action_request(
    Subject $subject,
    Resource $resource,
    array $context = [],
    RequestOptions $options = new RequestOptions(),
    ?PageRequest $page = null,
): ActionSearchRequest {
    return new ActionSearchRequest($subject, $resource, $context, $options, $page);
}

/**
 * Create an action search result.
 *
 * @param list<Action> $results
 * @param array<string, mixed> $context
 *
 * @api
 */
function action_result(array $results, ?PageInfo $page = null, array $context = []): ActionSearchResult
{
    return new ActionSearchResult($results, $page, $context);
}

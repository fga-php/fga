<?php

declare(strict_types=1);

namespace Fga\Expand;

use Fga;
use Fga\Action\Action;
use Fga\Options\RequestOptions;
use Fga\Resource\Resource;

/**
 * Create an expand request.
 *
 * @api
 */
function request(
    Resource $resource,
    Action $action,
    ?string $subjectType = null,
    ?int $maxLeaf = null,
    RequestOptions $options = new RequestOptions(),
): ExpandRequest {
    return new ExpandRequest(
        $resource,
        $action,
        $subjectType,
        $maxLeaf === null
            ? null
            : Fga\Internal\Validation\non_negative_int($maxLeaf, 'The max leaf count cannot be negative.'),
        $options,
    );
}

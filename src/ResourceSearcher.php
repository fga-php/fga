<?php

declare(strict_types=1);

namespace Fga;

use Fga\Search\ResourceSearchRequest;
use Fga\Search\ResourceSearchResult;

/**
 * A backend that can list the resources a subject may access.
 *
 * @api
 */
interface ResourceSearcher
{
    public function searchResources(ResourceSearchRequest $request): ResourceSearchResult;
}

<?php

declare(strict_types=1);

namespace Fga;

use Fga\Search\ActionSearchRequest;
use Fga\Search\ActionSearchResult;

/**
 * A backend that can list the actions a subject may perform on a resource.
 *
 * @api
 */
interface ActionSearcher
{
    public function searchActions(ActionSearchRequest $request): ActionSearchResult;
}

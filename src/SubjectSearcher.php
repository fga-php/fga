<?php

declare(strict_types=1);

namespace Fga;

use Fga\Search\SubjectSearchRequest;
use Fga\Search\SubjectSearchResult;

/**
 * A backend that can list the subjects allowed to perform an action.
 *
 * @api
 */
interface SubjectSearcher
{
    public function searchSubjects(SubjectSearchRequest $request): SubjectSearchResult;
}

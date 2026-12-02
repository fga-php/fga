<?php

declare(strict_types=1);

namespace Fga;

use Fga\Check\CheckRequest;
use Fga\Check\ContextualTuple;
use Fga\ListResult\ListResult;
use Fga\ObjectRef\ObjectRef;
use Fga\Page\Page;
use Fga\Trace\Trace;
use Fga\UsersetTree\UsersetTree;
use NoDiscard;

/**
 * The authorization operations every FGA backend exposes.
 *
 * Implementations must treat a denied permission as a normal result, not an
 * exception. Exceptions describe failures of the authorization system itself.
 *
 * @api
 */
interface Checker
{
    /**
     * Determine whether the subject has the relation on the object.
     *
     * @param list<ContextualTuple> $contextualTuples temporary tuples for this call only
     */
    #[NoDiscard]
    public function check(ObjectRef $subject, string $relation, ObjectRef $object, array $contextualTuples = []): bool;

    /**
     * Check several requests in one backend call when the backend supports it.
     *
     * @param list<CheckRequest> $requests
     * @param list<ContextualTuple> $contextualTuples
     * @return array<int, bool> the decision for each request index
     */
    #[NoDiscard]
    public function checkBulk(array $requests, array $contextualTuples = []): array;

    /**
     * List the objects of the given type on which the subject has the relation.
     *
     * @param list<ContextualTuple> $contextualTuples
     */
    public function listObjects(
        ObjectRef $subject,
        string $relation,
        string $objectType,
        ?Page $page = null,
        array $contextualTuples = [],
    ): ListResult;

    /**
     * List the subjects of the given type that have the relation on the object.
     *
     * @param list<ContextualTuple> $contextualTuples
     */
    public function listSubjects(
        ObjectRef $object,
        string $relation,
        string $subjectType,
        ?Page $page = null,
        array $contextualTuples = [],
    ): ListResult;

    /**
     * Explain why a check succeeds or fails.
     */
    public function explain(ObjectRef $subject, string $relation, ObjectRef $object, ?int $maxNodes = null): Trace;

    /**
     * Expand the userset tree for an object relation.
     */
    public function expand(
        ObjectRef $object,
        string $relation,
        ?string $subjectType = null,
        ?int $maxLeaf = null,
    ): UsersetTree;
}

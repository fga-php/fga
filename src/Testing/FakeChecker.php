<?php

declare(strict_types=1);

namespace Fga\Testing;

use Fga\Contracts\AccessFilter;
use Fga\Contracts\Checker;
use Fga\Data\AccessSet;
use Fga\Data\CheckRequest;
use Fga\Data\ListResult;
use Fga\Data\ObjectRef;
use Fga\Data\Page;
use Fga\Data\Trace;
use Fga\Data\UsersetTree;
use Fga\Exceptions\UnsupportedOperation;
use RuntimeException;

use function array_key_exists;
use function count;
use function sprintf;

/**
 * An in-memory checker for application tests.
 *
 * Decisions default to deny; configure the grants each test needs. Every
 * check is recorded so a test can assert that authorization was consulted.
 */
final class FakeChecker implements Checker, AccessFilter
{
    /** @var array<string, bool> */
    private array $decisions = [];

    /** @var array<string, ListResult> */
    private array $objects = [];

    /** @var array<string, ListResult> */
    private array $subjects = [];

    /** @var array<string, Trace> */
    private array $traces = [];

    /** @var array<string, UsersetTree> */
    private array $trees = [];

    /** @var array<string, AccessSet> */
    private array $accessSets = [];

    /** @var list<array{subject: ObjectRef, relation: string, object: ObjectRef}> */
    private array $checks = [];

    private bool $allowAll = false;

    private bool $denyAll = false;

    public function allow(ObjectRef $subject, string $relation, ObjectRef $object): self
    {
        $this->decisions[$this->decisionKey($subject, $relation, $object)] = true;

        return $this;
    }

    public function deny(ObjectRef $subject, string $relation, ObjectRef $object): self
    {
        $this->decisions[$this->decisionKey($subject, $relation, $object)] = false;

        return $this;
    }

    public function allowAll(): self
    {
        $this->allowAll = true;
        $this->denyAll = false;

        return $this;
    }

    public function denyAll(): self
    {
        $this->denyAll = true;
        $this->allowAll = false;

        return $this;
    }

    /**
     * @param list<string> $ids
     */
    public function willReturnObjects(
        ObjectRef $subject,
        string $relation,
        string $objectType,
        array $ids,
        ?string $nextCursor = null,
    ): self {
        $this->objects[$this->listKey($subject, $relation, $objectType)] = new ListResult($ids, $nextCursor);

        return $this;
    }

    /**
     * @param list<string> $ids
     */
    public function willReturnSubjects(
        ObjectRef $object,
        string $relation,
        string $subjectType,
        array $ids,
        ?string $nextCursor = null,
    ): self {
        $this->subjects[$this->listKey($object, $relation, $subjectType)] = new ListResult($ids, $nextCursor);

        return $this;
    }

    public function willExplain(ObjectRef $subject, string $relation, ObjectRef $object, Trace $trace): self
    {
        $this->traces[$this->decisionKey($subject, $relation, $object)] = $trace;

        return $this;
    }

    public function willExpand(ObjectRef $object, string $relation, UsersetTree $tree): self
    {
        $this->trees[$object->type . '|' . $object->id . '|' . $relation] = $tree;

        return $this;
    }

    public function willReturnAccessSet(ObjectRef $subject, string $relation, string $objectType, AccessSet $set): self
    {
        $this->accessSets[$this->listKey($subject, $relation, $objectType)] = $set;

        return $this;
    }

    public function check(ObjectRef $subject, string $relation, ObjectRef $object, array $contextualTuples = []): bool
    {
        $this->checks[] = ['subject' => $subject, 'relation' => $relation, 'object' => $object];

        return $this->decide($subject, $relation, $object);
    }

    public function checkBulk(array $requests, array $contextualTuples = []): array
    {
        $results = [];

        foreach ($requests as $index => $request) {
            if (!$request instanceof CheckRequest) {
                throw new RuntimeException(sprintf('Bulk check request %d must be a CheckRequest.', $index));
            }

            $results[$index] = $this->check($request->subject, $request->relation, $request->object, $contextualTuples);
        }

        return $results;
    }

    public function listObjects(
        ObjectRef $subject,
        string $relation,
        string $objectType,
        ?Page $page = null,
        array $contextualTuples = [],
    ): ListResult {
        return $this->objects[$this->listKey($subject, $relation, $objectType)] ?? new ListResult([]);
    }

    public function listSubjects(
        ObjectRef $object,
        string $relation,
        string $subjectType,
        ?Page $page = null,
        array $contextualTuples = [],
    ): ListResult {
        return $this->subjects[$this->listKey($object, $relation, $subjectType)] ?? new ListResult([]);
    }

    public function explain(ObjectRef $subject, string $relation, ObjectRef $object, ?int $maxNodes = null): Trace
    {
        return (
            $this->traces[$this->decisionKey($subject, $relation, $object)] ?? new Trace(
                (string) $object,
                $relation,
                (string) $subject,
                $this->decide($subject, $relation, $object),
            )
        );
    }

    public function expand(
        ObjectRef $object,
        string $relation,
        ?string $subjectType = null,
        ?int $maxLeaf = null,
    ): UsersetTree {
        return $this->trees[$object->type . '|' . $object->id . '|' . $relation] ?? new UsersetTree();
    }

    public function accessSet(ObjectRef $subject, string $relation, string $objectType): AccessSet
    {
        return (
            $this->accessSets[$this->listKey($subject, $relation, $objectType)] ?? throw UnsupportedOperation::create(
                'accessSet',
                'configure one with willReturnAccessSet()',
            )
        );
    }

    /**
     * @return list<array{subject: ObjectRef, relation: string, object: ObjectRef}>
     */
    public function recordedChecks(): array
    {
        return $this->checks;
    }

    public function assertChecked(ObjectRef $subject, string $relation, ObjectRef $object): void
    {
        foreach ($this->checks as $check) {
            if (
                $check['subject']->equals($subject)
                && $check['relation'] === $relation
                && $check['object']->equals($object)
            ) {
                return;
            }
        }

        throw new RuntimeException(sprintf(
            'Expected a check of %s %s %s, but it was not recorded.',
            $subject,
            $relation,
            $object,
        ));
    }

    public function assertNotChecked(ObjectRef $subject, string $relation, ObjectRef $object): void
    {
        foreach ($this->checks as $check) {
            if (
                $check['subject']->equals($subject)
                && $check['relation'] === $relation
                && $check['object']->equals($object)
            ) {
                throw new RuntimeException(sprintf(
                    'Did not expect a check of %s %s %s, but it was recorded.',
                    $subject,
                    $relation,
                    $object,
                ));
            }
        }
    }

    public function assertCheckCount(int $count): void
    {
        if (count($this->checks) !== $count) {
            throw new RuntimeException(sprintf('Expected %d recorded checks, got %d.', $count, count($this->checks)));
        }
    }

    public function reset(): void
    {
        $this->decisions = [];
        $this->objects = [];
        $this->subjects = [];
        $this->traces = [];
        $this->trees = [];
        $this->accessSets = [];
        $this->checks = [];
        $this->allowAll = false;
        $this->denyAll = false;
    }

    private function decide(ObjectRef $subject, string $relation, ObjectRef $object): bool
    {
        $key = $this->decisionKey($subject, $relation, $object);

        if (array_key_exists($key, $this->decisions)) {
            return $this->decisions[$key];
        }

        return $this->allowAll && !$this->denyAll;
    }

    private function decisionKey(ObjectRef $subject, string $relation, ObjectRef $object): string
    {
        return (string) $subject . '|' . $relation . '|' . (string) $object;
    }

    private function listKey(ObjectRef $subject, string $relation, string $type): string
    {
        return (string) $subject . '|' . $relation . '|' . $type;
    }
}

<?php

declare(strict_types=1);

namespace Fga\Testing;

use Fga\Access\AccessSet;
use Fga\AccessFilter;
use Fga\Action\Action;
use Fga\ActionSearcher;
use Fga\Evaluation\Decision;
use Fga\Evaluation\Evaluation;
use Fga\Evaluation\EvaluationRequest;
use Fga\Evaluation\EvaluationsRequest;
use Fga\Evaluation\EvaluationsResult;
use Fga\Evaluation\EvaluationsSemantic;
use Fga\Evaluator;
use Fga\Exception\UnsupportedOperation;
use Fga\Expand\ExpandRequest;
use Fga\Expander;
use Fga\Explainer;
use Fga\Options\RequestOptions;
use Fga\Page\PageInfo;
use Fga\Resource\Resource;
use Fga\Resource\ResourceType;
use Fga\ResourceSearcher;
use Fga\Search\ActionSearchRequest;
use Fga\Search\ActionSearchResult;
use Fga\Search\ResourceSearchRequest;
use Fga\Search\ResourceSearchResult;
use Fga\Search\SubjectSearchRequest;
use Fga\Search\SubjectSearchResult;
use Fga\Subject\Subject;
use Fga\Subject\SubjectType;
use Fga\SubjectSearcher;
use Fga\Trace\Trace;
use Fga\UsersetTree\UsersetTree;
use NoDiscard;
use Override;
use RuntimeException;

use function array_any;
use function array_key_exists;
use function count;
use function sprintf;

/**
 * An in-memory evaluator for application tests.
 *
 * Decisions default to deny; configure the grants each test needs. Every
 * evaluation is recorded so a test can assert that authorization was consulted.
 *
 * @api
 */
final class FakeEvaluator implements
    Evaluator,
    SubjectSearcher,
    ResourceSearcher,
    ActionSearcher,
    Explainer,
    Expander,
    AccessFilter
{
    /** @var array<string, bool> */
    private array $decisions = [];

    /** @var array<string, SubjectSearchResult> */
    private array $subjectResults = [];

    /** @var array<string, ResourceSearchResult> */
    private array $resourceResults = [];

    /** @var array<string, ActionSearchResult> */
    private array $actionResults = [];

    /** @var array<string, Trace> */
    private array $traces = [];

    /** @var array<string, UsersetTree> */
    private array $trees = [];

    /** @var array<string, AccessSet> */
    private array $accessSets = [];

    /** @var list<array{evaluation: Evaluation, options: RequestOptions}> */
    private array $evaluations = [];

    private bool $allowAll = false;

    public function allow(Subject $subject, Action $action, Resource $resource): self
    {
        $this->decisions[$this->decisionKey($subject, $action, $resource)] = true;

        return $this;
    }

    public function deny(Subject $subject, Action $action, Resource $resource): self
    {
        $this->decisions[$this->decisionKey($subject, $action, $resource)] = false;

        return $this;
    }

    public function allowAll(): self
    {
        $this->allowAll = true;

        return $this;
    }

    public function denyAll(): self
    {
        $this->allowAll = false;

        return $this;
    }

    /**
     * @param list<Subject> $subjects
     */
    public function willReturnSubjects(
        SubjectType $subjectType,
        Action $action,
        Resource $resource,
        array $subjects,
        ?PageInfo $page = null,
    ): self {
        $this->subjectResults[$this->subjectSearchKey($subjectType, $action, $resource)] = new SubjectSearchResult(
            $subjects,
            $page,
        );

        return $this;
    }

    /**
     * @param list<Resource> $resources
     */
    public function willReturnResources(
        Subject $subject,
        Action $action,
        ResourceType $resourceType,
        array $resources,
        ?PageInfo $page = null,
    ): self {
        $this->resourceResults[$this->resourceSearchKey($subject, $action, $resourceType)] = new ResourceSearchResult(
            $resources,
            $page,
        );

        return $this;
    }

    /**
     * @param list<Action> $actions
     */
    public function willReturnActions(
        Subject $subject,
        Resource $resource,
        array $actions,
        ?PageInfo $page = null,
    ): self {
        $this->actionResults[$this->actionSearchKey($subject, $resource)] = new ActionSearchResult($actions, $page);

        return $this;
    }

    public function willExplain(Subject $subject, Action $action, Resource $resource, Trace $trace): self
    {
        $this->traces[$this->decisionKey($subject, $action, $resource)] = $trace;

        return $this;
    }

    public function willExpand(Resource $resource, Action $action, UsersetTree $tree): self
    {
        $this->trees[$this->expandKey($resource, $action)] = $tree;

        return $this;
    }

    public function willReturnAccessSet(
        Subject $subject,
        Action $action,
        ResourceType $resourceType,
        AccessSet $set,
    ): self {
        $this->accessSets[$this->accessSetKey($subject, $action, $resourceType)] = $set;

        return $this;
    }

    #[NoDiscard]
    #[Override]
    public function evaluate(EvaluationRequest $request): Decision
    {
        $this->evaluations[] = ['evaluation' => $request->evaluation, 'options' => $request->options];

        return new Decision($this->decide($request->evaluation));
    }

    #[NoDiscard]
    #[Override]
    public function evaluateAll(EvaluationsRequest $request): EvaluationsResult
    {
        $decisions = [];

        foreach ($request->evaluations as $evaluation) {
            $this->evaluations[] = ['evaluation' => $evaluation, 'options' => $request->options];

            $decision = new Decision($this->decide($evaluation));
            $decisions[] = $decision;

            if ($request->semantic === EvaluationsSemantic::DenyOnFirstDeny && !$decision->decision) {
                break;
            }

            if ($request->semantic === EvaluationsSemantic::PermitOnFirstPermit && $decision->decision) {
                break;
            }
        }

        return new EvaluationsResult($decisions);
    }

    #[Override]
    public function searchSubjects(SubjectSearchRequest $request): SubjectSearchResult
    {
        return (
            $this->subjectResults[$this->subjectSearchKey(
                $request->subject,
                $request->action,
                $request->resource,
            )] ?? new SubjectSearchResult([])
        );
    }

    #[Override]
    public function searchResources(ResourceSearchRequest $request): ResourceSearchResult
    {
        return (
            $this->resourceResults[$this->resourceSearchKey(
                $request->subject,
                $request->action,
                $request->resource,
            )] ?? new ResourceSearchResult([])
        );
    }

    #[Override]
    public function searchActions(ActionSearchRequest $request): ActionSearchResult
    {
        return (
            $this->actionResults[$this->actionSearchKey(
                $request->subject,
                $request->resource,
            )] ?? new ActionSearchResult([])
        );
    }

    #[NoDiscard]
    #[Override]
    public function explain(EvaluationRequest $request, ?int $maxNodes = null): Trace
    {
        return (
            $this->traces[$this->decisionKey(
                $request->evaluation->subject,
                $request->evaluation->action,
                $request->evaluation->resource,
            )] ?? new Trace(
                (string) $request->evaluation->resource,
                $request->evaluation->action->name,
                (string) $request->evaluation->subject,
                $this->decide($request->evaluation),
            )
        );
    }

    #[NoDiscard]
    #[Override]
    public function expand(ExpandRequest $request): UsersetTree
    {
        return $this->trees[$this->expandKey($request->resource, $request->action)] ?? new UsersetTree();
    }

    #[Override]
    public function accessSet(
        Subject $subject,
        Action $action,
        ResourceType $resourceType,
        RequestOptions $options = new RequestOptions(),
    ): AccessSet {
        return (
            $this->accessSets[$this->accessSetKey(
                $subject,
                $action,
                $resourceType,
            )] ?? throw UnsupportedOperation::create('accessSet', 'configure one with willReturnAccessSet()')
        );
    }

    /**
     * @return list<array{evaluation: Evaluation, options: RequestOptions}>
     */
    public function recordedEvaluations(): array
    {
        return $this->evaluations;
    }

    public function assertEvaluated(Subject $subject, Action $action, Resource $resource): void
    {
        $found = array_any(
            $this->evaluations,
            static fn(array $recorded): bool => (
                $recorded['evaluation']->subject->type === $subject->type
                && $recorded['evaluation']->subject->id === $subject->id
                && $recorded['evaluation']->action->name === $action->name
                && $recorded['evaluation']->resource->type === $resource->type
                && $recorded['evaluation']->resource->id === $resource->id
            ),
        );

        if (!$found) {
            throw new RuntimeException(sprintf(
                'Expected an evaluation of %s %s %s, but it was not recorded.',
                $subject,
                $action,
                $resource,
            ));
        }
    }

    public function assertNotEvaluated(Subject $subject, Action $action, Resource $resource): void
    {
        $found = array_any(
            $this->evaluations,
            static fn(array $recorded): bool => (
                $recorded['evaluation']->subject->type === $subject->type
                && $recorded['evaluation']->subject->id === $subject->id
                && $recorded['evaluation']->action->name === $action->name
                && $recorded['evaluation']->resource->type === $resource->type
                && $recorded['evaluation']->resource->id === $resource->id
            ),
        );

        if ($found) {
            throw new RuntimeException(sprintf(
                'Did not expect an evaluation of %s %s %s, but it was recorded.',
                $subject,
                $action,
                $resource,
            ));
        }
    }

    public function assertEvaluationCount(int $count): void
    {
        if (count($this->evaluations) !== $count) {
            throw new RuntimeException(sprintf(
                'Expected %d recorded evaluations, got %d.',
                $count,
                count($this->evaluations),
            ));
        }
    }

    public function reset(): void
    {
        $this->decisions = [];
        $this->subjectResults = [];
        $this->resourceResults = [];
        $this->actionResults = [];
        $this->traces = [];
        $this->trees = [];
        $this->accessSets = [];
        $this->evaluations = [];
        $this->allowAll = false;
    }

    private function decide(Evaluation $evaluation): bool
    {
        $key = $this->decisionKey($evaluation->subject, $evaluation->action, $evaluation->resource);

        if (array_key_exists($key, $this->decisions)) {
            return $this->decisions[$key];
        }

        return $this->allowAll;
    }

    private function decisionKey(Subject $subject, Action $action, Resource $resource): string
    {
        return (string) $subject . '|' . $action->name . '|' . (string) $resource;
    }

    private function subjectSearchKey(SubjectType $subjectType, Action $action, Resource $resource): string
    {
        return $subjectType->type . '|' . $action->name . '|' . (string) $resource;
    }

    private function resourceSearchKey(Subject $subject, Action $action, ResourceType $resourceType): string
    {
        return (string) $subject . '|' . $action->name . '|' . $resourceType->type;
    }

    private function actionSearchKey(Subject $subject, Resource $resource): string
    {
        return (string) $subject . '|' . (string) $resource;
    }

    private function expandKey(Resource $resource, Action $action): string
    {
        return (string) $resource . '|' . $action->name;
    }

    private function accessSetKey(Subject $subject, Action $action, ResourceType $resourceType): string
    {
        return (string) $subject . '|' . $action->name . '|' . $resourceType->type;
    }
}

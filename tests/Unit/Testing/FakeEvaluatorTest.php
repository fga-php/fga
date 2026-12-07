<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Testing;

use Fga;
use Fga\Evaluation\EvaluationsSemantic;
use Fga\Exception\UnsupportedOperation;
use Fga\Testing\FakeEvaluator;
use Fga\Trace\Trace;
use Fga\UsersetTree\UsersetTree;
use PHPUnit\Framework\TestCase;
use RuntimeException;

use function array_map;

final class FakeEvaluatorTest extends TestCase
{
    private Fga\Subject\Subject $alice;
    private Fga\Action\Action $read;
    private Fga\Action\Action $write;
    private Fga\Resource\Resource $document;

    protected function setUp(): void
    {
        $this->alice = Fga\Subject\of('user', 'alice');
        $this->read = Fga\Action\of('can_read');
        $this->write = Fga\Action\of('can_write');
        $this->document = Fga\Resource\of('document', '1');
    }

    public function testItDeniesByDefaultAndRecordsEvaluations(): void
    {
        $evaluator = new FakeEvaluator();

        $decision = $evaluator->evaluate(Fga\Evaluation\request($this->alice, $this->read, $this->document));

        self::assertFalse($decision->decision);
        $evaluator->assertEvaluated($this->alice, $this->read, $this->document);
        $evaluator->assertEvaluationCount(1);
        self::assertCount(1, $evaluator->recordedEvaluations());
    }

    public function testItCanBeCreatedWithTheFactoryFunction(): void
    {
        self::assertInstanceOf(FakeEvaluator::class, Fga\Testing\fake());
    }

    public function testItAllowsAndDeniesSpecificEvaluations(): void
    {
        $evaluator = new FakeEvaluator()
            ->allow($this->alice, $this->read, $this->document)
            ->deny($this->alice, $this->write, $this->document);

        self::assertTrue($evaluator->evaluate(Fga\Evaluation\request(
            $this->alice,
            $this->read,
            $this->document,
        ))->decision);
        self::assertFalse($evaluator->evaluate(Fga\Evaluation\request(
            $this->alice,
            $this->write,
            $this->document,
        ))->decision);
    }

    public function testGlobalDecisionsApplyToUnknownEvaluations(): void
    {
        self::assertTrue(
            new FakeEvaluator()
                ->allowAll()
                ->evaluate(Fga\Evaluation\request($this->alice, $this->read, $this->document))
                ->decision,
        );
        self::assertFalse(
            new FakeEvaluator()
                ->denyAll()
                ->evaluate(Fga\Evaluation\request($this->alice, $this->read, $this->document))
                ->decision,
        );
    }

    public function testSpecificDecisionsOverrideGlobalDecisions(): void
    {
        $evaluator = new FakeEvaluator()
            ->allowAll()
            ->deny($this->alice, $this->write, $this->document);

        self::assertFalse($evaluator->evaluate(Fga\Evaluation\request(
            $this->alice,
            $this->write,
            $this->document,
        ))->decision);
    }

    public function testItEvaluatesBatches(): void
    {
        $evaluator = new FakeEvaluator()->allow($this->alice, $this->read, $this->document);

        $result = $evaluator->evaluateAll(Fga\Evaluation\batch([
            Fga\Evaluation\of($this->alice, $this->read, $this->document),
            Fga\Evaluation\of($this->alice, $this->write, $this->document),
        ]));

        self::assertSame(
            [true, false],
            array_map(static fn(Fga\Evaluation\Decision $decision): bool => $decision->decision, $result->evaluations),
        );
        $evaluator->assertEvaluationCount(2);
    }

    public function testItStopsOnTheFirstDenial(): void
    {
        $evaluator = new FakeEvaluator()->allow($this->alice, $this->read, $this->document);

        $result = $evaluator->evaluateAll(Fga\Evaluation\batch([
            Fga\Evaluation\of($this->alice, $this->read, $this->document),
            Fga\Evaluation\of($this->alice, $this->write, $this->document),
            Fga\Evaluation\of($this->alice, $this->read, $this->document),
        ], semantic: EvaluationsSemantic::DenyOnFirstDeny));

        self::assertCount(2, $result->evaluations);
        $evaluator->assertEvaluationCount(2);
    }

    public function testItStopsOnTheFirstPermit(): void
    {
        $evaluator = new FakeEvaluator()->allow($this->alice, $this->read, $this->document);

        $result = $evaluator->evaluateAll(Fga\Evaluation\batch([
            Fga\Evaluation\of($this->alice, $this->write, $this->document),
            Fga\Evaluation\of($this->alice, $this->read, $this->document),
            Fga\Evaluation\of($this->alice, $this->read, $this->document),
        ], semantic: EvaluationsSemantic::PermitOnFirstPermit));

        self::assertCount(2, $result->evaluations);
        self::assertTrue($result->evaluations[1]->decision);
        $evaluator->assertEvaluationCount(2);
    }

    public function testItRecordsRequestOptions(): void
    {
        $tuple = Fga\Options\contextual_tuple($this->alice, 'editor', $this->document);
        $evaluator = new FakeEvaluator();

        (void) $evaluator->evaluate(Fga\Evaluation\request(
            $this->alice,
            $this->read,
            $this->document,
            options: Fga\Options\of([$tuple]),
        ));

        $recorded = $evaluator->recordedEvaluations()[0] ?? null;

        self::assertNotNull($recorded);
        self::assertSame([$tuple], $recorded['options']->contextualTuples);
    }

    public function testItReturnsConfiguredSearches(): void
    {
        $evaluator = new FakeEvaluator()
            ->willReturnSubjects(
                Fga\Subject\type('user'),
                $this->read,
                $this->document,
                [Fga\Subject\of('user', 'alice')],
                Fga\Page\info('next'),
            )
            ->willReturnResources($this->alice, $this->read, Fga\Resource\type('document'), [Fga\Resource\of(
                'document',
                '1',
            )])
            ->willReturnActions($this->alice, $this->document, [Fga\Action\of('can_read')]);

        $subjects = $evaluator->searchSubjects(Fga\Search\subject_request(
            Fga\Subject\type('user'),
            $this->read,
            $this->document,
        ));
        $resources = $evaluator->searchResources(Fga\Search\resource_request(
            $this->alice,
            $this->read,
            Fga\Resource\type('document'),
        ));
        $actions = $evaluator->searchActions(Fga\Search\action_request($this->alice, $this->document));

        self::assertCount(1, $subjects->results);
        self::assertSame('next', $subjects->page?->nextCursor);
        self::assertCount(1, $resources->results);
        self::assertCount(1, $actions->results);
    }

    public function testSearchesDefaultToEmpty(): void
    {
        $evaluator = new FakeEvaluator();

        self::assertSame(
            [],
            $evaluator->searchSubjects(Fga\Search\subject_request(
                Fga\Subject\type('user'),
                $this->read,
                $this->document,
            ))->results,
        );
        self::assertSame(
            [],
            $evaluator->searchResources(Fga\Search\resource_request(
                $this->alice,
                $this->read,
                Fga\Resource\type('document'),
            ))->results,
        );
        self::assertSame(
            [],
            $evaluator->searchActions(Fga\Search\action_request($this->alice, $this->document))->results,
        );
    }

    public function testItReturnsConfiguredExplainAndExpand(): void
    {
        $trace = new Trace('document:1', 'can_read', 'user:alice', true);
        $tree = new UsersetTree();
        $evaluator = new FakeEvaluator()
            ->willExplain($this->alice, $this->read, $this->document, $trace)
            ->willExpand($this->document, $this->read, $tree);

        self::assertSame(
            $trace,
            $evaluator->explain(Fga\Evaluation\request($this->alice, $this->read, $this->document)),
        );
        self::assertSame($tree, $evaluator->expand(Fga\Expand\request($this->document, $this->read)));
    }

    public function testExplainDefaultsToTheDecision(): void
    {
        $evaluator = new FakeEvaluator()->allow($this->alice, $this->read, $this->document);

        $trace = $evaluator->explain(Fga\Evaluation\request($this->alice, $this->read, $this->document));

        self::assertTrue($trace->result);
        self::assertSame('document:1', $trace->object);
    }

    public function testExpandDefaultsToAnEmptyTree(): void
    {
        self::assertNull(new FakeEvaluator()->expand(Fga\Expand\request($this->document, $this->read))->root);
    }

    public function testItReturnsConfiguredAccessSets(): void
    {
        $set = Fga\Access\set('SELECT object_id FROM accessible_document_can_read(?, ?)', ['user', 'alice']);
        $evaluator = new FakeEvaluator()->willReturnAccessSet(
            $this->alice,
            $this->read,
            Fga\Resource\type('document'),
            $set,
        );

        self::assertSame($set, $evaluator->accessSet($this->alice, $this->read, Fga\Resource\type('document')));
    }

    public function testAccessSetRequiresConfiguration(): void
    {
        $this->expectException(UnsupportedOperation::class);

        new FakeEvaluator()->accessSet($this->alice, $this->read, Fga\Resource\type('document'));
    }

    public function testAssertionsFailWithHelpfulMessages(): void
    {
        $evaluator = new FakeEvaluator();

        try {
            $evaluator->assertEvaluated($this->alice, $this->read, $this->document);
            self::fail('The assertion should have failed.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('Expected an evaluation', $exception->getMessage());
        }

        (void) $evaluator->evaluate(Fga\Evaluation\request($this->alice, $this->read, $this->document));

        $this->expectException(RuntimeException::class);
        $evaluator->assertNotEvaluated($this->alice, $this->read, $this->document);
    }

    public function testAssertEvaluationCountFailsOnMismatch(): void
    {
        $this->expectException(RuntimeException::class);

        new FakeEvaluator()->assertEvaluationCount(1);
    }

    public function testResetClearsEverything(): void
    {
        $evaluator = new FakeEvaluator()
            ->allowAll()
            ->allow($this->alice, $this->read, $this->document);

        $evaluator->reset();

        self::assertFalse($evaluator->evaluate(Fga\Evaluation\request(
            $this->alice,
            $this->read,
            $this->document,
        ))->decision);
        $evaluator->assertEvaluationCount(1);
    }
}

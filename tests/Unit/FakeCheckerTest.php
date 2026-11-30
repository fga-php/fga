<?php

declare(strict_types=1);

namespace Fga\Tests\Unit;

use Fga\Data\AccessSet;
use Fga\Data\CheckRequest;
use Fga\Data\ObjectRef;
use Fga\Data\Page;
use Fga\Data\Trace;
use Fga\Data\UsersetTree;
use Fga\Exceptions\UnsupportedOperation;
use Fga\Testing\FakeChecker;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class FakeCheckerTest extends TestCase
{
    private ObjectRef $alice;
    private ObjectRef $document;

    protected function setUp(): void
    {
        $this->alice = ObjectRef::of('user', 'alice');
        $this->document = ObjectRef::of('document', '1');
    }

    public function testItDeniesByDefaultAndRecordsChecks(): void
    {
        $checker = new FakeChecker();

        self::assertFalse($checker->check($this->alice, 'can_read', $this->document));
        $checker->assertChecked($this->alice, 'can_read', $this->document);
        $checker->assertCheckCount(1);
        self::assertCount(1, $checker->recordedChecks());
    }

    public function testItAllowsAndDeniesSpecificChecks(): void
    {
        $checker = new FakeChecker()
            ->allow($this->alice, 'can_read', $this->document)
            ->deny($this->alice, 'can_write', $this->document);

        self::assertTrue($checker->check($this->alice, 'can_read', $this->document));
        self::assertFalse($checker->check($this->alice, 'can_write', $this->document));
    }

    public function testGlobalDecisionsApplyToUnknownChecks(): void
    {
        self::assertTrue(
            new FakeChecker()
                ->allowAll()
                ->check($this->alice, 'can_read', $this->document),
        );
        self::assertFalse(
            new FakeChecker()
                ->denyAll()
                ->allowAll()
                ->check($this->alice, 'can_read', $this->document),
        );
    }

    public function testSpecificDecisionsOverrideGlobalDecisions(): void
    {
        $checker = new FakeChecker()
            ->allowAll()
            ->deny($this->alice, 'can_write', $this->document);

        self::assertFalse($checker->check($this->alice, 'can_write', $this->document));
    }

    public function testItChecksBulkRequests(): void
    {
        $checker = new FakeChecker()->allow($this->alice, 'can_read', $this->document);

        $results = $checker->checkBulk([
            new CheckRequest($this->alice, 'can_read', $this->document),
            new CheckRequest($this->alice, 'can_write', $this->document),
        ]);

        self::assertSame([true, false], $results);
        $checker->assertCheckCount(2);
    }

    public function testItRejectsInvalidBulkRequests(): void
    {
        $this->expectException(RuntimeException::class);

        /** @phpstan-ignore argument.type */
        new FakeChecker()->checkBulk(['invalid']);
    }

    public function testItReturnsConfiguredLists(): void
    {
        $checker = new FakeChecker()
            ->willReturnObjects($this->alice, 'can_read', 'document', ['1', '2'], '2')
            ->willReturnSubjects($this->document, 'can_read', 'user', ['alice'], null);

        $objects = $checker->listObjects($this->alice, 'can_read', 'document', new Page(2));
        $subjects = $checker->listSubjects($this->document, 'can_read', 'user');

        self::assertSame(['1', '2'], $objects->ids);
        self::assertSame('2', $objects->nextCursor);
        self::assertSame(['alice'], $subjects->ids);
        self::assertNull($subjects->nextCursor);
    }

    public function testListsDefaultToEmpty(): void
    {
        $checker = new FakeChecker();

        self::assertTrue($checker->listObjects($this->alice, 'can_read', 'document')->isEmpty());
        self::assertTrue($checker->listSubjects($this->document, 'can_read', 'user')->isEmpty());
    }

    public function testItReturnsConfiguredExplainAndExpand(): void
    {
        $trace = new Trace('document:1', 'can_read', 'user:alice', true);
        $tree = new UsersetTree();
        $checker = new FakeChecker()
            ->willExplain($this->alice, 'can_read', $this->document, $trace)
            ->willExpand($this->document, 'can_read', $tree);

        self::assertSame($trace, $checker->explain($this->alice, 'can_read', $this->document));
        self::assertSame($tree, $checker->expand($this->document, 'can_read'));
    }

    public function testExplainDefaultsToTheDecision(): void
    {
        $checker = new FakeChecker()->allow($this->alice, 'can_read', $this->document);

        $trace = $checker->explain($this->alice, 'can_read', $this->document);

        self::assertTrue($trace->result);
        self::assertSame('document:1', $trace->object);
    }

    public function testExpandDefaultsToAnEmptyTree(): void
    {
        self::assertNull(new FakeChecker()->expand($this->document, 'can_read')->root);
    }

    public function testItReturnsConfiguredAccessSets(): void
    {
        $set = new AccessSet('SELECT object_id FROM accessible_document_can_read(?, ?)', ['user', 'alice']);
        $checker = new FakeChecker()->willReturnAccessSet($this->alice, 'can_read', 'document', $set);

        self::assertSame($set, $checker->accessSet($this->alice, 'can_read', 'document'));
    }

    public function testAccessSetRequiresConfiguration(): void
    {
        $this->expectException(UnsupportedOperation::class);

        new FakeChecker()->accessSet($this->alice, 'can_read', 'document');
    }

    public function testAssertionsFailWithHelpfulMessages(): void
    {
        $checker = new FakeChecker();

        try {
            $checker->assertChecked($this->alice, 'can_read', $this->document);
            self::fail('The assertion should have failed.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('Expected a check', $exception->getMessage());
        }

        $checker->check($this->alice, 'can_read', $this->document);

        $this->expectException(RuntimeException::class);
        $checker->assertNotChecked($this->alice, 'can_read', $this->document);
    }

    public function testAssertCheckCountFailsOnMismatch(): void
    {
        $this->expectException(RuntimeException::class);

        new FakeChecker()->assertCheckCount(1);
    }

    public function testResetClearsEverything(): void
    {
        $checker = new FakeChecker()
            ->allowAll()
            ->allow($this->alice, 'can_read', $this->document);

        $checker->reset();

        self::assertFalse($checker->check($this->alice, 'can_read', $this->document));
        $checker->assertCheckCount(1);
    }
}

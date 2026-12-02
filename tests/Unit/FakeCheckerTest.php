<?php

declare(strict_types=1);

namespace Fga\Tests\Unit;

use Fga;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class FakeCheckerTest extends TestCase
{
    private Fga\ObjectRef $alice;
    private Fga\ObjectRef $document;

    protected function setUp(): void
    {
        $this->alice = Fga\ObjectRef::of('user', 'alice');
        $this->document = Fga\ObjectRef::of('document', '1');
    }

    public function testItDeniesByDefaultAndRecordsChecks(): void
    {
        $checker = new Fga\FakeChecker();

        self::assertFalse($checker->check($this->alice, 'can_read', $this->document));
        $checker->assertChecked($this->alice, 'can_read', $this->document);
        $checker->assertCheckCount(1);
        self::assertCount(1, $checker->recordedChecks());
    }

    public function testItAllowsAndDeniesSpecificChecks(): void
    {
        $checker = new Fga\FakeChecker()
            ->allow($this->alice, 'can_read', $this->document)
            ->deny($this->alice, 'can_write', $this->document);

        self::assertTrue($checker->check($this->alice, 'can_read', $this->document));
        self::assertFalse($checker->check($this->alice, 'can_write', $this->document));
    }

    public function testGlobalDecisionsApplyToUnknownChecks(): void
    {
        self::assertTrue(
            new Fga\FakeChecker()
                ->allowAll()
                ->check($this->alice, 'can_read', $this->document),
        );
        self::assertFalse(
            new Fga\FakeChecker()
                ->denyAll()
                ->check($this->alice, 'can_read', $this->document),
        );
    }

    public function testSpecificDecisionsOverrideGlobalDecisions(): void
    {
        $checker = new Fga\FakeChecker()
            ->allowAll()
            ->deny($this->alice, 'can_write', $this->document);

        self::assertFalse($checker->check($this->alice, 'can_write', $this->document));
    }

    public function testItChecksBulkRequests(): void
    {
        $checker = new Fga\FakeChecker()->allow($this->alice, 'can_read', $this->document);

        $results = $checker->checkBulk([
            new Fga\CheckRequest($this->alice, 'can_read', $this->document),
            new Fga\CheckRequest($this->alice, 'can_write', $this->document),
        ]);

        self::assertSame([true, false], $results);
        $checker->assertCheckCount(2);
    }

    public function testItRejectsInvalidBulkRequests(): void
    {
        $this->expectException(RuntimeException::class);

        /** @phpstan-ignore argument.type */
        (void) new Fga\FakeChecker()->checkBulk(['invalid']);
    }

    public function testItReturnsConfiguredLists(): void
    {
        $checker = new Fga\FakeChecker()
            ->willReturnObjects($this->alice, 'can_read', 'document', ['1', '2'], '2')
            ->willReturnSubjects($this->document, 'can_read', 'user', ['alice'], null);

        $objects = $checker->listObjects($this->alice, 'can_read', 'document', new Fga\Page(2));
        $subjects = $checker->listSubjects($this->document, 'can_read', 'user');

        self::assertSame(['1', '2'], $objects->ids);
        self::assertSame('2', $objects->nextCursor);
        self::assertSame(['alice'], $subjects->ids);
        self::assertNull($subjects->nextCursor);
    }

    public function testListsDefaultToEmpty(): void
    {
        $checker = new Fga\FakeChecker();

        self::assertTrue($checker->listObjects($this->alice, 'can_read', 'document')->isEmpty());
        self::assertTrue($checker->listSubjects($this->document, 'can_read', 'user')->isEmpty());
    }

    public function testItReturnsConfiguredExplainAndExpand(): void
    {
        $trace = new Fga\Trace('document:1', 'can_read', 'user:alice', true);
        $tree = new Fga\UsersetTree();
        $checker = new Fga\FakeChecker()
            ->willExplain($this->alice, 'can_read', $this->document, $trace)
            ->willExpand($this->document, 'can_read', $tree);

        self::assertSame($trace, $checker->explain($this->alice, 'can_read', $this->document));
        self::assertSame($tree, $checker->expand($this->document, 'can_read'));
    }

    public function testExplainDefaultsToTheDecision(): void
    {
        $checker = new Fga\FakeChecker()->allow($this->alice, 'can_read', $this->document);

        $trace = $checker->explain($this->alice, 'can_read', $this->document);

        self::assertTrue($trace->result);
        self::assertSame('document:1', $trace->object);
    }

    public function testExpandDefaultsToAnEmptyTree(): void
    {
        self::assertNull(new Fga\FakeChecker()->expand($this->document, 'can_read')->root);
    }

    public function testItReturnsConfiguredAccessSets(): void
    {
        $set = new Fga\AccessSet('SELECT object_id FROM accessible_document_can_read(?, ?)', ['user', 'alice']);
        $checker = new Fga\FakeChecker()->willReturnAccessSet($this->alice, 'can_read', 'document', $set);

        self::assertSame($set, $checker->accessSet($this->alice, 'can_read', 'document'));
    }

    public function testAccessSetRequiresConfiguration(): void
    {
        $this->expectException(Fga\UnsupportedOperation::class);

        new Fga\FakeChecker()->accessSet($this->alice, 'can_read', 'document');
    }

    public function testAssertionsFailWithHelpfulMessages(): void
    {
        $checker = new Fga\FakeChecker();

        try {
            $checker->assertChecked($this->alice, 'can_read', $this->document);
            self::fail('The assertion should have failed.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('Expected a check', $exception->getMessage());
        }

        (void) $checker->check($this->alice, 'can_read', $this->document);

        $this->expectException(RuntimeException::class);
        $checker->assertNotChecked($this->alice, 'can_read', $this->document);
    }

    public function testAssertCheckCountFailsOnMismatch(): void
    {
        $this->expectException(RuntimeException::class);

        new Fga\FakeChecker()->assertCheckCount(1);
    }

    public function testResetClearsEverything(): void
    {
        $checker = new Fga\FakeChecker()
            ->allowAll()
            ->allow($this->alice, 'can_read', $this->document);

        $checker->reset();

        self::assertFalse($checker->check($this->alice, 'can_read', $this->document));
        $checker->assertCheckCount(1);
    }
}

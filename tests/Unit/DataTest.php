<?php

declare(strict_types=1);

namespace Fga\Tests\Unit;

use Fga;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Psl\Type\Exception\AssertException;

final class DataTest extends TestCase
{
    public function testListResultReportsMorePages(): void
    {
        $result = new Fga\ListResult(['a', 'b'], 'b');

        self::assertTrue($result->hasMore());
        self::assertFalse($result->isEmpty());
        self::assertFalse(new Fga\ListResult([])->hasMore());
        self::assertTrue(new Fga\ListResult([])->isEmpty());
    }

    public function testPageRejectsAnInvalidLimit(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Fga\Page(0);
    }

    public function testPageOfReturnsNullForNoLimit(): void
    {
        self::assertNull(Fga\Page::of(null));
        self::assertSame(25, Fga\Page::of(25)?->limit);
    }

    public function testPageWithersReturnModifiedCopies(): void
    {
        $page = new Fga\Page(10, 'a');

        $after = $page->withAfter('b');
        self::assertNotSame($page, $after);
        self::assertSame('b', $after->after);
        self::assertSame(10, $after->limit);

        $limited = $page->withLimit(25);
        self::assertNotSame($page, $limited);
        self::assertSame(25, $limited->limit);
        self::assertSame('a', $limited->after);
    }

    public function testWithLimitRejectsAnInvalidLimit(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Fga\Page(10)->withLimit(0);
    }

    public function testAccessSetCarriesSqlAndBindings(): void
    {
        $set = new Fga\AccessSet('SELECT object_id FROM accessible_objects(?, ?, ?, ?)', [
            'user',
            'alice',
            'can_read',
            'document',
        ]);

        self::assertSame('SELECT object_id FROM accessible_objects(?, ?, ?, ?)', $set->sql);
        self::assertCount(4, $set->bindings);
    }

    public function testItHydratesATrace(): void
    {
        $trace = Fga\Trace::fromArray([
            'object' => 'document:1',
            'relation' => 'viewer',
            'subject' => 'user:alice',
            'result' => true,
            'node_count' => 2,
            'truncated' => true,
            'root' => [
                'type' => 'userset',
                'label' => 'via team',
                'result' => true,
                'evidence' => [
                    [
                        'subject_type' => 'user',
                        'subject_id' => 'alice',
                        'relation' => 'member',
                        'object_type' => 'team',
                        'object_id' => 'eng',
                    ],
                ],
                'children' => [
                    ['type' => 'direct', 'result' => true],
                ],
                'users' => [
                    ['type' => 'user', 'id' => '*'],
                ],
            ],
        ]);

        self::assertSame('document:1', $trace->object);
        self::assertSame('viewer', $trace->relation);
        self::assertSame('user:alice', $trace->subject);
        self::assertTrue($trace->result);
        self::assertTrue($trace->truncated);
        self::assertSame(2, $trace->nodeCount);
        self::assertNotNull($trace->root);
        self::assertSame('userset', $trace->root->type);
        self::assertSame('via team', $trace->root->label);
        self::assertCount(1, $trace->root->evidence);
        self::assertSame('alice', $trace->root->evidence[0]->subjectId);
        self::assertCount(1, $trace->root->children);
        self::assertSame('direct', $trace->root->children[0]->type);
        self::assertCount(1, $trace->root->users);
        self::assertSame('*', $trace->root->users[0]->id);
    }

    public function testItSerializesATraceBackToTheWireFormat(): void
    {
        $trace = new Fga\Trace(
            'document:1',
            'viewer',
            'user:alice',
            true,
            new Fga\TraceNode('direct', 'direct grant', [], [], [], true),
            false,
            1,
        );

        $data = $trace->toArray();

        self::assertSame('document:1', $data['object']);
        self::assertSame('viewer', $data['relation']);
        self::assertSame('user:alice', $data['subject']);
        self::assertTrue($data['result']);
        self::assertSame('direct', $data['root']['type']);
        self::assertTrue($data['root']['result']);
        self::assertFalse($data['truncated']);
        self::assertSame(1, $data['node_count']);
    }

    public function testItRejectsAMalformedTrace(): void
    {
        $this->expectException(AssertException::class);

        Fga\Trace::fromArray([]);
    }

    public function testItHydratesAndFlattensAUsersetTree(): void
    {
        $tree = Fga\UsersetTree::fromArray([
            'root' => [
                'name' => 'document:1#viewer',
                'union' => [
                    'nodes' => [
                        [
                            'name' => 'document:1#viewer',
                            'leaf' => [
                                'users' => [
                                    'users' => ['user:bob', 'user:alice', 'user:alice'],
                                    'users_truncated' => true,
                                ],
                            ],
                        ],
                        [
                            'name' => 'document:1#viewer',
                            'intersection' => [
                                'nodes' => [
                                    [
                                        'name' => 'document:1#viewer',
                                        'leaf' => ['users' => ['users' => ['user:carol']]],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'name' => 'document:1#viewer',
                            'difference' => [
                                'base' => [
                                    'name' => 'document:1#viewer',
                                    'leaf' => ['users' => ['users' => ['user:dave']]],
                                ],
                                'subtract' => [
                                    'name' => 'document:1#viewer',
                                    'leaf' => ['users' => ['users' => ['user:erin']]],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        self::assertSame(['user:alice', 'user:bob', 'user:carol', 'user:dave'], $tree->flattenUsers());
        self::assertNotNull($tree->root);
        self::assertNotNull($tree->root->union);
        self::assertCount(3, $tree->root->union->nodes);
        self::assertTrue($tree->root->union->nodes[0]->leaf?->users?->usersTruncated);
    }

    public function testAnEmptyTreeFlattensToAnEmptyList(): void
    {
        self::assertSame([], new Fga\UsersetTree()->flattenUsers());
    }

    public function testItHydratesComputedAndTupleToUsersetLeaves(): void
    {
        $tree = Fga\UsersetTree::fromArray([
            'root' => [
                'name' => 'document:1#viewer',
                'leaf' => [
                    'tuple_to_userset' => [
                        'tupleset' => 'parent',
                        'computed' => [
                            ['userset' => 'folder:1#viewer'],
                        ],
                    ],
                ],
            ],
        ]);

        self::assertNotNull($tree->root?->leaf?->tupleToUserset);
        self::assertSame('parent', $tree->root->leaf->tupleToUserset->tupleset);
        self::assertSame('folder:1#viewer', $tree->root->leaf->tupleToUserset->computed[0]->userset);
        self::assertSame([], $tree->flattenUsers());
    }

    public function testItHydratesAComputedLeaf(): void
    {
        $tree = Fga\UsersetTree::fromArray([
            'root' => [
                'name' => 'document:1#viewer',
                'leaf' => ['computed' => ['userset' => 'document:1#editor']],
            ],
        ]);

        self::assertSame('document:1#editor', $tree->root?->leaf?->computed?->userset);
    }
}

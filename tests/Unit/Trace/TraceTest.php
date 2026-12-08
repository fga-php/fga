<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Trace;

use Fga;
use Fga\Trace\Trace;
use Fga\Trace\TraceNode;
use PHPUnit\Framework\TestCase;
use Psl\Type\Exception\AssertException;

final class TraceTest extends TestCase
{
    public function testItHydratesATrace(): void
    {
        $trace = Fga\Trace\from_array([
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
        $trace = new Trace(
            'document:1',
            'viewer',
            'user:alice',
            true,
            new TraceNode('direct', 'direct grant', [], [], [], true),
            false,
            1,
        );

        $data = Fga\Trace\to_array($trace);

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

        Fga\Trace\from_array([]);
    }

    public function testItRejectsANegativeNodeCount(): void
    {
        $this->expectException(AssertException::class);

        Fga\Trace\from_array([
            'object' => 'document:1',
            'relation' => 'viewer',
            'node_count' => -1,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Access;

use Fga;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class AccessSetTest extends TestCase
{
    public function testAccessSetCarriesSqlAndBindings(): void
    {
        $set = Fga\Access\set('SELECT object_id FROM accessible_objects(?, ?, ?, ?)', [
            'user',
            'alice',
            'can_read',
            'document',
        ]);

        self::assertSame('SELECT object_id FROM accessible_objects(?, ?, ?, ?)', $set->sql);
        self::assertCount(4, $set->bindings);
    }

    public function testItRejectsEmptySql(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Access\set('');
    }
}

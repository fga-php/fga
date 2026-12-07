<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Action;

use Fga;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ActionTest extends TestCase
{
    public function testItCreatesAnAction(): void
    {
        $action = Fga\Action\of('can_read', ['method' => 'GET']);

        self::assertSame('can_read', $action->name);
        self::assertSame(['method' => 'GET'], $action->properties);
        self::assertSame('can_read', (string) $action);
    }

    public function testItRejectsAnEmptyName(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Action\of('');
    }
}

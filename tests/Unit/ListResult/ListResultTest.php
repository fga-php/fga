<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\ListResult;

use Fga;
use PHPUnit\Framework\TestCase;

final class ListResultTest extends TestCase
{
    public function testListResultReportsMorePages(): void
    {
        $result = Fga\ListResult\of(['a', 'b'], 'b');

        self::assertTrue(Fga\ListResult\has_more($result));
        self::assertFalse(Fga\ListResult\is_empty($result));
        self::assertFalse(Fga\ListResult\has_more(Fga\ListResult\of([])));
        self::assertTrue(Fga\ListResult\is_empty(Fga\ListResult\of([])));
    }
}

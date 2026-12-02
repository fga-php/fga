<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Page;

use Fga;
use Fga\Page\Page;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class PageTest extends TestCase
{
    public function testPageRejectsAnInvalidLimit(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Page(0);
    }

    public function testPageOfReturnsNullForNoLimit(): void
    {
        self::assertNull(Fga\Page\of(null));
        self::assertSame(25, Fga\Page\of(25)?->limit);
    }

    public function testPageWithersReturnModifiedCopies(): void
    {
        $page = new Page(10, 'a');

        $after = Fga\Page\with_after($page, 'b');
        self::assertNotSame($page, $after);
        self::assertSame('b', $after->after);
        self::assertSame(10, $after->limit);

        $limited = Fga\Page\with_limit($page, 25);
        self::assertNotSame($page, $limited);
        self::assertSame(25, $limited->limit);
        self::assertSame('a', $limited->after);
    }

    public function testWithLimitRejectsAnInvalidLimit(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Page\with_limit(new Page(10), 0);
    }
}

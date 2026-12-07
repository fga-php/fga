<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Page;

use Fga;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class PageTest extends TestCase
{
    public function testItCreatesAPageRequest(): void
    {
        $page = Fga\Page\request('cursor', 25, ['sort' => 'name']);

        self::assertSame('cursor', $page->cursor);
        self::assertSame(25, $page->limit);
        self::assertSame(['sort' => 'name'], $page->properties);
    }

    public function testItAllowsNoPagination(): void
    {
        $page = Fga\Page\request();

        self::assertNull($page->cursor);
        self::assertNull($page->limit);
    }

    public function testItRejectsANegativeLimit(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Page\request(limit: -1);
    }

    public function testItCreatesPageInfo(): void
    {
        $page = Fga\Page\info('next', 10, 100, ['estimated' => false]);

        self::assertSame('next', $page->nextCursor);
        self::assertSame(10, $page->count);
        self::assertSame(100, $page->total);
        self::assertSame(['estimated' => false], $page->properties);
        self::assertTrue(Fga\Page\has_more($page));
        self::assertFalse(Fga\Page\has_more(Fga\Page\info('')));
    }

    public function testItRejectsNegativeCounts(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Page\info('next', -1);
    }

    public function testItRejectsNegativeTotals(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Page\info('next', total: -1);
    }
}

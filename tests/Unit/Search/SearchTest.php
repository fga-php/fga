<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Search;

use Fga;
use PHPUnit\Framework\TestCase;

final class SearchTest extends TestCase
{
    public function testItCreatesASubjectSearch(): void
    {
        $request = Fga\Search\subject_request(
            Fga\Subject\type('user'),
            Fga\Action\of('can_read'),
            Fga\Resource\of('document', '1'),
            page: Fga\Page\request(limit: 10),
        );

        self::assertSame('user', $request->subject->type);
        self::assertSame('can_read', $request->action->name);
        self::assertSame(10, $request->page?->limit);

        $result = Fga\Search\subject_result([Fga\Subject\of('user', 'alice')], Fga\Page\info(''));

        self::assertCount(1, $result->results);
        self::assertSame('', $result->page?->nextCursor);
    }

    public function testItCreatesAResourceSearch(): void
    {
        $request = Fga\Search\resource_request(
            Fga\Subject\of('user', 'alice'),
            Fga\Action\of('can_read'),
            Fga\Resource\type('document'),
        );

        self::assertSame('document', $request->resource->type);

        $result = Fga\Search\resource_result([Fga\Resource\of('document', '1')]);

        self::assertCount(1, $result->results);
        self::assertNull($result->page);
    }

    public function testItCreatesAnActionSearch(): void
    {
        $request = Fga\Search\action_request(Fga\Subject\of('user', 'alice'), Fga\Resource\of('document', '1'));

        self::assertSame('alice', $request->subject->id);

        $result = Fga\Search\action_result([Fga\Action\of('can_read')]);

        self::assertCount(1, $result->results);
        self::assertSame('can_read', $result->results[0]->name);
    }
}

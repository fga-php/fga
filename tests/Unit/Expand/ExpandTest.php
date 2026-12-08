<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Expand;

use Fga;
use Fga\Options\RequestOptions;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ExpandTest extends TestCase
{
    public function testItCreatesAnExpandRequest(): void
    {
        $resource = Fga\Resource\of('document', '1');
        $action = Fga\Action\of('can_read');
        $options = new RequestOptions();

        $request = Fga\Expand\request($resource, $action, 'user', 50, $options);

        self::assertSame($resource, $request->resource);
        self::assertSame($action, $request->action);
        self::assertSame('user', $request->subjectType);
        self::assertSame(50, $request->maxLeaf);
        self::assertSame($options, $request->options);
    }

    public function testItRejectsANegativeMaxLeaf(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Expand\request(Fga\Resource\of('document', '1'), Fga\Action\of('can_read'), maxLeaf: -1);
    }
}

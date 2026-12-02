<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Check;

use Fga;
use PHPUnit\Framework\TestCase;

final class CheckTest extends TestCase
{
    public function testItCreatesACheckRequest(): void
    {
        $alice = Fga\ObjectRef\of('user', 'alice');
        $document = Fga\ObjectRef\of('document', '123');

        $request = Fga\Check\check_request($alice, 'can_read', $document);

        self::assertSame($alice, $request->subject);
        self::assertSame('can_read', $request->relation);
        self::assertSame($document, $request->object);
    }

    public function testItCreatesAContextualTuple(): void
    {
        $alice = Fga\ObjectRef\of('user', 'alice');
        $document = Fga\ObjectRef\of('document', '123');

        $tuple = Fga\Check\contextual_tuple($alice, 'can_read', $document);

        self::assertSame($alice, $tuple->subject);
        self::assertSame('can_read', $tuple->relation);
        self::assertSame($document, $tuple->object);
    }
}

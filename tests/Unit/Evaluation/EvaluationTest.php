<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Evaluation;

use Fga;
use Fga\Options\RequestOptions;
use PHPUnit\Framework\TestCase;

final class EvaluationTest extends TestCase
{
    public function testItCreatesAnEvaluation(): void
    {
        $subject = Fga\Subject\of('user', 'alice');
        $action = Fga\Action\of('can_read');
        $resource = Fga\Resource\of('document', '1');

        $evaluation = Fga\Evaluation\of($subject, $action, $resource, ['time' => 'now']);

        self::assertSame($subject, $evaluation->subject);
        self::assertSame($action, $evaluation->action);
        self::assertSame($resource, $evaluation->resource);
        self::assertSame(['time' => 'now'], $evaluation->context);
    }

    public function testItCreatesASingleRequest(): void
    {
        $options = new RequestOptions();
        $request = Fga\Evaluation\request(
            Fga\Subject\of('user', 'alice'),
            Fga\Action\of('can_read'),
            Fga\Resource\of('document', '1'),
            options: $options,
        );

        self::assertSame('user', $request->evaluation->subject->type);
        self::assertSame($options, $request->options);
    }

    public function testItCreatesDecisions(): void
    {
        self::assertTrue(Fga\Evaluation\allow()->allowed);
        self::assertFalse(Fga\Evaluation\deny()->allowed);
        self::assertSame(['reason' => 'x'], Fga\Evaluation\decide(true, ['reason' => 'x'])->context);
    }
}

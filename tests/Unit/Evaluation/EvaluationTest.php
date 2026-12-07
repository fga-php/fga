<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Evaluation;

use Fga;
use Fga\Evaluation\EvaluationsSemantic;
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

    public function testItCreatesABatchRequest(): void
    {
        $first = Fga\Evaluation\of(
            Fga\Subject\of('user', 'alice'),
            Fga\Action\of('can_read'),
            Fga\Resource\of('document', '1'),
        );
        $options = new RequestOptions();

        $request = Fga\Evaluation\batch([$first], $options, EvaluationsSemantic::DenyOnFirstDeny);

        self::assertSame([$first], $request->evaluations);
        self::assertSame($options, $request->options);
        self::assertSame(EvaluationsSemantic::DenyOnFirstDeny, $request->semantic);
    }

    public function testItCreatesDecisions(): void
    {
        self::assertTrue(Fga\Evaluation\allow()->decision);
        self::assertFalse(Fga\Evaluation\deny()->decision);
        self::assertSame(['reason' => 'x'], Fga\Evaluation\decide(true, ['reason' => 'x'])->context);
    }

    public function testItCreatesABatchResult(): void
    {
        $decision = Fga\Evaluation\allow();
        $result = Fga\Evaluation\result([$decision]);

        self::assertSame([$decision], $result->evaluations);
    }

    public function testSemanticValues(): void
    {
        self::assertSame('execute_all', EvaluationsSemantic::ExecuteAll->value);
        self::assertSame('deny_on_first_deny', EvaluationsSemantic::DenyOnFirstDeny->value);
        self::assertSame('permit_on_first_permit', EvaluationsSemantic::PermitOnFirstPermit->value);
    }
}

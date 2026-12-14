<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Evaluation\Batch;

use Fga;
use Fga\Evaluation\Batch\BatchSemantic;
use Fga\Options\RequestOptions;
use PHPUnit\Framework\TestCase;

final class BatchTest extends TestCase
{
    public function testItCreatesABatchRequest(): void
    {
        $first = Fga\Evaluation\of(
            Fga\Subject\of('user', 'alice'),
            Fga\Action\of('can_read'),
            Fga\Resource\of('document', '1'),
        );
        $options = new RequestOptions();

        $request = Fga\Evaluation\Batch\request([$first], $options, BatchSemantic::DenyOnFirstDeny);

        self::assertSame([$first], $request->evaluations);
        self::assertSame($options, $request->options);
        self::assertSame(BatchSemantic::DenyOnFirstDeny, $request->semantic);
    }

    public function testItCreatesABatchResult(): void
    {
        $decision = Fga\Evaluation\allow();
        $result = Fga\Evaluation\Batch\result([$decision]);

        self::assertSame([$decision], $result->decisions);
    }

    public function testSemanticValues(): void
    {
        self::assertSame('execute_all', BatchSemantic::ExecuteAll->value);
        self::assertSame('deny_on_first_deny', BatchSemantic::DenyOnFirstDeny->value);
        self::assertSame('permit_on_first_permit', BatchSemantic::PermitOnFirstPermit->value);
    }
}

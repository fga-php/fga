<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Options;

use Fga;
use Fga\Options\RequestExtension;
use Fga\Options\RequestOptions;
use PHPUnit\Framework\TestCase;

final class OptionsTest extends TestCase
{
    public function testItCreatesOptions(): void
    {
        $extension = new class implements RequestExtension {};
        $subject = Fga\Subject\of('user', 'alice');
        $action = Fga\Action\of('editor');
        $resource = Fga\Resource\of('document', '1');
        $tuple = Fga\Options\contextual_tuple($subject, $action, $resource);

        $options = Fga\Options\of([$tuple], ['driver' => $extension]);

        self::assertSame([$tuple], $options->contextualTuples);
        self::assertSame(['driver' => $extension], $options->extensions);
    }

    public function testContextualTupleAcceptsAnActionName(): void
    {
        $tuple = Fga\Options\contextual_tuple(
            Fga\Subject\of('user', 'alice'),
            'editor',
            Fga\Resource\of('document', '1'),
        );

        self::assertSame('editor', $tuple->action->name);
    }

    public function testItDefaultsToNoOptions(): void
    {
        $options = new RequestOptions();

        self::assertSame([], $options->contextualTuples);
        self::assertSame([], $options->extensions);
    }
}

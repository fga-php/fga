<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Resource;

use Fga;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ResourceTest extends TestCase
{
    public function testItCreatesAResource(): void
    {
        $resource = Fga\Resource\of('document', '123', ['title' => 'Report']);

        self::assertSame('document', $resource->type);
        self::assertSame('123', $resource->id);
        self::assertSame(['title' => 'Report'], $resource->properties);
        self::assertSame('document:123', (string) $resource);
    }

    public function testItCreatesAType(): void
    {
        $type = Fga\Resource\type('document', ['kind' => 'record']);

        self::assertSame('document', $type->type);
        self::assertSame(['kind' => 'record'], $type->properties);
        self::assertSame('document', (string) $type);
    }

    public function testItParsesAResourceReference(): void
    {
        $resource = Fga\Resource\parse('document:123');

        self::assertSame('document', $resource->type);
        self::assertSame('123', $resource->id);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidReferences(): array
    {
        return [
            'empty' => [''],
            'no separator' => ['document'],
            'empty type' => [':123'],
            'empty id' => ['document:'],
        ];
    }

    #[DataProvider('invalidReferences')]
    public function testItRejectsInvalidReferences(string $reference): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Resource\parse($reference);
    }

    public function testItRejectsAnEmptyId(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Resource\of('document', '');
    }

    public function testItRejectsAnInvalidType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Resource\of('document:bad', '123');
    }
}

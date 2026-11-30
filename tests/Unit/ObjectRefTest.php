<?php

declare(strict_types=1);

namespace Fga\Tests\Unit;

use Fga\Data\ObjectRef;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ObjectRefTest extends TestCase
{
    public function testItCreatesAnObject(): void
    {
        $object = ObjectRef::of('document', '123');

        self::assertSame('document', $object->type);
        self::assertSame('123', $object->id);
        self::assertSame('document:123', (string) $object);
        self::assertFalse($object->isWildcard());
        self::assertFalse($object->isUserset());
        self::assertNull($object->usersetRelation());
    }

    public function testItCreatesAUserset(): void
    {
        $object = ObjectRef::userset('team', 'eng', 'member');

        self::assertSame('team:eng#member', (string) $object);
        self::assertTrue($object->isUserset());
        self::assertSame('member', $object->usersetRelation());
    }

    public function testItCreatesAWildcard(): void
    {
        $object = ObjectRef::wildcard('user');

        self::assertSame('user:*', (string) $object);
        self::assertTrue($object->isWildcard());
    }

    public function testItParsesAnObjectReference(): void
    {
        $object = ObjectRef::parse('document:123');

        self::assertSame('document', $object->type);
        self::assertSame('123', $object->id);
    }

    public function testItParsesAUsersetReference(): void
    {
        $object = ObjectRef::parse('team:eng#member');

        self::assertSame('team', $object->type);
        self::assertSame('eng#member', $object->id);
        self::assertSame('member', $object->usersetRelation());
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

        ObjectRef::parse($reference);
    }

    public function testItRejectsAnEmptyId(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ObjectRef::of('document', '');
    }

    public function testItRejectsAnInvalidType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ObjectRef::of('document:bad', '123');
    }

    public function testItRejectsAnInvalidUsersetRelation(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ObjectRef::userset('team', 'eng', 'not a relation');
    }
}

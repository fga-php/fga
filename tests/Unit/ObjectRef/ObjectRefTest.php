<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\ObjectRef;

use Fga;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psl\Comparison;

final class ObjectRefTest extends TestCase
{
    public function testItCreatesAnObject(): void
    {
        $object = Fga\ObjectRef\of('document', '123');

        self::assertSame('document', $object->type);
        self::assertSame('123', $object->id);
        self::assertSame('document:123', (string) $object);
        self::assertFalse(Fga\ObjectRef\is_wildcard($object));
        self::assertFalse(Fga\ObjectRef\is_userset($object));
        self::assertNull(Fga\ObjectRef\userset_relation($object));
    }

    public function testItCreatesAUserset(): void
    {
        $object = Fga\ObjectRef\userset('team', 'eng', 'member');

        self::assertSame('team:eng#member', (string) $object);
        self::assertTrue(Fga\ObjectRef\is_userset($object));
        self::assertSame('member', Fga\ObjectRef\userset_relation($object));
    }

    public function testItCreatesAWildcard(): void
    {
        $object = Fga\ObjectRef\wildcard('user');

        self::assertSame('user:*', (string) $object);
        self::assertTrue(Fga\ObjectRef\is_wildcard($object));
    }

    public function testItParsesAnObjectReference(): void
    {
        $object = Fga\ObjectRef\parse('document:123');

        self::assertSame('document', $object->type);
        self::assertSame('123', $object->id);
    }

    public function testItParsesAUsersetReference(): void
    {
        $object = Fga\ObjectRef\parse('team:eng#member');

        self::assertSame('team', $object->type);
        self::assertSame('eng#member', $object->id);
        self::assertSame('member', Fga\ObjectRef\userset_relation($object));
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

        Fga\ObjectRef\parse($reference);
    }

    public function testItComparesObjects(): void
    {
        $one = Fga\ObjectRef\of('document', '1');
        $two = Fga\ObjectRef\of('document', '2');

        self::assertSame(Comparison\Order::Less, $one->compare($two));
        self::assertSame(Comparison\Order::Greater, $two->compare($one));
        self::assertSame(Comparison\Order::Equal, $one->compare(Fga\ObjectRef\of('document', '1')));
        self::assertTrue($one->equals(Fga\ObjectRef\of('document', '1')));
        self::assertFalse($one->equals($two));
        self::assertTrue(Comparison\equal($one, Fga\ObjectRef\of('document', '1')));
    }

    public function testItRejectsComparingAnotherType(): void
    {
        $this->expectException(Comparison\Exception\IncomparableException::class);

        Fga\ObjectRef\of('document', '1')->compare('document:1');
    }

    public function testItRejectsAnEmptyId(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\ObjectRef\of('document', '');
    }

    public function testItRejectsAnInvalidType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\ObjectRef\of('document:bad', '123');
    }

    public function testItRejectsAnInvalidUsersetRelation(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\ObjectRef\userset('team', 'eng', 'not a relation');
    }
}

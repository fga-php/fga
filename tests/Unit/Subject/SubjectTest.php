<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\Subject;

use Fga;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SubjectTest extends TestCase
{
    public function testItCreatesASubject(): void
    {
        $subject = Fga\Subject\of('user', 'alice', ['department' => 'Sales']);

        self::assertSame('user', $subject->type);
        self::assertSame('alice', $subject->id);
        self::assertSame(['department' => 'Sales'], $subject->properties);
        self::assertSame('user:alice', (string) $subject);
        self::assertFalse(Fga\Subject\is_wildcard($subject));
        self::assertFalse(Fga\Subject\is_userset($subject));
        self::assertNull(Fga\Subject\userset_relation($subject));
    }

    public function testItCreatesAType(): void
    {
        $type = Fga\Subject\type('user', ['kind' => 'principal']);

        self::assertSame('user', $type->type);
        self::assertSame(['kind' => 'principal'], $type->properties);
        self::assertSame('user', (string) $type);
    }

    public function testItCreatesAUserset(): void
    {
        $subject = Fga\Subject\userset('team', 'eng', 'member');

        self::assertSame('team:eng#member', (string) $subject);
        self::assertTrue(Fga\Subject\is_userset($subject));
        self::assertSame('member', Fga\Subject\userset_relation($subject));
    }

    public function testItCreatesAWildcard(): void
    {
        $subject = Fga\Subject\wildcard('user');

        self::assertSame('user:*', (string) $subject);
        self::assertTrue(Fga\Subject\is_wildcard($subject));
    }

    public function testItParsesASubjectReference(): void
    {
        $subject = Fga\Subject\parse('user:alice');

        self::assertSame('user', $subject->type);
        self::assertSame('alice', $subject->id);
    }

    public function testItParsesAUsersetReference(): void
    {
        $subject = Fga\Subject\parse('team:eng#member');

        self::assertSame('team', $subject->type);
        self::assertSame('eng#member', $subject->id);
        self::assertSame('member', Fga\Subject\userset_relation($subject));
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

        Fga\Subject\parse($reference);
    }

    public function testItRejectsAnEmptyId(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Subject\of('document', '');
    }

    public function testItRejectsAnInvalidType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Subject\of('document:bad', '123');
    }

    public function testItRejectsAnInvalidRelation(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Fga\Subject\userset('team', 'eng', 'not a relation');
    }
}

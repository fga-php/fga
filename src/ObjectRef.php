<?php

declare(strict_types=1);

namespace Fga;

use InvalidArgumentException;
use Override;
use Psl\Comparison;
use Stringable;

use function preg_match;
use function sprintf;
use function strlen;
use function strpos;
use function strrpos;
use function substr;

/**
 * A typed FGA object, used for both subjects and objects.
 *
 * Userset subjects are encoded as `type:id#relation`, and wildcards as
 * `type:*`.
 *
 * @implements Comparison\Comparable<mixed>
 * @implements Comparison\Equable<mixed>
 */
final readonly class ObjectRef implements Stringable, Comparison\Comparable, Comparison\Equable
{
    private const string TYPE_PATTERN = '/\A[A-Za-z0-9_.-]+\z/';
    private const string RELATION_PATTERN = '/\A[A-Za-z0-9_.-]+\z/';

    public function __construct(
        public string $type,
        public string $id,
    ) {
        if (preg_match(self::TYPE_PATTERN, $type) !== 1) {
            throw new InvalidArgumentException(sprintf('Invalid FGA object type "%s".', $type));
        }

        if ($id === '') {
            throw new InvalidArgumentException('The FGA object ID cannot be empty.');
        }
    }

    public static function of(string $type, string|int $id): self
    {
        return new self($type, (string) $id);
    }

    public static function parse(string $value): self
    {
        $separator = strpos($value, ':');

        if ($separator === false || $separator === 0 || $separator === (strlen($value) - 1)) {
            throw new InvalidArgumentException(sprintf(
                'Invalid FGA object reference "%s"; expected "type:id".',
                $value,
            ));
        }

        return new self(substr($value, 0, $separator), substr($value, $separator + 1));
    }

    public static function userset(string $type, string|int $id, string $relation): self
    {
        if (preg_match(self::RELATION_PATTERN, $relation) !== 1) {
            throw new InvalidArgumentException(sprintf('Invalid FGA relation "%s".', $relation));
        }

        return new self($type, $id . '#' . $relation);
    }

    public static function wildcard(string $type): self
    {
        return new self($type, '*');
    }

    #[Override]
    public function compare(mixed $other): Comparison\Order
    {
        if (!$other instanceof self) {
            throw Comparison\Exception\IncomparableException::fromValues($this, $other);
        }

        $type = Comparison\compare($this->type, $other->type);

        if ($type !== Comparison\Order::Equal) {
            return $type;
        }

        return Comparison\compare($this->id, $other->id);
    }

    #[Override]
    public function equals(mixed $other): bool
    {
        return $other instanceof self && $this->type === $other->type && $this->id === $other->id;
    }

    public function isWildcard(): bool
    {
        return $this->id === '*';
    }

    public function isUserset(): bool
    {
        return $this->usersetRelation() !== null;
    }

    public function usersetRelation(): ?string
    {
        $separator = strrpos($this->id, '#');

        if ($separator === false) {
            return null;
        }

        return substr($this->id, $separator + 1);
    }

    #[Override]
    public function __toString(): string
    {
        return $this->type . ':' . $this->id;
    }
}

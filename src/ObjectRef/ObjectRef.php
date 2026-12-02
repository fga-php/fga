<?php

declare(strict_types=1);

namespace Fga\ObjectRef;

use InvalidArgumentException;
use Override;
use Psl\Comparison;
use Stringable;

use function preg_match;
use function sprintf;

/**
 * A typed FGA object, used for both subjects and objects.
 *
 * Userset subjects are encoded as `type:id#relation`, and wildcards as
 * `type:*`.
 *
 * @implements Comparison\Comparable<mixed>
 * @implements Comparison\Equable<mixed>
 *
 * @api
 */
final readonly class ObjectRef implements Stringable, Comparison\Comparable, Comparison\Equable
{
    private const string TYPE_PATTERN = '/\A[A-Za-z0-9_.-]+\z/';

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

    #[Override]
    public function __toString(): string
    {
        return $this->type . ':' . $this->id;
    }
}

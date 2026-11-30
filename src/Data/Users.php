<?php

declare(strict_types=1);

namespace Fga\Data;

use Fga\Support\Hydrator;

/**
 * Resolved direct grants for an expand leaf.
 */
final readonly class Users
{
    /**
     * @param list<string> $users
     */
    public function __construct(
        public array $users,
        public bool $usersTruncated = false,
    ) {}

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(Hydrator::strings($data, 'users'), Hydrator::bool($data, 'users_truncated'));
    }
}

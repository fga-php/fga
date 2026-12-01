<?php

declare(strict_types=1);

namespace Fga;

use Fga;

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
        $data = Fga\users_type()->assert($data);

        return new self($data['users'], $data['users_truncated'] ?? false);
    }
}

<?php

declare(strict_types=1);

namespace Fga\UsersetTree;

/**
 * Resolved direct grants for an expand leaf.
 *
 * @api
 */
final readonly class Users
{
    /**
     * @param list<non-empty-string> $users
     */
    public function __construct(
        public array $users,
        public bool $usersTruncated = false,
    ) {}
}

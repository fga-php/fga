<?php

declare(strict_types=1);

namespace Fga;

use Fga;

use function array_keys;
use function array_map;
use function is_array;
use function sort;

/**
 * The root of an OpenFGA-compatible expand response.
 */
final readonly class UsersetTree
{
    public function __construct(
        public ?UsersetTreeNode $root = null,
    ) {}

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $data = Fga\userset_tree_type()->assert($data);
        $root = $data['root'] ?? null;

        return new self(is_array($root) ? UsersetTreeNode::fromArray($root) : null);
    }

    /**
     * Collect every direct user entry without chasing computed or TTU pointers.
     *
     * @return list<string>
     */
    public function flattenUsers(): array
    {
        $users = [];

        if ($this->root instanceof UsersetTreeNode) {
            $this->collect($this->root, $users);
        }

        $sorted = array_map(static fn(int|string $key): string => (string) $key, array_keys($users));
        sort($sorted);

        return $sorted;
    }

    /**
     * @param array<string, string> $users
     */
    private function collect(UsersetTreeNode $node, array &$users): void
    {
        if ($node->leaf?->users instanceof Users) {
            foreach ($node->leaf->users->users as $user) {
                $users[$user] = $user;
            }
        }

        if ($node->union instanceof Nodes) {
            foreach ($node->union->nodes as $child) {
                $this->collect($child, $users);
            }
        }

        if ($node->intersection instanceof Nodes) {
            foreach ($node->intersection->nodes as $child) {
                $this->collect($child, $users);
            }
        }

        if ($node->difference?->base instanceof UsersetTreeNode) {
            $this->collect($node->difference->base, $users);
        }
    }
}

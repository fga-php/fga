<?php

declare(strict_types=1);

namespace Fga\Tests\Unit\UsersetTree;

use Fga;
use Fga\UsersetTree\UsersetTree;
use PHPUnit\Framework\TestCase;

final class UsersetTreeTest extends TestCase
{
    public function testItHydratesAndFlattensAUsersetTree(): void
    {
        $tree = Fga\UsersetTree\from_array([
            'root' => [
                'name' => 'document:1#viewer',
                'union' => [
                    'nodes' => [
                        [
                            'name' => 'document:1#viewer',
                            'leaf' => [
                                'users' => [
                                    'users' => ['user:bob', 'user:alice', 'user:alice'],
                                    'users_truncated' => true,
                                ],
                            ],
                        ],
                        [
                            'name' => 'document:1#viewer',
                            'intersection' => [
                                'nodes' => [
                                    [
                                        'name' => 'document:1#viewer',
                                        'leaf' => ['users' => ['users' => ['user:carol']]],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'name' => 'document:1#viewer',
                            'difference' => [
                                'base' => [
                                    'name' => 'document:1#viewer',
                                    'leaf' => ['users' => ['users' => ['user:dave']]],
                                ],
                                'subtract' => [
                                    'name' => 'document:1#viewer',
                                    'leaf' => ['users' => ['users' => ['user:erin']]],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        self::assertSame(['user:alice', 'user:bob', 'user:carol', 'user:dave'], Fga\UsersetTree\flatten_users($tree));
        self::assertNotNull($tree->root);
        self::assertNotNull($tree->root->union);
        self::assertCount(3, $tree->root->union->nodes);
        self::assertTrue($tree->root->union->nodes[0]->leaf?->users?->usersTruncated);
    }

    public function testItIntersectsUsersAcrossBranches(): void
    {
        $tree = Fga\UsersetTree\from_array([
            'root' => [
                'name' => 'document:1#viewer',
                'intersection' => [
                    'nodes' => [
                        [
                            'name' => 'document:1#editor',
                            'leaf' => ['users' => ['users' => ['user:alice', 'user:bob']]],
                        ],
                        [
                            'name' => 'document:1#auditor',
                            'leaf' => ['users' => ['users' => ['user:alice']]],
                        ],
                    ],
                ],
            ],
        ]);

        self::assertSame(['user:alice'], Fga\UsersetTree\flatten_users($tree));
    }

    public function testItSubtractsUsersFromTheBase(): void
    {
        $tree = Fga\UsersetTree\from_array([
            'root' => [
                'name' => 'document:1#viewer',
                'difference' => [
                    'base' => [
                        'name' => 'document:1#member',
                        'leaf' => ['users' => ['users' => ['user:alice', 'user:bob']]],
                    ],
                    'subtract' => [
                        'name' => 'document:1#blocked',
                        'leaf' => ['users' => ['users' => ['user:alice']]],
                    ],
                ],
            ],
        ]);

        self::assertSame(['user:bob'], Fga\UsersetTree\flatten_users($tree));
    }

    public function testItEvaluatesNestedSetOperations(): void
    {
        $tree = Fga\UsersetTree\from_array([
            'root' => [
                'name' => 'document:1#viewer',
                'union' => [
                    'nodes' => [
                        [
                            'name' => 'document:1#editor',
                            'intersection' => [
                                'nodes' => [
                                    [
                                        'name' => 'document:1#editor',
                                        'leaf' => ['users' => ['users' => ['user:alice', 'user:bob']]],
                                    ],
                                    [
                                        'name' => 'document:1#auditor',
                                        'leaf' => ['users' => ['users' => ['user:alice']]],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'name' => 'document:1#member',
                            'difference' => [
                                'base' => [
                                    'name' => 'document:1#member',
                                    'leaf' => ['users' => ['users' => ['user:carol', 'user:dave']]],
                                ],
                                'subtract' => [
                                    'name' => 'document:1#blocked',
                                    'leaf' => ['users' => ['users' => ['user:carol']]],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        self::assertSame(['user:alice', 'user:dave'], Fga\UsersetTree\flatten_users($tree));
    }

    public function testItTreatsWildcardAndUsersetSubjectsLiterally(): void
    {
        $tree = Fga\UsersetTree\from_array([
            'root' => [
                'name' => 'document:1#viewer',
                'intersection' => [
                    'nodes' => [
                        [
                            'name' => 'document:1#editor',
                            'leaf' => ['users' => ['users' => ['user:*', 'user:alice', 'team:eng#member']]],
                        ],
                        [
                            'name' => 'document:1#auditor',
                            'leaf' => ['users' => ['users' => ['user:alice', 'team:eng#member']]],
                        ],
                    ],
                ],
            ],
        ]);

        // `user:*` is an opaque subject string, not a set of every user.
        self::assertSame(['team:eng#member', 'user:alice'], Fga\UsersetTree\flatten_users($tree));
    }

    public function testAnEmptyTreeFlattensToAnEmptyList(): void
    {
        self::assertSame([], Fga\UsersetTree\flatten_users(new UsersetTree()));
    }

    public function testItHydratesComputedAndTupleToUsersetLeaves(): void
    {
        $tree = Fga\UsersetTree\from_array([
            'root' => [
                'name' => 'document:1#viewer',
                'leaf' => [
                    'tuple_to_userset' => [
                        'tupleset' => 'parent',
                        'computed' => [
                            ['userset' => 'folder:1#viewer'],
                        ],
                    ],
                ],
            ],
        ]);

        self::assertNotNull($tree->root?->leaf?->tupleToUserset);
        self::assertSame('parent', $tree->root->leaf->tupleToUserset->tupleset);
        self::assertSame('folder:1#viewer', $tree->root->leaf->tupleToUserset->computed[0]->userset);
        self::assertSame([], Fga\UsersetTree\flatten_users($tree));
    }

    public function testItHydratesAComputedLeaf(): void
    {
        $tree = Fga\UsersetTree\from_array([
            'root' => [
                'name' => 'document:1#viewer',
                'leaf' => ['computed' => ['userset' => 'document:1#editor']],
            ],
        ]);

        self::assertSame('document:1#editor', $tree->root?->leaf?->computed?->userset);
    }
}

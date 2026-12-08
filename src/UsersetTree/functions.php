<?php

declare(strict_types=1);

namespace Fga\UsersetTree;

use Fga;
use Psl\Type;

use function array_keys;
use function array_map;
use function is_array;
use function sort;
use function strval;

/**
 * Hydrate a userset tree from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function from_array(array $data): UsersetTree
{
    $data = Fga\Internal\Type\userset_tree()->assert($data);
    $root = $data['root'] ?? null;

    return new UsersetTree(is_array($root) ? namespace\node_from_array($root) : null);
}

/**
 * Collect every direct user entry without chasing computed or TTU pointers.
 *
 * @return list<non-empty-string>
 *
 * @api
 */
function flatten_users(UsersetTree $tree): array
{
    $users = [];

    $collect = static function (UsersetTreeNode $node) use (&$collect, &$users): void {
        if ($node->leaf?->users instanceof Users) {
            foreach ($node->leaf->users->users as $user) {
                $users[$user] = $user;
            }
        }

        if ($node->union instanceof Nodes) {
            foreach ($node->union->nodes as $child) {
                $collect($child);
            }
        }

        if ($node->intersection instanceof Nodes) {
            foreach ($node->intersection->nodes as $child) {
                $collect($child);
            }
        }

        if ($node->difference?->base instanceof UsersetTreeNode) {
            $collect($node->difference->base);
        }
    };

    if ($tree->root instanceof UsersetTreeNode) {
        $collect($tree->root);
    }

    $sorted = array_map(strval(...), array_keys($users));
    sort($sorted);

    return Type\vec(Type\non_empty_string())->assert($sorted);
}

/**
 * Hydrate a userset tree node from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function node_from_array(array $data): UsersetTreeNode
{
    $data = Fga\Internal\Type\userset_tree_node()->assert($data);
    $leaf = $data['leaf'] ?? null;
    $difference = $data['difference'] ?? null;
    $union = $data['union'] ?? null;
    $intersection = $data['intersection'] ?? null;

    return new UsersetTreeNode(
        $data['name'],
        is_array($leaf) ? namespace\leaf_from_array($leaf) : null,
        is_array($difference) ? namespace\difference_from_array($difference) : null,
        is_array($union) ? namespace\nodes_from_array($union) : null,
        is_array($intersection) ? namespace\nodes_from_array($intersection) : null,
    );
}

/**
 * Hydrate a userset tree leaf from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function leaf_from_array(array $data): Leaf
{
    $data = Fga\Internal\Type\leaf()->assert($data);
    $users = $data['users'] ?? null;
    $computed = $data['computed'] ?? null;
    $tupleToUserset = $data['tuple_to_userset'] ?? null;

    return new Leaf(
        is_array($users) ? namespace\users_from_array($users) : null,
        is_array($computed) ? namespace\computed_from_array($computed) : null,
        is_array($tupleToUserset) ? namespace\tuple_to_userset_from_array($tupleToUserset) : null,
    );
}

/**
 * Hydrate a union/intersection envelope from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function nodes_from_array(array $data): Nodes
{
    $data = Fga\Internal\Type\nodes()->assert($data);

    return new Nodes(array_map(namespace\node_from_array(...), $data['nodes'] ?? []));
}

/**
 * Hydrate a difference from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function difference_from_array(array $data): Difference
{
    $data = Fga\Internal\Type\difference()->assert($data);
    $base = $data['base'] ?? null;
    $subtract = $data['subtract'] ?? null;

    return new Difference(
        is_array($base) ? namespace\node_from_array($base) : null,
        is_array($subtract) ? namespace\node_from_array($subtract) : null,
    );
}

/**
 * Hydrate a computed pointer from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function computed_from_array(array $data): Computed
{
    $data = Fga\Internal\Type\computed()->assert($data);

    return new Computed($data['userset']);
}

/**
 * Hydrate a tuple-to-userset pointer from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function tuple_to_userset_from_array(array $data): TupleToUserset
{
    $data = Fga\Internal\Type\tuple_to_userset()->assert($data);

    return new TupleToUserset($data['tupleset'], array_map(
        namespace\computed_from_array(...),
        $data['computed'] ?? [],
    ));
}

/**
 * Hydrate direct users from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function users_from_array(array $data): Users
{
    $data = Fga\Internal\Type\users()->assert($data);

    return new Users($data['users'], $data['users_truncated'] ?? false);
}

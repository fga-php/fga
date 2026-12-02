<?php

declare(strict_types=1);

namespace Fga\Internal\Type;

use Psl\Type;

/**
 * @internal
 *
 * The shape of an explain trace.
 *
 * @return Type\TypeInterface<array{
 *     object: string,
 *     relation: string,
 *     subject?: string,
 *     result?: bool,
 *     root?: null|array<array-key, mixed>,
 *     truncated?: bool,
 *     node_count?: int,
 * }>
 */
function trace(): Type\TypeInterface
{
    return Type\shape([
        'object' => Type\string(),
        'relation' => Type\string(),
        'subject' => Type\optional(Type\string()),
        'result' => Type\optional(Type\bool()),
        'root' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
        'truncated' => Type\optional(Type\bool()),
        'node_count' => Type\optional(Type\int()),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * The shape of one explain tree node.
 *
 * @return Type\TypeInterface<array{
 *     type: string,
 *     label?: string,
 *     evidence?: list<array<array-key, mixed>>,
 *     children?: list<array<array-key, mixed>>,
 *     users?: list<array<array-key, mixed>>,
 *     result?: bool,
 * }>
 */
function trace_node(): Type\TypeInterface
{
    return Type\shape([
        'type' => Type\string(),
        'label' => Type\optional(Type\string()),
        'evidence' => Type\optional(Type\vec(Type\dict(Type\string(), Type\mixed()))),
        'children' => Type\optional(Type\vec(Type\dict(Type\string(), Type\mixed()))),
        'users' => Type\optional(Type\vec(Type\dict(Type\string(), Type\mixed()))),
        'result' => Type\optional(Type\bool()),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{
 *     subject_type: string,
 *     subject_id: string,
 *     relation: string,
 *     object_type: string,
 *     object_id: string,
 * }>
 */
function tuple_ref(): Type\TypeInterface
{
    return Type\shape([
        'subject_type' => Type\string(),
        'subject_id' => Type\string(),
        'relation' => Type\string(),
        'object_type' => Type\string(),
        'object_id' => Type\string(),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{type: string, id: string}>
 */
function subject_ref(): Type\TypeInterface
{
    return Type\shape([
        'type' => Type\string(),
        'id' => Type\string(),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{users: list<string>, users_truncated?: bool}>
 */
function users(): Type\TypeInterface
{
    return Type\shape([
        'users' => Type\vec(Type\string()),
        'users_truncated' => Type\optional(Type\bool()),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{userset: string}>
 */
function computed(): Type\TypeInterface
{
    return Type\shape([
        'userset' => Type\string(),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{
 *     tupleset: string,
 *     computed?: list<array<array-key, mixed>>,
 * }>
 */
function tuple_to_userset(): Type\TypeInterface
{
    return Type\shape([
        'tupleset' => Type\string(),
        'computed' => Type\optional(Type\vec(Type\dict(Type\string(), Type\mixed()))),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{
 *     base?: null|array<array-key, mixed>,
 *     subtract?: null|array<array-key, mixed>,
 * }>
 */
function difference(): Type\TypeInterface
{
    return Type\shape([
        'base' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
        'subtract' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{nodes?: list<array<array-key, mixed>>}>
 */
function nodes(): Type\TypeInterface
{
    return Type\shape([
        'nodes' => Type\optional(Type\vec(Type\dict(Type\string(), Type\mixed()))),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{
 *     users?: null|array<array-key, mixed>,
 *     computed?: null|array<array-key, mixed>,
 *     tuple_to_userset?: null|array<array-key, mixed>,
 * }>
 */
function leaf(): Type\TypeInterface
{
    return Type\shape([
        'users' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
        'computed' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
        'tuple_to_userset' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{
 *     name: string,
 *     leaf?: null|array<array-key, mixed>,
 *     difference?: null|array<array-key, mixed>,
 *     union?: null|array<array-key, mixed>,
 *     intersection?: null|array<array-key, mixed>,
 * }>
 */
function userset_tree_node(): Type\TypeInterface
{
    return Type\shape([
        'name' => Type\string(),
        'leaf' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
        'difference' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
        'union' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
        'intersection' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{root?: null|array<array-key, mixed>}>
 */
function userset_tree(): Type\TypeInterface
{
    return Type\shape([
        'root' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
    ], allowUnknownFields: true);
}

<?php

declare(strict_types=1);

namespace Fga\Internal\Type;

use Psl\Type;

use const PHP_INT_MAX;

/**
 * @internal
 *
 * The shape of an explain trace.
 *
 * @return Type\TypeInterface<array{
 *     object: non-empty-string,
 *     relation: non-empty-string,
 *     subject?: non-empty-string,
 *     result?: bool,
 *     root?: null|array<string, mixed>,
 *     truncated?: bool,
 *     node_count?: int<0, max>,
 * }>
 */
function trace(): Type\TypeInterface
{
    return Type\shape([
        'object' => Type\non_empty_string(),
        'relation' => Type\non_empty_string(),
        'subject' => Type\optional(Type\non_empty_string()),
        'result' => Type\optional(Type\bool()),
        'root' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
        'truncated' => Type\optional(Type\bool()),
        'node_count' => Type\optional(Type\int_range(0, PHP_INT_MAX)),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * The shape of one explain tree node.
 *
 * @return Type\TypeInterface<array{
 *     type: non-empty-string,
 *     label?: string,
 *     evidence?: list<array<string, mixed>>,
 *     children?: list<array<string, mixed>>,
 *     users?: list<array<string, mixed>>,
 *     result?: bool,
 * }>
 */
function trace_node(): Type\TypeInterface
{
    return Type\shape([
        'type' => Type\non_empty_string(),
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
 *     subject_type: non-empty-string,
 *     subject_id: non-empty-string,
 *     relation: non-empty-string,
 *     object_type: non-empty-string,
 *     object_id: non-empty-string,
 * }>
 */
function tuple_ref(): Type\TypeInterface
{
    return Type\shape([
        'subject_type' => Type\non_empty_string(),
        'subject_id' => Type\non_empty_string(),
        'relation' => Type\non_empty_string(),
        'object_type' => Type\non_empty_string(),
        'object_id' => Type\non_empty_string(),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{type: non-empty-string, id: non-empty-string}>
 */
function subject_ref(): Type\TypeInterface
{
    return Type\shape([
        'type' => Type\non_empty_string(),
        'id' => Type\non_empty_string(),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{users: list<non-empty-string>, users_truncated?: bool}>
 */
function users(): Type\TypeInterface
{
    return Type\shape([
        'users' => Type\vec(Type\non_empty_string()),
        'users_truncated' => Type\optional(Type\bool()),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{userset: non-empty-string}>
 */
function computed(): Type\TypeInterface
{
    return Type\shape([
        'userset' => Type\non_empty_string(),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{
 *     tupleset: non-empty-string,
 *     computed?: list<array<string, mixed>>,
 * }>
 */
function tuple_to_userset(): Type\TypeInterface
{
    return Type\shape([
        'tupleset' => Type\non_empty_string(),
        'computed' => Type\optional(Type\vec(Type\dict(Type\string(), Type\mixed()))),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{
 *     base?: null|array<string, mixed>,
 *     subtract?: null|array<string, mixed>,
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
 * @return Type\TypeInterface<array{nodes?: list<array<string, mixed>>}>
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
 *     users?: null|array<string, mixed>,
 *     computed?: null|array<string, mixed>,
 *     tuple_to_userset?: null|array<string, mixed>,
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
 *     name: non-empty-string,
 *     leaf?: null|array<string, mixed>,
 *     difference?: null|array<string, mixed>,
 *     union?: null|array<string, mixed>,
 *     intersection?: null|array<string, mixed>,
 * }>
 */
function userset_tree_node(): Type\TypeInterface
{
    return Type\shape([
        'name' => Type\non_empty_string(),
        'leaf' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
        'difference' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
        'union' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
        'intersection' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
    ], allowUnknownFields: true);
}

/**
 * @internal
 *
 * @return Type\TypeInterface<array{root?: null|array<string, mixed>}>
 */
function userset_tree(): Type\TypeInterface
{
    return Type\shape([
        'root' => Type\optional(Type\nullable(Type\dict(Type\string(), Type\mixed()))),
    ], allowUnknownFields: true);
}

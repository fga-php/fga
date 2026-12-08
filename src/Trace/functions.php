<?php

declare(strict_types=1);

namespace Fga\Trace;

use Fga;

use function array_map;
use function is_array;

/**
 * Hydrate a trace from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function from_array(array $data): Trace
{
    $data = Fga\Internal\Type\trace()->assert($data);
    $root = $data['root'] ?? null;

    return new Trace(
        $data['object'],
        $data['relation'],
        $data['subject'] ?? null,
        $data['result'] ?? null,
        is_array($root) ? namespace\node_from_array($root) : null,
        $data['truncated'] ?? false,
        $data['node_count'] ?? 0,
    );
}

/**
 * Serialize a trace to the wire format.
 *
 * @return array{
 *     object: non-empty-string,
 *     relation: non-empty-string,
 *     truncated: bool,
 *     node_count: int<0, max>,
 *     subject?: non-empty-string,
 *     result?: bool,
 *     root?: array{
 *         type: non-empty-string,
 *         label?: string,
 *         evidence?: list<array{
 *             subject_type: non-empty-string,
 *             subject_id: non-empty-string,
 *             relation: non-empty-string,
 *             object_type: non-empty-string,
 *             object_id: non-empty-string,
 *         }>,
 *         children?: list<array<string, mixed>>,
 *         users?: list<array{type: non-empty-string, id: non-empty-string}>,
 *         result?: bool,
 *     },
 * }
 *
 * @api
 */
function to_array(Trace $trace): array
{
    $data = [
        'object' => $trace->object,
        'relation' => $trace->relation,
        'truncated' => $trace->truncated,
        'node_count' => $trace->nodeCount,
    ];

    if ($trace->subject !== null) {
        $data['subject'] = $trace->subject;
    }

    if ($trace->result !== null) {
        $data['result'] = $trace->result;
    }

    if ($trace->root instanceof TraceNode) {
        $data['root'] = namespace\node_to_array($trace->root);
    }

    return $data;
}

/**
 * Hydrate a trace node from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function node_from_array(array $data): TraceNode
{
    $data = Fga\Internal\Type\trace_node()->assert($data);

    return new TraceNode(
        $data['type'],
        $data['label'] ?? null,
        array_map(namespace\tuple_from_array(...), $data['evidence'] ?? []),
        array_map(namespace\node_from_array(...), $data['children'] ?? []),
        array_map(namespace\subject_from_array(...), $data['users'] ?? []),
        $data['result'] ?? null,
    );
}

/**
 * Serialize a trace node to the wire format.
 *
 * @return array{
 *     type: non-empty-string,
 *     label?: string,
 *     evidence?: list<array{
 *         subject_type: non-empty-string,
 *         subject_id: non-empty-string,
 *         relation: non-empty-string,
 *         object_type: non-empty-string,
 *         object_id: non-empty-string,
 *     }>,
 *     children?: list<array<string, mixed>>,
 *     users?: list<array{type: non-empty-string, id: non-empty-string}>,
 *     result?: bool,
 * }
 *
 * @api
 */
function node_to_array(TraceNode $node): array
{
    $data = ['type' => $node->type];

    if ($node->label !== null) {
        $data['label'] = $node->label;
    }

    if ($node->evidence !== []) {
        $data['evidence'] = array_map(namespace\tuple_to_array(...), $node->evidence);
    }

    if ($node->children !== []) {
        $data['children'] = array_map(namespace\node_to_array(...), $node->children);
    }

    if ($node->users !== []) {
        $data['users'] = array_map(namespace\subject_to_array(...), $node->users);
    }

    if ($node->result !== null) {
        $data['result'] = $node->result;
    }

    return $data;
}

/**
 * Hydrate a tuple reference from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function tuple_from_array(array $data): TupleRef
{
    $data = Fga\Internal\Type\tuple_ref()->assert($data);

    return new TupleRef(
        $data['subject_type'],
        $data['subject_id'],
        $data['relation'],
        $data['object_type'],
        $data['object_id'],
    );
}

/**
 * Serialize a tuple reference to the wire format.
 *
 * @return array{
 *     subject_type: non-empty-string,
 *     subject_id: non-empty-string,
 *     relation: non-empty-string,
 *     object_type: non-empty-string,
 *     object_id: non-empty-string,
 * }
 *
 * @api
 */
function tuple_to_array(TupleRef $tuple): array
{
    return [
        'subject_type' => $tuple->subjectType,
        'subject_id' => $tuple->subjectId,
        'relation' => $tuple->relation,
        'object_type' => $tuple->objectType,
        'object_id' => $tuple->objectId,
    ];
}

/**
 * Hydrate a subject reference from the wire format.
 *
 * @param array<string, mixed> $data
 *
 * @api
 */
function subject_from_array(array $data): SubjectRef
{
    $data = Fga\Internal\Type\subject_ref()->assert($data);

    return new SubjectRef($data['type'], $data['id']);
}

/**
 * Serialize a subject reference to the wire format.
 *
 * @return array{type: non-empty-string, id: non-empty-string}
 *
 * @api
 */
function subject_to_array(SubjectRef $subject): array
{
    return ['type' => $subject->type, 'id' => $subject->id];
}

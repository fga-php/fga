<?php

declare(strict_types=1);

namespace Fga;

use Fga;

use function array_map;

/**
 * One step in an explain resolution tree.
 *
 * `type` is one of direct, implied, userset, ttu, union, intersection,
 * exclusion, wildcard, cycle, or truncated.
 */
final readonly class TraceNode
{
    /**
     * @param list<TupleRef> $evidence
     * @param list<TraceNode> $children
     * @param list<SubjectRef> $users
     */
    public function __construct(
        public string $type,
        public ?string $label = null,
        public array $evidence = [],
        public array $children = [],
        public array $users = [],
        public ?bool $result = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = ['type' => $this->type];

        if ($this->label !== null) {
            $data['label'] = $this->label;
        }

        if ($this->evidence !== []) {
            $data['evidence'] = array_map(static fn(TupleRef $tuple): array => $tuple->toArray(), $this->evidence);
        }

        if ($this->children !== []) {
            $data['children'] = array_map(static fn(self $child): array => $child->toArray(), $this->children);
        }

        if ($this->users !== []) {
            $data['users'] = array_map(static fn(SubjectRef $user): array => $user->toArray(), $this->users);
        }

        if ($this->result !== null) {
            $data['result'] = $this->result;
        }

        return $data;
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $data = Fga\trace_node_type()->assert($data);

        $evidence = [];
        foreach ($data['evidence'] ?? [] as $item) {
            $evidence[] = TupleRef::fromArray($item);
        }

        $children = [];
        foreach ($data['children'] ?? [] as $item) {
            $children[] = self::fromArray($item);
        }

        $users = [];
        foreach ($data['users'] ?? [] as $item) {
            $users[] = SubjectRef::fromArray($item);
        }

        return new self($data['type'], $data['label'] ?? null, $evidence, $children, $users, $data['result'] ?? null);
    }
}

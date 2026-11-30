<?php

declare(strict_types=1);

namespace Fga\Data;

use Fga\Support\Hydrator;

use function array_map;
use function is_array;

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
        $evidence = [];
        foreach (Hydrator::array($data, 'evidence') as $item) {
            if (!is_array($item)) {
                continue;
            }

            $evidence[] = TupleRef::fromArray($item);
        }

        $children = [];
        foreach (Hydrator::array($data, 'children') as $item) {
            if (!is_array($item)) {
                continue;
            }

            $children[] = self::fromArray($item);
        }

        $users = [];
        foreach (Hydrator::array($data, 'users') as $item) {
            if (!is_array($item)) {
                continue;
            }

            $users[] = SubjectRef::fromArray($item);
        }

        return new self(
            Hydrator::string($data, 'type', 'direct'),
            Hydrator::nullableString($data, 'label'),
            $evidence,
            $children,
            $users,
            Hydrator::nullableBool($data, 'result'),
        );
    }
}

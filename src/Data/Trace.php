<?php

declare(strict_types=1);

namespace Fga\Data;

use Fga\Support\Hydrator;

/**
 * The root of an explain response.
 */
final readonly class Trace
{
    public function __construct(
        public string $object,
        public string $relation,
        public ?string $subject = null,
        public ?bool $result = null,
        public ?TraceNode $root = null,
        public bool $truncated = false,
        public int $nodeCount = 0,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'object' => $this->object,
            'relation' => $this->relation,
            'truncated' => $this->truncated,
            'node_count' => $this->nodeCount,
        ];

        if ($this->subject !== null) {
            $data['subject'] = $this->subject;
        }

        if ($this->result !== null) {
            $data['result'] = $this->result;
        }

        if ($this->root instanceof TraceNode) {
            $data['root'] = $this->root->toArray();
        }

        return $data;
    }

    /**
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $root = Hydrator::array($data, 'root');

        return new self(
            Hydrator::string($data, 'object'),
            Hydrator::string($data, 'relation'),
            Hydrator::nullableString($data, 'subject'),
            Hydrator::nullableBool($data, 'result'),
            $root === [] ? null : TraceNode::fromArray($root),
            Hydrator::bool($data, 'truncated'),
            Hydrator::int($data, 'node_count'),
        );
    }
}

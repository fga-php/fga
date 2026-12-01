<?php

declare(strict_types=1);

namespace Fga;

use Fga;

use function is_array;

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
        $data = Fga\trace_type()->assert($data);
        $root = $data['root'] ?? null;

        return new self(
            $data['object'],
            $data['relation'],
            $data['subject'] ?? null,
            $data['result'] ?? null,
            is_array($root) ? TraceNode::fromArray($root) : null,
            $data['truncated'] ?? false,
            $data['node_count'] ?? 0,
        );
    }
}

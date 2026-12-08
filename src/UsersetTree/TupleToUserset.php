<?php

declare(strict_types=1);

namespace Fga\UsersetTree;

/**
 * A tuple-to-userset pointer in an expand tree.
 *
 * @api
 */
final readonly class TupleToUserset
{
    /**
     * @param non-empty-string $tupleset
     * @param list<Computed> $computed
     */
    public function __construct(
        public string $tupleset,
        public array $computed,
    ) {}
}

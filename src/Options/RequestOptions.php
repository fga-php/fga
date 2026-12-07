<?php

declare(strict_types=1);

namespace Fga\Options;

/**
 * Options shared by evaluation and search requests.
 *
 * @api
 */
final readonly class RequestOptions
{
    /**
     * @param list<ContextualTuple> $contextualTuples
     * @param array<string, RequestExtension> $extensions
     */
    public function __construct(
        public array $contextualTuples = [],
        public array $extensions = [],
    ) {}
}

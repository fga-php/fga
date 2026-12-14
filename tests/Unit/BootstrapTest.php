<?php

declare(strict_types=1);

namespace Fga\Tests\Unit;

use PHPUnit\Framework\TestCase;

use function function_exists;

final class BootstrapTest extends TestCase
{
    public function testEveryModuleFunctionIsLoaded(): void
    {
        $functions = [
            'Fga\Internal\Validation\type',
            'Fga\Internal\Validation\id',
            'Fga\Internal\Validation\relation',
            'Fga\Internal\Type\trace',
            'Fga\Subject\of',
            'Fga\Subject\parse',
            'Fga\Subject\type',
            'Fga\Subject\userset',
            'Fga\Subject\wildcard',
            'Fga\Subject\is_wildcard',
            'Fga\Subject\is_userset',
            'Fga\Subject\userset_relation',
            'Fga\Resource\of',
            'Fga\Resource\parse',
            'Fga\Resource\type',
            'Fga\Action\of',
            'Fga\Page\request',
            'Fga\Page\info',
            'Fga\Page\has_more',
            'Fga\Options\of',
            'Fga\Options\contextual_tuple',
            'Fga\Evaluation\of',
            'Fga\Evaluation\request',
            'Fga\Evaluation\Batch\request',
            'Fga\Evaluation\Batch\result',
            'Fga\Evaluation\allow',
            'Fga\Evaluation\deny',
            'Fga\Evaluation\decide',
            'Fga\Search\subject_request',
            'Fga\Search\subject_result',
            'Fga\Search\resource_request',
            'Fga\Search\resource_result',
            'Fga\Search\action_request',
            'Fga\Search\action_result',
            'Fga\Expand\request',
            'Fga\Access\set',
            'Fga\Trace\from_array',
            'Fga\Trace\to_array',
            'Fga\Trace\node_from_array',
            'Fga\Trace\node_to_array',
            'Fga\Trace\tuple_from_array',
            'Fga\Trace\tuple_to_array',
            'Fga\Trace\subject_from_array',
            'Fga\Trace\subject_to_array',
            'Fga\UsersetTree\from_array',
            'Fga\UsersetTree\flatten_users',
            'Fga\UsersetTree\node_from_array',
            'Fga\UsersetTree\leaf_from_array',
            'Fga\UsersetTree\nodes_from_array',
            'Fga\UsersetTree\difference_from_array',
            'Fga\UsersetTree\computed_from_array',
            'Fga\UsersetTree\tuple_to_userset_from_array',
            'Fga\UsersetTree\users_from_array',
            'Fga\Testing\fake',
        ];

        foreach ($functions as $function) {
            self::assertTrue(function_exists($function), $function . ' is not loaded.');
        }
    }
}

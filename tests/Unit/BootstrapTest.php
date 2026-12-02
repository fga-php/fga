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
            'Fga\Internal\Type\trace',
            'Fga\ObjectRef\of',
            'Fga\ObjectRef\parse',
            'Fga\ObjectRef\userset',
            'Fga\ObjectRef\wildcard',
            'Fga\ObjectRef\is_wildcard',
            'Fga\ObjectRef\is_userset',
            'Fga\ObjectRef\userset_relation',
            'Fga\Page\of',
            'Fga\Page\with_after',
            'Fga\Page\with_limit',
            'Fga\ListResult\of',
            'Fga\ListResult\has_more',
            'Fga\ListResult\is_empty',
            'Fga\Check\check_request',
            'Fga\Check\contextual_tuple',
            'Fga\Access\access_set',
            'Fga\Trace\from_array',
            'Fga\Trace\to_array',
            'Fga\Trace\trace_node_from_array',
            'Fga\Trace\trace_node_to_array',
            'Fga\Trace\tuple_ref_from_array',
            'Fga\Trace\tuple_ref_to_array',
            'Fga\Trace\subject_ref_from_array',
            'Fga\Trace\subject_ref_to_array',
            'Fga\UsersetTree\from_array',
            'Fga\UsersetTree\flatten_users',
            'Fga\UsersetTree\node_from_array',
            'Fga\UsersetTree\leaf_from_array',
            'Fga\UsersetTree\nodes_from_array',
            'Fga\UsersetTree\difference_from_array',
            'Fga\UsersetTree\computed_from_array',
            'Fga\UsersetTree\tuple_to_userset_from_array',
            'Fga\UsersetTree\users_from_array',
            'Fga\Testing\fake_checker',
        ];

        foreach ($functions as $function) {
            self::assertTrue(function_exists($function), $function . ' is not loaded.');
        }
    }
}

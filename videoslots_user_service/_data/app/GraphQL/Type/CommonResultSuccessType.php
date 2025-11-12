<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class CommonResultSuccessType extends GraphQLType
{

    protected $attributes = [
        'name'        => 'CommonResultSuccess',
        'description' => 'Generic type for when we just need to return success (bool) and result (array of string)'
    ];

    public function fields(): array
    {
        return [
            'result' => [
                'type' => Type::listOf(Type::string()),
                'description' => 'Result message for a query or mutation.'
            ],
            'success' => [
                'type' => Type::boolean(),
                'description' => 'The result for a query or mutation'
            ],
        ];
    }
}

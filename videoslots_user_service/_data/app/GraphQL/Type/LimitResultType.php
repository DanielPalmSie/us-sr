<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class LimitResultType extends GraphQLType
{

    protected $attributes = [
        'name'        => 'LimitResult',
        'description' => 'Generic result type for limits'
    ];

    public function fields(): array
    {
        return [
            'success' => [
                'type' => Type::boolean(),
                'description' => 'If the operation was Successful or not.'
            ],
            'msg' => [
                'type' => Type::string(),
                'description' => 'Result message.'
            ],
            'error' => [
                'type' => Type::string(),
                'description' => 'Error message.'
            ],
        ];
    }
}

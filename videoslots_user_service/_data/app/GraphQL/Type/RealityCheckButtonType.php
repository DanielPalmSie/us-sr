<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class RealityCheckButtonType extends GraphQLType
{

    protected $attributes = [
        'name'        => 'RealityCheckButton',
        'description' => 'Data required for the RC buttons'
    ];

    public function fields(): array
    {
        return [
            'action' => [
                'type' => Type::string(),
                'description' => 'The action that should be triggered'
            ],
            'string' => [
                'type' => Type::string(),
                'description' => 'The localization string that need to be replaced'
            ],
            'url' => [
                'type' => Type::string(),
                'description' => 'The url where the user needs to be redirected'
            ],
        ];
    }
}

<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class ConfigType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'Config',
        'description' => 'The url for the game'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'config_name' => [
                'type'        => Type::string(),
                'description' => 'The config name'
            ],
            'config_tag' => [
                'type'        => Type::string(),
                'description' => 'The config tag'
            ],
            'config_value' => [
                'type'        => Type::string(),
                'description' => 'The config value'
            ],

        ];
    }
}

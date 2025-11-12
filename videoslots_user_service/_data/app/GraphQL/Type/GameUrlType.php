<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class GameUrlType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'GameUrl',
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
            'url' => [
                'type'        => Type::string(),
                'description' => 'The url for the game'
            ],
            'show_battle_information' => [
                'type'        => Type::boolean(),
                'description' => 'Whether we should show the Battle Information to the user when he opens the game. Returns null when the user is logged out. '
            ],
            'network' => [
                'type'        => Type::string(),
                'description' => 'The Game provider network name'
            ]
        ];
    }
}

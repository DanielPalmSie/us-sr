<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class GameType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'Game',
        'description' => 'The game'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'url'       => [
                'type'        => Type::string(),
                'description' => 'The url for the game'
            ],
            'game_name' => [
                'type'        => Type::string(),
                'description' => 'The name the game'
            ],
            'game_id'  => [
                'type'        => Type::string(),
                'description' => 'The game_id of the game'
            ],
            'game_ref'  => [
                'type'        => Type::string(),
                'description' => 'The game_ref of the game (ext_game_name)'
            ],
            'languages' => [
                'type'        => Type::string(),
                'description' => 'The languages this game is available in'
            ],
            'provider'  => [
                'type'        => Type::string(),
                'description' => 'The provider of this game'
            ],
            'game_ref_desktop'  => [
                'type'        => Type::string(),
                'description' => 'The game_ref for the desktop version of this game, if we query for mobile games'
            ],
        ];
    }

    public function resolveGameRefField($root, $args)
    {
        return $root['ext_game_name'];
    }

    public function resolveProviderField($root, $args)
    {
        return $root['operator'];
    }
}

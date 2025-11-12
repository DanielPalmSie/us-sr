<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

class MicroGamesType extends GraphQLType
{
    protected $attributes = [
        'name' => 'MicroGames',
        'description' => 'Games for the player'
    ];

    /*
    * Uncomment following line to make the type input object.
    * http://graphql.org/learn/schema/#input-types
    */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'id' => [
                'type' => Type::int(),
            ],
            'ref_id' => [
                'type' => Type::string(),
            ],
            'name' => [
                'type' => Type::string(),
            ],
            'getUrl' => [
                'type' => Type::string(),
            ],
            'getPicture' => [
                'type' => Type::string(),
            ],

            'label' => [
                'type' => Type::string(),
            ],
            'value' => [
                'type' => Type::string(),
            ],
            'url' => [
                'type' => Type::string(),
            ],
            'thumb' => [
                'type' => Type::string(),
            ],
            'ribbon' => [
                'type' => Type::string(),
            ],
            'played_times_in_period' => [
                'type' => Type::string(),
            ],
            'min_bet' => [
                'type' => GraphQL::type('MicroGames'),
            ],
            'max_bet' => [
                'type' => GraphQL::type('MicroGames'),
            ],
            'lines' => [
                'type' => GraphQL::type('MicroGames'),
            ],
            'rtp' => [
                'type' => GraphQL::type('MicroGames'),
            ],
            'list' => [
                'type' => Type::listOf(GraphQL::type('MicroGames')),
                'always' => ['id', 'ref_id'],
                'resolve' => function ($root) {
                    return $root;
                },
                'url' => [
                    'type' => Type::string(),
                    'resolve' => function ($root) {
                        return $root;
                    }
                ],
                'thumb' => [
                    'type' => Type::string(),
                    'resolve' => function ($root) {
                        return $root;
                    }
                ],
                'ribbon' => [
                    'type' => Type::string(),
                    'resolve' => function ($root) {
                        return $root;
                    }
                ],
                'rtp' => [
                    'type' => Type::listOf(GraphQL::type('MicroGames')),
                    'always' => ['label', 'value'],
                    'resolve' => function ($root) {
                        return $root;
                    }
                ],
                'min_bet' => [
                    'type' => Type::listOf(GraphQL::type('MicroGames')),
                    'always' => ['label', 'value'],
                    'resolve' => function ($root) {
                        return $root;
                    }
                ],
                'max_bet' => [
                    'type' => Type::listOf(GraphQL::type('MicroGames')),
                    'always' => ['label', 'value'],
                    'resolve' => function ($root) {
                        return $root;
                    }
                ],
                'lines' => [
                    'type' => Type::listOf(GraphQL::type('MicroGames')),
                    'always' => ['label', 'value'],
                    'resolve' => function ($root) {
                        return $root;
                    }
                ],
            ],
        ];
    }

    // If you want to resolve the field yourself, you can declare a method
    // with the following format resolve[FIELD_NAME]Field()
    /*
    protected function resolveEmailField($root, $args)
    {
        return strtolower($root->email);
    }
    * */
}

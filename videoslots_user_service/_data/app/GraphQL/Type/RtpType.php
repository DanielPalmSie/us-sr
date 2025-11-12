<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

class RtpType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Rtp',
        'description' => "User's rtp"
    ];

    /*
    * Uncomment following line to make the type input object.
    * http://graphql.org/learn/schema/#input-types
    */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'rtp'      => ['type' => Type::string(), 'description' => 'Rtp'],
            'game'     => ['type' => Type::string(), 'description' => 'Game'],
            'game_url' => ['type' => Type::string(), 'description' => 'Game url'],
            'game_id'  => ['type' => Type::string(), 'description' => 'Game id'],
            'low' => [
                'type' => GraphQL::type('Rtp'),
                'rtp'      => ['type' => Type::string()],
                'game'     => ['type' => Type::string()],
                'game_url' => ['type' => Type::string()],
                'game_id'  => ['type' => Type::string()]                
            ],
            'hi' => [
                'type' => GraphQL::type('Rtp'),
                'rtp'      => ['type' => Type::string()],
                'game'     => ['type' => Type::string()],
                'game_url' => ['type' => Type::string()],
                'game_id'  => ['type' => Type::string()]                
            ],
            'overall' => ['type' => Type::string(), 'description' => 'Overall']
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

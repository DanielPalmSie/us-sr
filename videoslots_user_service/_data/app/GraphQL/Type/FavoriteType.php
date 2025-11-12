<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class FavoriteType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Favorite',
        'description' => 'Mutation to cater for a variety of user actions'
    ];

    /*
    * Uncomment following line to make the type input object.
    * http://graphql.org/learn/schema/#input-types
    */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'response' => [
                'type' => Type::string(),
            ],
            'message' => [
                'type' => Type::string(),
            ]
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

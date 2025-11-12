<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class TournamentsCanRegisterType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'TournamentsCanRegister',
        'description' => 'Data needed for the TournamentsCanRegisterQuery'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'can_register' => [
                'type'        => Type::boolean(),
                'description' => 'Whether a user can register or not'
            ],
            'message' => [
                'type'        => Type::string(),
                'description' => 'The message to be show when a user cannot register for a tournament'
            ],
        ];
    }
}

<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class TournamentsFilterType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'TournamentsFilter',
        'description' => 'Data needed for the tournament filter'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'tournament_start_format' => [
                'type'        => Type::listOf(Type::string()),
                'description' => 'The Section: Scheduled Battles or Sit & Go'
            ],
            'tournament_categories'   => [
                'type'        => Type::listOf(Type::string()),
                'description' => 'The tournament types'
            ],
            'tournament_statuses'     => [
                'type'        => Type::listOf(Type::string()),
                'description' => 'The tournament statuses'
            ],
            'tournament_register_button_states'     => [
                'type'        => Type::listOf(Type::string()),
                'description' => 'The different states of the register button'
            ],
        ];
    }
}

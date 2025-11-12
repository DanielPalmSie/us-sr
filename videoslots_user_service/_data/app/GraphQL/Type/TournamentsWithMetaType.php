<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use GraphQL\Type\Definition\ResolveInfo;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

class TournamentsWithMetaType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'TournamentsWithMeta',
        'description' => 'List of tournaments and other meta info (Ex. total number of tournaments)'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'tournaments'           => ['type' => Type::listOf(GraphQL::type('Tournament'))],
            'number_of_tournaments' => ['type' => Type::int(), 'description' => 'The total number of tournaments based on the search criteria'],
        ];
    }
}

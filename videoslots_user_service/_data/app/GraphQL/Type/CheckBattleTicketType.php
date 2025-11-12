<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class CheckBattleTicketType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'CheckBattleTicket',
        'description' => 'Checks if the user has a ticket\'s'
    ];

    public function fields(): array
    {
        return [
            'success' => [
                'type'        => Type::boolean(),
                'description' => 'If the user has a ticket'
            ],
            'authorized' => [
                'type' => Type::boolean(), 
                'description' => 'User authorized status (true or false)'
            ],
        ];
    }
}

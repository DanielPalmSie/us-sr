<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;


class RealityCheckPopupType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'RealityCheckPopup',
        'description' => 'User settings and config values for the Reality Checks'
    ];

    public function fields(): array
    {
        return [
            'loggedIn' => [
                'type' => Type::boolean(),
                'description' => 'Return if the player is logged in, needed to avoid triggering RC if user logs out in another page/tab'
            ],
            'message' => [
                'type' => Type::string(),
                'description' => 'Translated string' // old site
            ],
            'messageString' => [
                'type' => Type::string(),
                'description' => 'localized string that we need to use'
            ],
            'messageData' => [
                'type' => GraphQL::type('RealityCheckMessageData'),
                'description' => 'Data needed to replace string placeholder (get winloss from here)'
            ],
            'buttons' => [
                'type' => Type::listOf(GraphQL::type('RealityCheckButton')),
                'description' => 'List of buttons that need to be displayed'
            ]
        ];
    }
}

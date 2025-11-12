<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class RealityCheckMessageDataType extends GraphQLType
{

    protected $attributes = [
        'name'        => 'RealityCheckMessageData',
        'description' => 'Data needed by the popup to replace the localized string properly + winloss'
    ];

    public function fields(): array
    {
        return [
            // this 2 fields are already calculated on FE, do i need to get them from BE??? even on the old site we are relying on the data provided by the ajax call from the FE...
            'minutes' => [
                'type' => Type::int(),
                'description' => 'The RC interval in minutes'
            ],
            'minutes_reached' => [
                'type' => Type::int(),
                'description' => 'How long the user has been playing in minutes (SE: from login, RoW: from game start)'
            ],
            // This is already available on the user object on FE.
//            'currency' => [
//                'type' => Type::string(),
//                'description' => 'The user currency'
//            ],
            'winloss' => [
                'type' => Type::float(),
                'description' => 'The amount of money won/loss by the user'
            ],
            // these 2 other fields are returned, but not need on FE, Vue logic will already handle them based on "winloss"
//            'lost',
//            'won'
        ];
    }
}

<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class RealityCheckType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'RealityCheck',
        'description' => 'User settings and config values for the Reality Checks'
    ];

    public function fields(): array
    {
        return [
            'initialize_rc_popup' => [
                'type' => Type::boolean(),
                'description' => 'True if we need to display the RC popup'
            ],
            'check_interval' => [
                'type' => Type::int(),
                'description' => 'Interval in minutes for reality check to trigger'
            ],
            'elapsed_time' => [
                'type' => Type::int(),
                'description' => 'Initial time used for reality check in seconds (SE: time passed from login; Others: start from 0 on each open game)'
            ],
            'rc_popup_type' => [
                'type' => Type::string(),
                'description' => 'One of the following values: none | global | ingame | redirect | videoslots' // for a deeper explanation talk to Paolo | Antonio
            ],
            'display_after_redirect' => [
                'type' => Type::boolean(),
                'description' => 'True if we need to display the message popup right after we initialize the RC logic, aftereffect of the redirect logic' // (Hopefully this will not be needed)
            ],
            'authorized' => [
                'type' => Type::boolean(),
                'description' => 'User authorized status (true or false)'
            ],
            'player_deposit_limit_link' => [
                'type' => Type::string(),
                'description' => 'Return url for deposit limit and not empty string'
            ],
        ];
    }
}

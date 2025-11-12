<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class RealityCheckSetupType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'RealityCheckSetup',
        'description' => 'First time setup popup for reality check if no limit is set by the user (only for countries where RC is mandatory)'
    ];

    public function fields(): array
    {
        return [
            'trigger_setup_popup' => [
                'type'        => Type::boolean(),
                'description' => 'Display the setup popup, returns true only for country with RC and when the user has no RC limit set'
            ],
            'rc_min_interval' => [
                'type'        => Type::int(),
                'description' => 'Minimum accepted value for the interval (configurable on BO)'
            ],
            'rc_max_interval' => [
                'type'        => Type::int(),
                'description' => 'Maximum accepted value for the interval (configurable on BO)'
            ],
            'rc_steps' => [
                'type'        => Type::int(),
                'description' => 'Steps for the interval - Ex. 15 means 15,30,45,etc.. can be setted (configurable on BO)'
            ],
            'rc_default_interval' => [
                'type'        => Type::int(),
                'description' => 'Default prefilled value for the interval (configurable on BO)'
            ],
        ];
    }
}

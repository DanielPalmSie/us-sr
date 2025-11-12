<?php

namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use Rebing\GraphQL\Support\Facades\GraphQL;


class ConfigQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'config'
    ];

    public function type(): Type
    {
        return GraphQL::type('Config');
    }

    public function args(): array
    {
        return [
            'config_name'  => [
                'name' => 'config_name',
                'type' => Type::nonNull(Type::string())
            ],
            'config_tag'  => [
                'name' => 'config_tag',
                'type' => Type::nonNull(Type::string())
            ]
        ];
    }

    /**
     * Resolves the ConfigQuery.
     *
     * @param type $root
     * @param type $args
     * @return string
     */
    public function resolve($root, $args)
    {
        // Whitelist config names that the front end is allowed to retrieve the value for.
        // Add more to this list when needed. 
        $whitelist_config_names = [
            'mp-leaderboard-updates'
        ];

        if(!in_array($args['config_name'], $whitelist_config_names)) {
            $this->fail('Not able to retrieve the value for this config name');
        }

        $value = phive('Config')->getValue($args['config_tag'], $args['config_name']);

        $config = [
            'config_name'  => $args['config_name'],
            'config_tag'   => $args['config_tag'],
            'config_value' => $value,
        ];

        return $config;
    }

}


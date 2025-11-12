<?php

namespace App\GraphQL\Query;

use App\Repositories\RealityCheckRepository;
use App\GraphQL\WebPhiveQuery;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;

class RealityCheckQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'realitycheck'
    ];

    public function type(): Type
    {
        return GraphQL::type('RealityCheck');
    }

    public function args(): array
    {
        return [
            'ext_game_name' => ['name' => 'ext_game_name', 'type' => Type::string()],
            'platform' => ['name' => 'platform', 'type' => Type::string()],
        ];
    }

    /**
     * Resolves the CheckRealityCheckQuery.
     * 
     * By default it will return the config settings.
     * If we have a logged in user, then it also returns the related users_settings.
     *
     * @param type $root
     * @param type $args
     * @return array
     */
    public function resolve($root, $args)
    {
        $repo = new RealityCheckRepository();
        $result = $repo->getRealityCheckParameters($args['ext_game_name'],$args['platform']);
        if(!$result) {
            return ['authorized' => 0];
        }

        return $result;
    }

}



<?php

namespace App\GraphQL\Query;

use App\GraphQL\WebPhiveQuery;
use App\Repositories\GlobalRepository;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;

class GlobalQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'global'
    ];

    public function type(): Type
    {
        return GraphQL::type('Global');
    }

    public function args(): array
    {
        return [];
    }

    /**
     * Resolves the GlobalQuery.
     *
     * @param array $root
     * @param array $args
     * @return string
     */
    public function resolve($root, $args)
    {
        $global = new GlobalRepository();
        return $global->getGlobals();
    }

}

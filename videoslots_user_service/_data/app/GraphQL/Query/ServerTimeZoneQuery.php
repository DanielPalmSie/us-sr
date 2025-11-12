<?php

namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use Rebing\GraphQL\Support\Facades\GraphQL;


class ServerTimeZoneQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'servertimezone'
    ];

    public function type(): Type
    {
        return GraphQL::type('Tournament');
    }

    public function args(): array
    {
        return [];
    }

    /**
     * Resolves the ServerTimeZoneQuery.
     *
     * @param array $root
     * @param array $args
     * @return string
     */
    public function resolve($root, $args)
    {
        $timezone = config('app.timezone');

        return ['result' => $timezone];
    }

}

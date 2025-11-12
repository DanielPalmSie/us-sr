<?php

namespace App\GraphQL\Query;

use App\Repositories\RealityCheckRepository;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use Rebing\GraphQL\Support\Facades\GraphQL;


class RealityCheckSetupQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'realitychecksetup'
    ];

    public function type(): Type
    {
        return GraphQL::type('RealityCheckSetup');
    }

    public function args(): array
    {
        return [];
    }

    /**
     * Resolves the CheckRealityCheckQuery.
     *
     * @param type $root
     * @param type $args
     * @return array
     */
    public function resolve($root, $args)
    {
        $repo = new RealityCheckRepository();

        $result = $repo->getRealityCheckSetupParameter();

        if(empty($result)){
            return $this->fail('User not logged in.'); // TODO localize the messages passing back the strings
        }

        return $result;
    }

}


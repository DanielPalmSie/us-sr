<?php

namespace App\GraphQL\Query;

use App\Repositories\RealityCheckRepository;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use Rebing\GraphQL\Support\Facades\GraphQL;


class RealityCheckPopupQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'realitycheckpopup'
    ];

    public function type(): Type
    {
        return GraphQL::type('RealityCheckPopup');
    }

    public function args(): array
    {
        return [];
    }

    /**
     * Return everything needed to display the RC popup
     *
     * @param type $root
     * @param type $args
     * @return array
     */
    public function resolve($root, $args)
    {
        $repo = new RealityCheckRepository();

        $result = $repo->getRealityCheckPopup();

        return $result;
    }

}


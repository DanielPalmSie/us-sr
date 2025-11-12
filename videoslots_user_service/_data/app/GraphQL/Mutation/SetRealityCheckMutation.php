<?php

namespace App\GraphQL\Mutation;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveMutation;
use App\Repositories\RealityCheckRepository;
use Rebing\GraphQL\Support\Facades\GraphQL;


class SetRealityCheckMutation extends WebPhiveMutation
{
    protected $attributes = [
        'name' => 'setrealitycheck'
    ];

    public function type(): Type
    {
        return GraphQL::type('CommonResultSuccess');
    }

    public function args(): array
    {
        return [
            'limit' => ['name' => 'limit', 'type' => Type::nonNull(Type::int())]
        ];
    }

    
    public function resolve($root, $args)
    {
        $repo = new RealityCheckRepository();
        $result = $repo->setRealityCheckDuration($args['limit']);

        return [
            'success' => $result['valid'],
            'result' => $result['errors']
        ];
    }
}

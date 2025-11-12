<?php

namespace App\GraphQL\Mutation;

use App\Repositories\RgLimitRepository;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveMutation;
use Rebing\GraphQL\Support\Facades\GraphQL;


class LockLimitMutation extends WebPhiveMutation
{
    protected $attributes = [
        'name' => 'locklimit'
    ];

    public function type(): Type
    {
        return GraphQL::type('LimitResult');
    }

    public function args(): array
    {
        return [
            'num_hours' => [
                'type' => Type::int()
            ],
            'num_days' => [
                'type' => Type::int()
            ],
            'indefinitely' => [
                'type' => Type::boolean(),
                'default' => false
            ]
        ];
    }

    /**
     * Handle lock action
     */
    public function resolve($root, $args)
    {
        $rg = new RgLimitRepository();
        return $rg->lock($args);
    }
}

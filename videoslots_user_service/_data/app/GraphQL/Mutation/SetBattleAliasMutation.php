<?php

namespace App\GraphQL\Mutation;

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveMutation;
use Rebing\GraphQL\Support\Facades\GraphQL;


class SetBattleAliasMutation extends WebPhiveMutation
{
    protected $attributes = [
        'name' => 'setbattlealiasmutation'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return GraphQL::type('User');
    }

    public function args(): array
    {
        return [
            'battle_alias'    => [
                'name' => 'battle_alias',
                'type' => Type::nonNull(Type::string()),
            ]
        ];
    }

    /**
     *
     *
     */
    public function resolve($root, $args)
    {
        $th = phive('Tournament');
        // This phive function also checks if the user is logged in
        $res = $th->setBattleAlias($args['battle_alias']);

        if($res['status'] == 'nok') {
            return [
                'success' => false,
                'result'  => $res['msg']
            ];
        } else {
            return ['success' => true];
        }
    }
}

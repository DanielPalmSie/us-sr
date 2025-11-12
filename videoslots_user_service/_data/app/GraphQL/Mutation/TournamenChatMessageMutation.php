<?php

namespace App\GraphQL\Mutation;

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveMutation;
use Rebing\GraphQL\Support\Facades\GraphQL;


class TournamenChatMessageMutation extends WebPhiveMutation
{
    protected $attributes = [
        'name' => 'tournamentchatmutation'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return GraphQL::type('TournamentChatMessage');
    }

    public function args(): array
    {
        return [
            'message'    => [
                'name' => 'message',
                'type' => Type::nonNull(Type::string()),
            ],
            'tournament_id'    => [
                'name' => 'tournament_id',
                'type' => Type::nonNull(Type::int()),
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

        $res = $th->addChatMessage($args['tournament_id'], $args['message']);

        if($res[0] == 'ok') {
            return ['success' => true];
        } else {
            return ['success' => false];
        }
    }
}





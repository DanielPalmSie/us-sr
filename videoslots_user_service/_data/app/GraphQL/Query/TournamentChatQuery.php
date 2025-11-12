<?php

namespace App\GraphQL\Query;

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use GraphQL\Error\Error;
use Rebing\GraphQL\Support\Facades\GraphQL;


class TournamentChatQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'tournamentchat'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('TournamentChatMessage'));
    }

    public function args(): array
    {
        return [
            'tournament_id'     => [
                'name' => 'tournament_id',
                'type' => Type::nonNull(Type::int())
            ],
        ];
    }

    /**
     * Resolves the GameUrlQuery.
     *
     * This query should be called when a user is about to play the game.
     *
     * @param type $root
     * @param type $args
     * @return string
     *
     * @throws Error
     */
    public function resolve($root, $args)
    {
        $th = phive('Tournament');
        
        $t = $th->byId((int)$args['tournament_id']);
        if(empty($t))
            return $this->fail('No tournament found.');
        
        $chat_contents = $th->getChatContents($t);

        return $chat_contents;
    }

}

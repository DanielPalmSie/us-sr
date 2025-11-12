<?php

namespace App\GraphQL\Query;

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use Rebing\GraphQL\Support\Facades\GraphQL;


class CheckBattleTicketQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'checkbattleticket'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return GraphQL::type('CheckBattleTicket');
    }

    public function args(): array
    {
        return [
            'tournament_id'  => [
                'name' => 'tournament_id',
                'type' => Type::nonNull(Type::int())
            ]
        ];
    }

    /**
     * Resolves the CheckBattleTicketQuery.
     *
     * @param type $root
     * @param type $args
     * @return array
     */
    public function resolve($root, $args)
    {
        $th = phive('Tournament');

        $u = cuPl();
        if(empty($u)){
            return ['success' => 0, 'authorized' => 0];
        }

        $tournament = $th->byId((int)$args['tournament_id']);

        $ticket = $th->getTicket($tournament, $u);

        $result = false;
        if(!empty($ticket)) {
            $result = true;
        }

        return ['success' => $result, 'authorized' => 1];
    }

}


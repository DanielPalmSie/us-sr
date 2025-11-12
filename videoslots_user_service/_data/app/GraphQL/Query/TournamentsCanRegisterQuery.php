<?php

namespace App\GraphQL\Query;

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use Rebing\GraphQL\Support\Facades\GraphQL;

/**
 * This query will check if a logged in user can register for a tournament.
 * However, following the legacy logic inside phive, this currently only checks the LGA limits.
 *
 */
class TournamentsCanRegisterQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'tournamentscanregister'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return GraphQL::type('TournamentsCanRegister');
    }

    public function args(): array
    {
        return [
            'tournament_id'     => [
                'name' => 'tournament_id',
                'type' => Type::nonNull(Type::int())
            ],
            'is_rebuy'     => [
                'name' => 'is_rebuy',
                'type' => Type::boolean()
            ],
        ];
    }

    /**
     *
     * @param type $root
     * @param type $args
     * @return array
     */
    public function resolve($root, $args)
    {
        $user = cuPl();
        if(empty($user)){
            return $this->fail('User not logged in.');
        }

        $th = phive('Tournament');

        $is_rebuy = false;
        if(!empty($args['is_rebuy'])) {
            $is_rebuy = true;
        }

        $tournament = $th->byId($args['tournament_id']);
        if(empty($tournament)) {
            return $this->fail('No tournament found.');
        }

        $limit = $th->lgaLimConflict($tournament, $user, $is_rebuy);

        if(is_string($limit)) {
            $result = [
                'can_register' => false,
                'message'      => $limit
            ];
        } else {
            $result = [
                'can_register' => true,
                'message'      => null
            ];
        }

        return $result;
    }

}

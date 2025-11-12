<?php

namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use GraphQL\Error\Error;
use App\Repositories\TournamentRepository;
use Rebing\GraphQL\Support\Facades\GraphQL;


class GamesQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'games'
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('Game'));
    }

    public function args(): array
    {
        return [
            'user_id'       => [
                'name' => 'user_id',
                'type' => Type::nonNull(Type::int())
            ],
            'lang'          => [
                'name' => 'lang',
                'type' => Type::nonNull(Type::string())
            ],
            'bos_user_id'   => [
                'name' => 'bos_user_id',  // Battle user id looks like this: 123e123 if the user has id 123 and the battle entry has id 123
                'type' => Type::string()
            ],
            'type'          => [
                'name' => 'type',
                'type' => Type::nonNull(Type::string())
            ],
            'tournament_id' => [
                'name' => 'tournament_id',
                'type' => Type::int()
            ],
            'providers' => [
                'name' => 'providers',
                'type' => Type::nonNull(Type::listOf(Type::string()))
            ],
        ];
    }

    /**
     * Resolves the GamesQuery.
     *
     * @param array $root
     * @param array $args
     * @return string
     */
    public function resolve($root, $args)
    {
        // Get all games for the given game provider
        $providers = phive('SQL')->escapeArray($args['providers']);
        $providers = implode(',', $providers);

        $device_type_num = 0;
        if($args['type'] == 'mobile') {
            $device_type_num = 1;
        }
        
        $sql = "SELECT * FROM micro_games
                WHERE operator IN ({$providers})
                AND device_type_num = {$device_type_num}
                AND active = 1 
                AND tag IN ('slots', 'videoslots') LIMIT 1000";
        $games = phive('SQL')->loadArray($sql);

        $repo = new TournamentRepository();

        foreach($games as &$game) {
            $game['url'] = $repo->getGameUrl($game, $args);
            if($args['type'] == 'mobile') {
                $game['game_ref_desktop'] = $repo->getGameRefDesktop($game, $args);
            }
        }

        return $games;
    }

}

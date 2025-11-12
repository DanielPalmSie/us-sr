<?php

namespace App\GraphQL\Query;

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use GraphQL\Error\Error;
use App\Repositories\TournamentRepository;
use Rebing\GraphQL\Support\Facades\GraphQL;


class GameUrlQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'gameurl'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return GraphQL::type('GameUrl');
    }

    public function args(): array
    {
        return [
            'user_id'       => [
                'name' => 'user_id',
                'type' => Type::int()
            ],
            'lang'          => [
                'name' => 'lang',
                'type' => Type::nonNull(Type::string())
            ],
            'game_ref'      => [
                'name' => 'game_ref',       // This is the game_ref for the desktop game
                'type' => Type::nonNull(Type::string())
            ],
            'type'          => [
                'name' => 'type',
                'type' => Type::nonNull(Type::string())
            ],
            'tournament_id' => [
                'name' => 'tournament_id',
                'type' => Type::int()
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
        $micro_games = phive('MicroGames');
        $game        = $micro_games->getByGameRef($args['game_ref'], 0);
        
        $repo = new TournamentRepository();
        
        if(empty($game)) {
            // Search for a mobile game
            $game = $mobile_game = $micro_games->getByGameRef($args['game_ref'], 1);
            if(empty($mobile_game)) {
                $this->fail('No game found.');
            }
        }

        if($args['type'] == 'mobile' && empty($mobile_game)) {
            $mobile_game = $micro_games->getMobileGame($game);

            if(empty($mobile_game)) {
                $this->fail('No mobile game found.');
            }

            // Overwrite array element to use the game_ref for the mobile game
            $args['game_ref'] = $mobile_game['ext_game_name'];
            $game = $mobile_game;
        }

        if($args['type'] == 'desktop' && !empty($mobile_game)) {
            $game = $micro_games->getDesktopGame($mobile_game);

            if(empty($game)) {
                $this->fail('No desktop game found.');
            }
        }
 
        $args['game_id'] = $game['game_id'];
        $args['uid'] = cu()->userId; // returns null if user is not logged in
        if (!empty($args['uid']) && !empty($args['tournament_id'])) {
            
            $bos_user_id = $repo->getBosUserId($args['tournament_id'],$args['uid']);
            if (!empty($bos_user_id))
                $args['user_id'] = $bos_user_id;
        }

        $url = $micro_games->onPlay($game, $args);

        if(empty($url)) {
            $this->fail('No url found.');
        }

        $result['url'] = $url;

        if($args['tournament_id']) {
            $result['show_battle_information'] = $repo->resolveShowBattleInformationField($args['tournament_id']);
        }

        // This will be used to load the proper gameCommunicator on the frontend.
        // We always want the network name to be in this format "Xxxxx", on db some are "xxx" and others "XXXX".
        $result['network'] = ucfirst(strtolower($game['network']));

        return $result;
    }

}

<?php
namespace App\GraphQL\Query;

use App\GraphQL\Middleware\Authenticate;
use App\Repositories\TournamentRepository;
use App\Repositories\WebPhiveRepository;
use Rebing\GraphQL\Support\Facades\GraphQL;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;

class TournamentEntriesQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'tournamententries'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('TournamentEntry'));
    }

    public function args(): array
    {
        return [
            'action'       => ['name' => 'action',        'type' => Type::string()],
            'tid'          => ['name' => 'tid',           'type' => Type::int()],
            'user_id'      => ['name' => 'user_id',       'type' => Type::int()],
            'status'       => ['name' => 'status',        'type' => Type::string()],
            'cnt'          => ['name' => 'cnt',           'type' => Type::int()],
            // "top_only" ($apply_limit in phive) is not passed by vue + the config value on Live DB related to this is an empty string. (remove from here and phive?) /Paolo
            'top_only'     => ['name' => 'top_only',      'type' => Type::boolean()]
        ];
    }

    /*
     * graphql?query=query+FetchTournamentEntries{tournamententries(action:"get_leaderboard",tid:1){id,user_id,cash_balance}}
     * graphql?query=query+FetchTournamentEntries{tournamententries(action:"get_leaderboard",tid:1){id,user_id,cash_balance}}
     * graphql?query=query+FetchTournamentEntries{tournamententries(action:"get_prize_list",tid:1){start_spot,end_spot,players_min,players_max,percentage,tag,spot}}
     * graphql?query=query+FetchTournamentEntries{tournamententries(action:"get_prize_list",tid:280077){place,status,descr,award,pool_percentage}}
     */
    public function resolve($root, $args)
    {
        $th = phive('Tournament');
        $repo = new TournamentRepository();

        // Potential current tournament we work with starts out as empty.
        $t = [];
        if(isset($args['tid'])){
            $t = $th->byId($args['tid']);
        }

        if(empty($t)){
            return $this->fail('Tournament id missing or no tournament found.');
        }

        $args['from_graphql'] = true;

        if(isset($args['action'])){
            switch($args['action']){
                case 'get_leaderboard':
                    $res = $th->getLeaderBoard($t, $args['top_only'], $th->getSetting('get_from_mem'));
                    $repo->setResultPlaceInLeaderboard($t,$res);
                    return $res;
                case 'get_tournament_entry':
                    $u = cuPl();
                    if(empty($u)){
                        return $this->fail('User not logged in.');
                    }
                    // we need to fetch user info from "in memory" leaderboard until the tournament is over, otherwise the wrong position (result_place) is displayed
                    if(in_array($t['status'], $th->getMinorStatuses('not-finished'))) {
                        $leaderboard = $th->getLeaderBoard($t, false, $th->getSetting('get_from_mem'));
                        $entry = $repo->getUserTournamentEntryFromLeaderboard($u, $leaderboard);
                        $res[] = $entry;
                    } else {
                        $res[] = $th->entryByTidUid($args['tid'], $u->getId());
                    }
                    return $res;
                case 'get_prize_list':
                    // instantiating due to localizer
                    new WebPhiveRepository();
                    return $th->getPrizeListForRenderMobile($t, $args['cnt'], [], 0, true);
            }
        }

        return $this->fail('No action in arguments.');
    }
}

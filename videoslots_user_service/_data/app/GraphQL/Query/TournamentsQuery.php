<?php
namespace App\GraphQL\Query;

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use App\Repositories\TournamentRepository;
use GraphQL\Type\Definition\ResolveInfo;
use Rebing\GraphQL\Support\Facades\GraphQL;

class TournamentsQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'tournaments'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return GraphQL::type('TournamentsWithMeta');
    }

    public function args(): array
    {
        return [
            'action'             => ['name' => 'action',             'type' => Type::string()],
            'mtt_start'          => ['name' => 'mtt_start',          'type' => Type::string()],
            'start_time'         => ['name' => 'start_time',         'type' => Type::string()],
            'end_time'           => ['name' => 'end_time',           'type' => Type::string()],
            'status'             => ['name' => 'status',             'type' => Type::string()],
            'game_ref'           => ['name' => 'game_ref',           'type' => Type::string()],
            'tpl_id'             => ['name' => 'tpl_id',             'type' => Type::int()],
            'award_ladder_tag'   => ['name' => 'award_ladder_tag',   'type' => Type::string()],
            'included_countries' => ['name' => 'included_countries', 'type' => Type::string()],
            'excluded_countries' => ['name' => 'excluded_countries', 'type' => Type::string()],
            'calc_prize_stamp'   => ['name' => 'calc_prize_stamp',   'type' => Type::string()],
            'prizes_calculated'  => ['name' => 'prizes_calculated',  'type' => Type::int()],
            'category'           => ['name' => 'category',           'type' => Type::string()],
            'sort_by'            => ['name' => 'sort_by',            'type' => Type::string()],
            'sort_direction'     => ['name' => 'sort_direction',     'type' => Type::string()],
            'str_search'         => ['name' => 'str_search',         'type' => Type::string()],
            'allow_bonus'        => ['name' => 'allow_bonus',        'type' => Type::int()],
            'with_game'          => ['name' => 'with_game',          'type' => Type::boolean()],
            'start_format'       => ['name' => 'start_format',       'type' => Type::string()],
            'page_limit'         => ['name' => 'page_limit',         'type' => Type::int()],
            'page_start'         => ['name' => 'page_start',         'type' => Type::int()],
            'ids'                => ['name' => 'ids',                'type' => Type::listOf(Type::int())],
            'desktop_or_mobile'  => ['name' => 'desktop_or_mobile',  'type' => Type::string()],
            'max_bet'            => ['name' => 'max_bet',            'type' => Type::int()],
            'save_filters'       => ['name' => 'save_filters',       'type' => Type::boolean()],
        ];
    }

    /*
     * /graphql?query=query+FetchTournaments{tournaments(id:16){id,game_ref,tournament_name}}
     * /graphql?query=query+FetchTournaments{tournaments(action:"get_chat_contents",id:1){chat_json}}
     * /graphql?query=query+FetchTournaments{tournaments(action:"get_listing"){id,game_ref,tournament_name,game_name,stime_or_status}}
     *
     * http://graphql.org/
     * http://facebook.github.io/graphql/October2016/
     * http://webonyx.github.io/graphql-php/getting-started/
     * https://reactjs.org/blog/2015/05/01/graphql-introduction.html
     * 
     * https://github.com/Folkloreatelier/laravel-graphql
     */
    public function resolve($root, $args, $context, ResolveInfo $info)
    {
        $th = phive('Tournament');
        $repo = new TournamentRepository();

        // Default these arguments to 'all'
        $args['start_format'] = empty($args['start_format']) ? 'all' : $args['start_format'];
        $args['status']       = empty($args['status'])       ? 'all' : $args['status'];
        $args['category']     = empty($args['category'])     ? 'all' : $args['category'];

        // temp disabled
//        if(!empty($args['start_format']) && $args['start_format'] != 'all' && !in_array($args['start_format'], config('api.tournament_start_format'))) {
//            $start_formats = implode(',', config('api.tournament_start_format'));
//            throw new ValidationError("Invalid start_format '{$args['start_format']}', only {$start_formats} are allowed");
//        }

        $args['from_graphql'] = true;

        $requested_fields     = $info->getFieldSelection($depth = 1);
        $args['with_entry'] = false;
        if(in_array('entry', $requested_fields)) {
            $args['with_entry'] = true;
        }

        if(isset($args['action'])){
            switch($args['action']){
                case 'get_listing':
                    $repo->saveSearchFilters($args);
                    
                    $tournaments = $th->getListingByStatus($args, true, 1000, 0, $requested_fields['entry']);
                    foreach ($tournaments['tournaments'] as $key => &$tournament) {
                        $repo->resolveTournamentFields($tournament, $args);
                    }
                    break;
                // TODO ATM this is not used on vue... when we start using it (home page probably) double check that the refactor i did on the data type still works for this action. /Paolo
                case 'get_upcoming':
                    $tournaments = $th->getTournamentsForActivityFeedBox(2, $args);  // for now hardcoded value of 2, since the value is basically hardcoded in ActivityFeedBoxBase::init()
                    $tournaments = ['tournaments' => $tournaments];
                    break;
            }
            // This value contains an array with the keys defined inside TournamentWithMetaType
            return $tournaments;
        }

        $this->fail('Not existing action');
    }
    
}

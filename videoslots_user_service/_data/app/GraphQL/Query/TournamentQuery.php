<?php
namespace App\GraphQL\Query;

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use App\Repositories\TournamentRepository;
use GraphQL\Type\Definition\ResolveInfo;
use Rebing\GraphQL\Support\Facades\GraphQL;

class TournamentQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'tournament'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return GraphQL::type('Tournament');
    }

    public function args(): array
    {
        return [
            'id'                 => ['name' => 'id',                 'type' => Type::int()],
            'status'             => ['name' => 'status',             'type' => Type::string()],
            'game_ref'           => ['name' => 'game_ref',           'type' => Type::string()],
            'category'           => ['name' => 'category',           'type' => Type::string()],
            'sort_by'            => ['name' => 'sort_by',            'type' => Type::string()],
            'sort_direction'     => ['name' => 'sort_direction',     'type' => Type::string()],
            'str_search'         => ['name' => 'str_search',         'type' => Type::string()],
            'with_game'          => ['name' => 'with_game',          'type' => Type::boolean()],
            'start_format'       => ['name' => 'start_format',       'type' => Type::string()],
            'page_limit'         => ['name' => 'page_limit',         'type' => Type::int()],
            'page_start'         => ['name' => 'page_start',         'type' => Type::int()],
            'ids'                => ['name' => 'ids',                'type' => Type::listOf(Type::int())],
            'desktop_or_mobile'  => ['name' => 'desktop_or_mobile',  'type' => Type::string()],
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

        $requested_fields     = $info->getFieldSelection($depth = 1);
        $args['with_entry'] = false;
        if(in_array('entry', $requested_fields)) {
            $args['with_entry'] = true;
        }

        if (!isset($args['id'])) {
            $this->fail('Tournament ID is mandatory');
        }

        $t = $th->byId($args['id'], $args['with_game'], $args['with_entry']);

        if(empty($t['id'])){
            return $this->fail('Tournament id missing or no tournament found.');
        }

        // Add the game_name to the array if we have it
        if(!empty($t['game']['game_name'])) {
            $t['game_name'] = $t['game']['game_name'];
        }

        // Add the game_id to the array if we have it, required to get the proper image for the thumbnails
        if(!empty($t['game']['game_id'])) {
            $t['game_id'] = $t['game']['game_id'];
        }

        $repo->resolveTournamentFields($t, $args);
        $th->_addTournamentDisplayInfo($t, $args);

        return $t;
    }

}

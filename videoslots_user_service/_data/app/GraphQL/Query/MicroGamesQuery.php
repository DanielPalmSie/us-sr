<?php
namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;
use App\GraphQL\WebPhiveQuery;
use App\User;
use App\Models\LocalizedString;
use App\Repositories\GamesRepository;

class MicroGamesQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'microgames'
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('MicroGames'));
    }

    public function args(): array
    {
        return [
            'session_id'      => ['name' => 'session_id', 'type' => Type::int()],
            'themes'          => ['name' => 'themes',     'type' => Type::listOf(Type::int())],
            'providers'       => ['name' => 'providers',  'type' => Type::listOf(Type::string())],
            'types'           => ['name' => 'types',      'type' => Type::listOf(Type::string())],
            'lines'           => ['name' => 'lines',      'type' => Type::listOf(Type::int())],
            'features'        => ['name' => 'features',   'type' => Type::listOf(Type::int())],
            'name'            => ['name' => 'name',       'type' => Type::string()],
            'country'         => ['name' => 'country',     'type' => Type::string()],
            'limit'         => ['name' => 'limit',     'type' => Type::int()],
            'from'         => ['name' => 'from',     'type' => Type::int()],
            'hot'             => ['name' => 'hot', 'type' => Type::nonNull(Type::listOf(
                new GraphQL\Type\Definition\InputObjectType([
                    'name' => 'hot_list',
                    'fields' => [
                        'list' => ['name' => 'list', 'type' => Type::listOf(Type::int())],
                        'last_played' => ['name' => 'last_played', 'type' => Type::listOf(Type::string())],
                        'order'            => ['name' => 'order',       'type' => Type::int()],
                    ]
                ])
            ))],
            'payout'         => ['name' => 'payout', 'type' => Type::nonNull(Type::listOf(
                new GraphQL\Type\Definition\InputObjectType([
                    'name' => 'payout_list',
                    'fields' => [
                        'date_range'    => ['name' => 'date_range', 'type' => Type::listOf(Type::string())],
                        'range'         => ['name' => 'range', 'type' => Type::listOf(Type::float())],
                        'rtp'           => ['name' => 'rtp',       'type' => Type::int()],
                    ]
                ])
            ))],
            'volatility'         => ['name' => 'volatility', 'type' => Type::nonNull(Type::listOf(
                new GraphQL\Type\Definition\InputObjectType([
                    'name' => 'volatility_list',
                    'fields' => [
                        'bet_size'      => ['name' => 'bet_size',      'type' => Type::listOf(Type::int())],
                        'high_rate'     => ['name' => 'high_rate',     'type' => Type::int()],
                        'medium_rate'   => ['name' => 'medium_rate',   'type' => Type::int()],
                        'low_rate'      => ['name' => 'low_rate',      'type' => Type::int()],
                    ]
                ])
            ))]
        ];
    }

    /*
     *
     *
    Example query for last played.

    POST: http://cms.videoslots.loc/graphql?

    GrapgQl Query:

    query FetchGames {
      microgames(
        themes:[],
        lines:[],
        providers:[],
      types:[],
        features: [],
        name: "",
        hot: [{list:[3],last_played:["88", "5", "21", "39", "50", "35", "281", "51", "2291", "2467", "38", "2680"],order:3}],
        payout: [],
        volatility: [],
        from: 0,
        limit: 20
    ) {
        list{
            id
            ref_id
            name
            url
            thumb
            ribbon
            min_bet{
                label
                value
            }
            max_bet{
                label
                value
            }
            lines{
                label
                value
            }
            rtp{
                label
                value
            }
        }
      }
    }
     *
     *
     *
     */

    public function resolve($root, $args)
    {
        $gr = new GamesRepository($args);

        $games = $gr->getGames($args);

        return $games;
    }
}

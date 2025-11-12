<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class TournamentEntryType extends GraphQLType
{
    protected $attributes = [
        'name' => 'TournamentEntry',
        'description' => 'A tournament entry'
    ];

    /*
    * Uncomment following line to make the type input object.
    * http://graphql.org/learn/schema/#input-types
    */
    // protected $inputObject = true;

    /*
       [start_spot] => 1
       [end_spot] => 1
       [players_min] => 3
       [players_max] => 9
       [percentage] => 0.7
       [tag] => default
       [spot] => 1

     */
    public function fields(): array
    {
        return [
            'id'               => ['type' => Type::int(),     'description' => 'The id'],
            't_id'             => ['type' => Type::int(),     'description' => 'The id of the tournament'],
            'user_id'          => ['type' => Type::int(),     'description' => 'The user_id'],
            'cash_balance'     => ['type' => Type::int(),     'description' => 'The cash_balance'],
            'spins_left'       => ['type' => Type::int(),     'description' => 'The number of spins the current user has left in this tournament'],
            'won_amount'       => ['type' => Type::int(),     'description' => 'The won_amount'],
            'result_place'     => ['type' => Type::int(),     'description' => 'The user leaderboard position in the tournament'],
            'play_format'      => ['type' => Type::string(),  'description' => 'The play_format'],
            'win_amount'       => ['type' => Type::int(),     'description' => 'The amount won'],
            'status'           => ['type' => Type::string(),  'description' => 'The status of the entry'],
            'dname'            => ['type' => Type::string(),  'description' => 'The user\'s battle alias, copied from the users table'],
            'win_format'       => ['type' => Type::string(),  'description' => 'The win_format'],
            'get_race'         => ['type' => Type::int(),     'description' => 'The get_race'],
            'get_loyalty'      => ['type' => Type::int(),     'description' => 'The get_loyalty'],
            'get_trophy'       => ['type' => Type::int(),     'description' => 'The get_trophy'],
            'biggest_win'      => ['type' => Type::int(),     'description' => 'The biggest_win'],
            'rebuy_times'      => ['type' => Type::int(),     'description' => 'The rebuy_times'],
            'rebuy_cost'       => ['type' => Type::int(),     'description' => 'The rebuy_cost'],
            'turnover'         => ['type' => Type::int(),     'description' => 'The turnover'],
            'updated_at'       => ['type' => Type::string(),  'description' => 'The updated_at'],
            'highest_score_at' => ['type' => Type::string(),  'description' => 'The highest_score_at'],
            'site_id'          => ['type' => Type::int(),     'description' => 'The site_id'],
            'joker'            => ['type' => Type::boolean(), 'description' => 'Whether this entry is a joker'],
            'bounty'           => ['type' => Type::boolean(), 'description' => 'Whether this entry has a bounty'],
            // Dynamic prize list data
            'start_spot'       => ['type' => Type::int(),     'description' => 'Start spot'],
            'end_spot'         => ['type' => Type::int(),     'description' => 'End spot'],
            'players_min'      => ['type' => Type::int(),     'description' => 'Minimum players for this ladder'],
            'players_max'      => ['type' => Type::int(),     'description' => 'Maximum players for this ladder'],
            'percentage'       => ['type' => Type::float(),   'description' => 'Percentage'],
            'tag'              => ['type' => Type::string(),  'description' => 'Prize ladder tag'],
            'spot'             => ['type' => Type::int(),     'description' => 'The spot the percentage applies to'],
            // Renderable prize list data
            'place'            => ['type' => Type::string(),  'description' => 'The place of the player, eg 5th'],
            'status'           => ['type' => Type::string(),  'description' => 'The status of the prize list, upcoming|current'],  // Why do we have this field twice?
            'descr'            => ['type' => Type::string(),  'description' => 'The description, eg Ferrari or iPad'],
            'award'            => ['type' => Type::string(),  'description' => 'The award, eg EUR 50.00'],
            'pool_percentage'  => ['type' => Type::string(),  'description' => 'The pool percentage, eg 50%'],
        ];
    }
}

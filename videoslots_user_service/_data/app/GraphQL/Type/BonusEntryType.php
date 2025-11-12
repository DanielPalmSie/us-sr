<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class BonusEntryType extends GraphQLType
{
    protected $attributes = [
        'name' => 'BonusEntry',
        'description' => "User's bonus entry"
    ];

    /*
    * Uncomment following line to make the type input object.
    * http://graphql.org/learn/schema/#input-types
    */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'id'                        => ['type' => Type::int(),    'description' => 'The id of the bonus_entry'],
            'bonus_id'                  => ['type' => Type::int(),    'description' => 'The id of the bonus_type'],
            'start_time'                => ['type' => Type::string(), 'description' => 'Start time'],
            'end_time'                  => ['type' => Type::string(), 'description' => 'End time'],
            'status'                    => ['type' => Type::string(), 'description' => 'Status'],
            'progress'                  => ['type' => Type::string(), 'description' => 'Progress'],
            'cost'                      => ['type' => Type::string(), 'description' => 'Cost'],
            'reward'                    => ['type' => Type::string(), 'description' => 'Reward'],
            'frb_remaining'             => ['type' => Type::string(), 'description' => 'Frb remaining'],
            'frb_granted'               => ['type' => Type::string(), 'description' => 'Frb granted'],
            'last_change'               => ['type' => Type::string(), 'description' => 'Last change'],
            'game_tags'                 => ['type' => Type::string(), 'description' => 'Game tags'],
            'balance'                   => ['type' => Type::string(), 'description' => 'Balance'],
            'cash_progress'             => ['type' => Type::string(), 'description' => 'Cash progress'],
            'cash_cost'                 => ['type' => Type::string(), 'description' => 'Cash cost'],
            'bonus_type'                => ['type' => Type::string(), 'description' => 'Bonus type'],
            'deposit_max_bet_amount'    => ['type' => Type::string(), 'description' => 'Deposit max bet amount'],
            'bonus_max_bet_amount'      => ['type' => Type::string(), 'description' => 'Bonus max bet amount'],
            'max_bet_amount'            => ['type' => Type::string(), 'description' => 'Max bet amount'],
            'game_percents'             => ['type' => Type::string(), 'description' => 'Game percents'],
            'activated_time'            => ['type' => Type::string(), 'description' => 'Activated time'],
            'loyalty_percent'           => ['type' => Type::string(), 'description' => 'Loyalty percent'],
            'stagger_percent'           => ['type' => Type::string(), 'description' => 'Stagger percent'],
            'ext_id'                    => ['type' => Type::string(), 'description' => 'Ext id'],
            'bonus_tag'                 => ['type' => Type::string(), 'description' => 'Bonus tag'],
            'progress_type'             => ['type' => Type::string(), 'description' => 'Progress type'],
            'allow_race'                => ['type' => Type::string(), 'description' => 'Allow race']
        ];
    }

}

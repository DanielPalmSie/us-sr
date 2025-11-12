<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class BonusTypeType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'BonusType',
        'description' => 'A BonusType'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'id' => [
                'type'        => Type::int(),
                'description' => 'The id of the bonus type. '
            ],
            'expire_time' => [
                'type'        => Type::string(),
                'description' => 'The time at which point the bonus stops being considered, applies to bust bonuses and deposit bonuses.'
            ],
            'num_days' => [
                'type'        => Type::int(),
                'description' => 'Controls when a bonus entry should expire, it is the current date when the bonus is activated + num days.'
            ],
            'cost' => [
                'type'        => Type::int(),
                'description' => 'This is the amount that is to be turned over (in cents).'
            ],
            'reward' => [
                'type'        => Type::int(),
                'description' => 'The amount of money (in cents) to be payed out, also the amount of money the bonus balance starts with. In case of non-bust bonuses the reward will in the end be the bonus balance which might be bigger or smaller than the actual reward value.'
            ],
            'bonus_name' => [
                'type'        => Type::string(),
                'description' => 'The name of the bonus, is used in various places as a label.'
            ],
            'deposit_limit' => [
                'type'        => Type::int(),
                'description' => 'In effect the Max Payout. Controls how much money (in cents) the up to value will be in "50% up to 100", if it is a deposit bonus.'
            ],
            'rake_percent' => [
                'type'        => Type::string(),
                'description' => 'Controls the amount of money that needs to be turned over for deposit bonuses. For example: 300 will result in a cost value of 300 if the reward ends up being 100.'
            ],
            'bonus_code' => [
                'type'        => Type::string(),
                'description' => 'Controls if the bonus should apply to a given player by way of which affiliate the user is tagged to, applies to deposit and bust bonuses.'
            ],
            'deposit_multiplier' => [
                'type'        => Type::string(),
                'description' => 'Controls the reward amount for deposit bonuses, if set to 2 and the deposit is 100 then the reward will be 200.'
            ],
            'bonus_type' => [
                'type'        => Type::string(),
                'description' => 'Casino or casinowager.'
            ],
            'exclusive' => [
                'type'        => Type::int(),
                'description' => 'A bonus can not be added if there already is one exlusive bonus active. This value needs to be set to 0 or 2 to avoid exclusivity! Avalue of 2 makes it possible to add and active the bonus again and again if prior entries have failed or has been approved. A value of 3 will enable the bonus to exist at the same time as exclusives, but it can\'t be reactivated.'
            ],
            'bonus_tag' => [
                'type'        => Type::string(),
                'description' => 'If freespin bonus set the network name here, bsg, microgaming or netent.'
            ],
            'type' => [
                'type'        => Type::string(),
                'description' => 'Possible values are: casino, affiliates, normal, reward, VIP'
            ],
            'game_tags' => [
                'type'        => Type::string(),
                'description' => 'Controls which games (by way of the game tag) the bonus applies to, game play on other type will not affect the bonus leave empty for all games. Game reference names can also be mixed with game tags or used standalone of course, use for instance videoslots,mgs_americanroulette to allow the videoslots category and the American Roulette game.'
            ],
            'cash_percentage' => [
                'type'        => Type::int(),
                'description' => 'Only makes sense when creating a bonus balance bonus, controls how much of the turnover needs to be through actual cash play and not with bonus money. Set to for instance 50 for 50%.'
            ],
            'max_payout' => [
                'type'        => Type::int(),
                'description' => 'Controls how much money should be rewarded (in cents) when the bonus is completed, if set to zero (default) the bonus balance will be rewarded, if non-zero then this value will be rewarded if the bonus balance is bigger than this value.'
            ],
            'reload_code' => [
                'type'        => Type::string(),
                'description' => 'This code needs to be entered properly by the player during the deposit process, if the entered code matches the reload code the reload bonus will be activated and work in the same way as a deposit bonus.'
            ],
            'excluded_countries' => [
                'type'        => Type::string(),
                'description' => 'Enter for instance se pl uk, that is the 2 letter iso code with a space between each country code to block people from those countries to redeem vouchers connected to this bonus, does not work on deposit bonuses atm!'
            ],
            'deposit_amount' => [
                'type'        => Type::int(),
                'description' => 'If not empty it will be a requirement that the player should have deposited this amount of cents to be able to activate the bonus through a voucher.'
            ],
            'deposit_max_bet_percent' => [
                'type'        => Type::string(),
                'description' => 'If not empty is max bet as a percentage of deposit (if depositbonus). If set to 0.1 and the deposit is 100 and a bet of 11 is registered the bonus will fail.'
            ],
            'bonus_max_bet_percent' => [
                'type'        => Type::string(),
                'description' => 'If not empty is max bet as a percentage of the bonus reward. If set to 0.1 and the reward is 100 and a bet of 11 is registered the bonus will fail.'
            ],
            'max_bet_amount' => [
                'type'        => Type::int(),
                'description' => 'If not empty it is the absolute amount in cents that can happen when the bonus is active, a bet higher than that will result in a failed bonus.'
            ],
            'included_countries' => [
                'type'        => Type::string(),
                'description' => ''
            ],
            'fail_limit' => [
                'type'        => Type::int(),
                'description' => ''
            ],
            'game_percents' => [
                'type'        => Type::string(),
                'description' => 'Has to correspond to Game tags, each tag needs a percent value, if Game tags is set to "videoslots,blackjack" then this one needs to be set to "1,0.1" for videoslots games to generate 100% turnover towards the Cost and blackjack games 10%.'
            ],
            'loyalty_percent' => [
                'type'        => Type::string(),
                'description' => 'Set to for instance 0.5 if you want the bonus to generate 50% of the wager turnover towards the normal Weekend Booster, result: X wager * 0.5 * 0.01 = actual Weekend Booster.'
            ],
            'top_up' => [
                'type'        => Type::int(),
                'description' => 'Applies to reload bonuses, if set to bigger than 0 it will increase the player\'s cash balance with the amount in cents (generates a cash transaction type 14), it will not affect the bonus in any other way.'
            ],
            'stagger_percent' => [
                'type'        => Type::string(),
                'description' => 'Applies to casino wager bonuses. When set to for instance 0.1 then when 10% of the revenue (cost) goal has been reached 10% of the reward is paid out and so on. Set to 0 for a one time full payout of the reward when the turnover goal has been reached.'
            ],
            'ext_ids' => [
                'type'        => Type::string(),
                'description' => ''
            ],
            'progress_type' => [
                'type'        => Type::string(),
                'description' => 'Default is both, if set to cash then the bonus will only progress when real money is turned over, if set to bonus then it will only progress when bonus money is being turned over.'
            ],
            'deposit_threshold' => [
                'type'        => Type::int(),
                'description' => ''
            ],
            'game_id' => [
                'type'        => Type::string(),
                'description' => ''
            ],
            'allow_race' => [
                'type'        => Type::int(),
                'description' => 'Set to 0 (default) to disallow or 1 to allow progress to happen in a casino race while this bonus is active, note that progress doesn\'t happen if 2 bonuses are active at the same time and one of them has allow set to 0. This only works with the new realtime casino race logic!'
            ],
            'frb_coins' => [
                'type'        => Type::int(),
                'description' => ''
            ],
            'frb_denomination' => [
                'type'        => Type::string(),
                'description' => ''
            ],
            'frb_lines' => [
                'type'        => Type::int(),
                'description' => ''
            ],
            'frb_cost' => [
                'type'        => Type::string(),
                'description' => ''
            ],
            'award_id' => [
                'type'        => Type::int(),
                'description' => 'id of trophy award that should be applied, the award will simply be awarded if the id is not 0, regardless of the qualities of the bonus / bonus entry. An added extra in other words. '
            ],
            'keep_winnings' => [
                'type'        => Type::int(),
                'description' => '0 / 1, if 1 people will keep their real winnings if the bonus fails, only bonus balances will be forfeited. '
            ]
        ];
    }
}

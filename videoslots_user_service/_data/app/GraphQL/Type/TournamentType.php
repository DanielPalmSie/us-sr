<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use GraphQL\Type\Definition\ResolveInfo;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

class TournamentType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'Tournament',
        'description' => 'A tournament'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'authorized'                        => ['type' => Type::boolean(), 'description' => 'User authorized status (true or false)'],
            'id'                                => ['type' => Type::int(),    'description' => 'The tournament id'],
            'tpl_id'                            => ['type' => Type::int(),    'description' => 'The id of the tournament_tpls line that generated this tournament.'],
            'game_id'                           => ['type' => Type::string(), 'description' => 'The game_id from micro_games table'],
            'game_ref'                          => ['type' => Type::string(), 'description' => 'The game_ref (refers to micro_games "ext_game_name" column)'],
            'tournament_name'                   => ['type' => Type::string(), 'description' => 'The tournament_name'],
            'category'                          => ['type' => Type::string(), 'description' => 'The category'],
            'start_format'                      => ['type' => Type::string(), 'description' => 'The start_format'],
            'win_format'                        => ['type' => Type::string(), 'description' => 'The win_format'],
            'play_format'                       => ['type' => Type::string(), 'description' => 'The play_format'],
            'cost'                              => ['type' => Type::int(),    'description' => 'The cost'],
            'pot_cost'                          => ['type' => Type::int(),    'description' => 'The pot_cost'],
            'xspin_info'                        => ['type' => Type::string(), 'description' => 'The xspin_info'],
            'min_players'                       => ['type' => Type::int(),    'description' => 'The min_players'],
            'max_players'                       => ['type' => Type::int(),    'description' => 'The max_players'],
            'duration_minutes'                  => ['type' => Type::string(), 'description' => 'The number of minutes an MP should last.'],
            'time_limit'                        => ['type' => Type::string(), 'description' => 'The localized value for duration_minutes'],
            'mtt_start'                         => ['type' => Type::string(), 'description' => 'The timestamp when an MTT tournament should start.'],
            'end_time'                          => ['type' => Type::string(), 'description' => 'The timestamp when the tournament ended.'],
            'start_time'                        => ['type' => Type::string(), 'description' => 'The actual timestamp when the tournament started. '],
            'status'                            => ['type' => Type::string(), 'description' => 'The status of the tournament'],
            'mtt_reg_duration_minutes'          => ['type' => Type::int(),    'description' => 'The amount of minutes people can late register before the tournament starts.'],
            'mtt_late_reg_duration_minutes'     => ['type' => Type::int(),    'description' => 'The amount of minutes people can late register after the battle has started. '],
            'prize_amount'                      => ['type' => Type::int(),    'description' => 'The total prize amount to be distributed in accordance with the tournament_ladder in cents in the casino default currency. '],
            'guaranteed_prize_amount'           => ['type' => Type::int(),    'description' => 'The guaranteed_prize_amount'],
            'prize_type'                        => ['type' => Type::string(), 'description' => 'The prize_type'],
            'registered_players'                => ['type' => Type::int(),    'description' => 'The number of players that have registered for this tournament. '],
            'created_at'                        => ['type' => Type::string(), 'description' => 'The timestamp when this tournament was created'],
            'max_bet'                           => ['type' => Type::int(),    'description' => 'The max_bet'],
            'min_bet'                           => ['type' => Type::int(),    'description' => 'The min_bet'],
            'house_fee'                         => ['type' => Type::int(),    'description' => 'The house fee aka entry fee'],
            'get_race'                          => ['type' => Type::string(), 'description' => 'The get_race'],
            'get_loyalty'                       => ['type' => Type::string(), 'description' => 'The get_loyalty'],
            'get_trophy'                        => ['type' => Type::string(), 'description' => 'The get_trophy'],
            'rebuy_times'                       => ['type' => Type::int(),    'description' => 'The rebuy_times'],
            'rebuy_cost'                        => ['type' => Type::int(),    'description' => 'The rebuy_cost'],
            'turnover_threshold'                => ['type' => Type::int(),    'description' => 'The turnover_threshold'],
            'award_ladder_tag'                  => ['type' => Type::string(), 'description' => 'The award_ladder_tag'],
            'duration_rebuy_minutes'            => ['type' => Type::int(),    'description' => 'The duration_rebuy_minutes'],
            'ladder_tag'                        => ['type' => Type::string(), 'description' => 'The ladder_tag'],
            'included_countries'                => ['type' => Type::string(), 'description' => 'The included_countries'],
            'excluded_countries'                => ['type' => Type::string(), 'description' => 'The excluded_countries'],
            'reg_wager_lim'                     => ['type' => Type::int(),    'description' => 'The reg_wager_lim'],
            'reg_dep_lim'                       => ['type' => Type::int(),    'description' => 'The reg_dep_lim'],
            'reg_lim_period'                    => ['type' => Type::int(),    'description' => 'The reg_lim_period'],
            'free_pot_cost'                     => ['type' => Type::int(),    'description' => 'The free_pot_cost'],
            'calc_prize_stamp'                  => ['type' => Type::string(), 'description' => 'The timestamp when the tournament\'s prizes were calculated and handed out. '],
            'prizes_calculated'                 => ['type' => Type::int(),    'description' => '0 / 1, if 1 then the tournament\'s prizes should not ever be calculated again, typically set before prize calculations have even started to prevent double cron invocations. '],
            'allow_bonus'                       => ['type' => Type::int(),    'description' => 'The allow_bonus'],
            'total_cost'                        => ['type' => Type::int(),    'description' => 'The total_cost'],
            'pause_calc'                        => ['type' => Type::int(),    'description' => '0 / 1, if 1 prizes are not calculated, can be set by an admin. '],
            'rebuy_house_fee'                   => ['type' => Type::int(),    'description' => 'The rebuy_house_fee'],
            'spin_m'                            => ['type' => Type::int(),    'description' => 'The spin multiplier'],
            'pwd'                               => ['type' => Type::string(), 'description' => 'The pwd'],
            'number_of_jokers'                  => ['type' => Type::int(),    'description' => 'The number_of_jokers'],
            'bounty_award_id'                   => ['type' => Type::string(), 'description' => 'The bounty_award_id'],
            'bet_levels'                        => ['type' => Type::string(), 'description' => 'The bet_levels'],
            'reg_number'                        => ['type' => Type::string(), 'description' => 'Number of regs will show as a quota for SNGs'],
            'game_name'                         => ['type' => Type::string(), 'description' => 'The game name'],
            'result'                            => ['type' => Type::string(), 'description' => 'Result message for an action.'],
            // TODO move this field in a type of his own...
            'number_of_tournaments'             => ['type' => Type::string(), 'description' => 'The number of tournaments based on the search criteria'],
            'entrants'                          => ['type' => Type::string(), 'description' => 'The localized entrants, contains max_players and current registered players'],
            'total_spins'                       => ['type' => Type::string(), 'description' => 'The total spins'],
            'currency'                          => ['type' => Type::string(), 'description' => 'The currency for this tournament'],
            'action_button_action'              => ['type' => Type::string(), 'description' => 'The action that needs to be taken when the action button is clicked'],
            'prize_pool'                        => ['type' => Type::string(), 'description' => 'The prize pool data, this can be the alias mp.calculating.prizes or the amount with currency symbol'],
            'ws_chat_url'                       => ['type' => Type::string(), 'description' => 'The websocket url for the tournament chat'],
            'ws_mpinfo_url'                     => ['type' => Type::string(), 'description' => 'The websocket url for the tournament chat'],
            'ws_limit_url'                      => ['type' => Type::string(), 'description' => 'The websocket url for the tournament chat'],
            'ws_calculated_url'                 => ['type' => Type::string(), 'description' => 'The websocket url for the tournament chat'],
            'ws_main_url'                       => ['type' => Type::string(), 'description' => 'The websocket url for the tournament chat'],
            'final_result'                      => ['type' => Type::string(), 'description' => 'final_result'],
            'success'                           => ['type' => Type::boolean(),'description' => 'The result for the mutation'],
            'desktop_or_mobile'                 => ['type' => Type::string(), 'description' => 'Whether this battle is for desktop, mobile, or both'],
            'entry'                             => ['type' => GraphQL::type('TournamentEntry'), 'description' => 'This will hold the tournament_entry for the logged in user'],
            'entry_balance'                     => ['type' => Type::int(),    'description' => 'Used only for rebuy action, will contain the updated balance of the player for the tournament'],
//            'entries'                           => ['type' => Type::listOf(GraphQL::type('TournamentEntry'))],
            'dep_sum'                           => ['type' => Type::float(),  'description' => 'The amount of money deposited by the user during the reg_lim_period of the tournament'],
            'wager_sum'                         => ['type' => Type::float(),  'description' => 'The amount of money wagered by the user during the reg_lim_period of the tournament'],
            'ws_cnt_url'                        => ['type' => Type::string(),  'description' => 'The websocket URL to listen to for updates on queue position'],
            'q_cnt'                             => ['type' => Type::int(),  'description' => 'The amount of people in front in the queue'],
        ];
    }

    /**
     * Resolve the currency field.
     * For now all tournaments will be played in Euro's. 
     *
     * @param array $root
     * @param array $args
     * @return string
     */
    public function resolveCurrencyField($root, $args)
    {
        $currency = phive('Tournament')->getSetting('currency');
        return $currency;
    }

    /**
     * Resolve the ws_chat_url field.
     * This uses the old phive functionality to get
     * the websocket chat url for a tournament.
     *
     * @param array $root
     * @param array $args
     * @return string
     */
    public function resolveWsChatUrlField($root, $args)
    {
        return phive('UserHandler')->wsUrl('mp'.$root['id'], false);
    }

    public function resolveWsMpinfoUrlField($root, $args)
    {
        return phive('UserHandler')->wsUrl(phive('Tournament')->getMpInfoKey($root['id']), false);
    }

    public function resolveWsLimitUrlField($root, $args)
    {
        return phive('UserHandler')->wsUrl('mplimit'.$root['id']);
    }

    public function resolveWsCalculatedUrlField($root, $args)
    {
        return phive('UserHandler')->wsUrl('mpcalculated'.$root['id']);
    }

    public function resolveWsMainUrlField($root, $args)
    {
        return phive('UserHandler')->wsUrl('mp'.$root['id'], false);
    }

    /**
     * Resolve the entry field.
     *
     * @param array $root
     * @param array $args
     * @return array
     */
    public function resolveEntryField($root, $args)
    {
        $u = cuPl();
        if(!empty($u)){
            
            // If we have joined the tables, we get the entry fields from the $root
            // They are all prefixed with 'entry_'
            if(!empty($root['entry_id'])) {

                /*
                // This doesn't work, at least not for mymps, the fields are not there, they are joined without the entry_ prefix, so just commenting it out. /Henrik
                $entry = [];
                foreach($root as $field => $value) {
                    if(strpos($field, 'entry_') === 0) {
                        $key = str_replace('entry_', '', $field);
                        $entry[$key] = $value;
                    }
                }
                */
                
                $entry = phive('Tournament')->entryById($root['entry_id'], $u->getId());                

                return $entry;

            } elseif(!empty($root['entry'])) {

                // In this case we have the entry already available, and just need to return it. 
                return $root['entry'];
            }
        }
    }
}

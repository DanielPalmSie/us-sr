<?php

namespace App\Repositories;

use GraphQL\Error\Error;
use App\Models\BonusType;
use Illuminate\Support\Facades\Auth;

class TournamentRepository extends WebPhiveRepository
{
    public function __construct() {
        $this->micro_games = phive('MicroGames');
        $this->tournament_handler = phive('Tournament');
    }

    /**
     * Resolve some of the tournament fields
     *
     * TODO: remove usage of t() function
     *
     * @param array $tournament
     * @param array $args
     */
    public function resolveTournamentFields(&$tournament, $args)
    {
        if(isset($args['action']) && $args['action'] == 'get_listing') {
            $tournament['time_limit']         = $tournament['duration_minutes'] . ' ' . 'minutes';
        } else {
            $tournament['time_limit']         = $tournament['duration_minutes'] . ' ' . 'mp.min';
        }

        // TODO check if this can be moved to FE, just passing the totalPrizeAmount as a pure value.
        $prize_pool     = $this->tournament_handler->totalPrizeAmount($tournament, false);
        $is_calculating = $this->tournament_handler->isCalculating($tournament);
        if($prize_pool >= 0 || $is_calculating) {
            $tournament['prize_pool'] = $is_calculating ? 'mp.calculating.prizes' : $this->tournament_handler->fmSym($prize_pool);
        }

        $tournament['get_race']               = empty($tournament['get_race'])    ? 'no' : 'yes';
        $tournament['get_loyalty']            = empty($tournament['get_loyalty']) ? 'no' : 'yes';
        $tournament['get_trophy']             = empty($tournament['get_trophy'])  ? 'no' : 'yes';
        $tournament['bounty_award_id']        = empty($tournament['bounty_award_id'])  ? 'no' : phive('Trophy')->getAward($tournament['bounty_award_id'])['description'];
        $tournament['entrants']               = t2('mp.entrants.info', array($tournament['max_players'], $tournament['registered_players']));

        // The following fields should only be shown under certain conditions.
        $tournament['total_spins']            = ($tournament['play_format'] == 'xspin')         ? $this->tournament_handler->getXspinInfo($tournament, 'tot_spins') : null;
        $tournament['min_players']            = (!empty($tournament['min_players']))            ? $tournament['min_players'] : null;
        $tournament['rebuy_times']            = (!empty($tournament['rebuy_times']))            ? $tournament['rebuy_times'] : null;
        $tournament['duration_rebuy_minutes'] = (!empty($tournament['duration_rebuy_minutes'])) ? $tournament['duration_rebuy_minutes'] : null;
        $tournament['final_result']           = $this->tournament_handler->getResultForDisplay($tournament, 'status', $tournament);
    }

    /**
     *
     * @param int   $tournament_id
     * @param array $args
     * @return void
     */
    public function resolveShowBattleInformationField($tournament_id)
    {
        if(!Auth::id()) {
            return null;
        }

        if($this->tournament_handler->hasShownBattleInformation($tournament_id)) {
            return false;
        }
        $this->tournament_handler->trackBattleInformation($tournament_id);

        return true;
    }

    // TODO check if this is still used... probably can be removed
    public static function getUpcomingBattles($request) {


        $tourn = phive('Tournament');
        $battles = $tourn->getListing('', "t.status NOT IN('finished', 'cancelled', 'in.progress')");


        if(!empty($tmp)) {
            $res = array();
            $res[] = $tmp[0];
            unset($tmp[0]);
            for ($i = 0; $i < count($tmp); $i++) {
                if ($tmp[$i]['start_format'] == 'mtt') {
                    $res[] = $tmp[$i];
                    unset($tmp[$i]);
                    break;
                }
            }
            $res = array_merge($res, $tmp);
            $battles = array_slice($res, 0);
        }

        $array = [];

        if($battles) {
            foreach ($battles as $u) {

                $array[] = [
                    'image' => phive('MicroGames')->carouselPic($u),
                    'name' => $u['tournament_name'],
                    'body' => "<span>".t('mp.start').': '.$tourn->getStartOrStatus($u, false)."</span><span>".t('mp.bet').': '.$tourn->fmSym($u->min_bet)."</span><span>".t('mp.spins').': '.$tourn->getXspinInfo($u, 'tot_spins')."</span><span>".t('mp.buyin').': '.$tourn->getBuyIn($u)."</span><span>".t('mp.enrolled').': '.$tourn->displayRegs($u)."</span>",
                    'button_action' => "toLobbyWin('{$u['id']}')"
                ];

            }
        }

        return $array;
    }


    /**
     * Get the game url without any of the logic in onPlay().
     * This is used for a special page where game providers can test our games. 
     *
     * @param array $game
     * @param array $args
     * @return string
     */
    public function getGameUrl($game, $args)
    {
        $args['game_id']  = $game['game_id'];

        $args['uid'] = $args['user_id'];

        $mg 	= $this->micro_games->getNetworkModule($game);
        if($args['type'] === 'mobile') {
            $url = $mg->getMobilePlayUrl($game['ext_game_name'], $args['lang'], phive('UserHandler')->getSiteUrl(), $game, $args);
        } else {
            $url = $mg->getDepUrl($args['game_id'], $args['lang']);
        }

        // Return the url as http when the request came in through http,
        // and return the url as https when the request came in through https
        if(!empty($_SERVER['HTTPS']) && $_SERVER['SERVER_PORT'] == 443) {
            $url = str_replace('http:', 'https:', $url);
        } else {
            $url = str_replace('https:', 'http:', $url);
        }
        
        return $url;
    }

    public function getGameRefDesktop($mobile_game)
    {
        $sql = "SELECT ext_game_name FROM micro_games
                WHERE mobile_id = {$mobile_game['id']} LIMIT 1";
        $game = phive('SQL')->loadArray($sql);

        return $game[0]['ext_game_name'];
    }

    public function getBosUserId($tournament_id, $user_id)
    {
        $bos_user_id = null;
        $tournamentEntry = $this->tournament_handler->entryByTidUid($tournament_id,$user_id);
        if (!empty($tournamentEntry))
            $bos_user_id = "{$user_id}e{$tournamentEntry['id']}";

        return $bos_user_id;
    }

    /**
     * Saves the search filters for the current user, as a users_setting
     *
     * @param array $args
     * @return void
     */
    public function saveSearchFilters($args)
    {
        if($args['save_filters']) {
            $user = cu();
            if(!empty($user)) {
                $filter = [
                    'start_format' => $args['start_format'],
                    'category'     => $args['category'],
                    'status'       => $args['status'],
                    'str_search'   => $args['str_search'],
                ];
                $user->setSetting('bos_mobile_search_filter_selection', json_encode($filter));
            }
        }
    }

    /**
    *    Returns all entries for a given list of tournanments
    *    @param array $tournaments
    *    @return array $tournament_entries
    */
    public function getEntriesFromTournamentList(&$tournaments = [])
    {
        $entries = $this->tournament_handler->_getEntriesWhere('t_id IN('. implode(',', array_column($tournaments, 'id')) .') ORDER BY t_id DESC');
        return  $entries;
    }

    /**
        Adds Fields to the tournament from it's touranment entry
        @param array $tournament
        @param array $tournament_entry - the entry of the user for this tournament  
        @param array $tournament_entry_fields - the fields we want to add to the tournament array
        @return void
    */
    public function addTournamentEntriesFields(&$tournament = [], $tournament_entry = [], $tournament_entry_fields = [] )
    {
        foreach ($tournament_entry_fields as $field) {
            if ( isset($tournament_entry[$field]) ) 
                $tournament[$field] = $tournament_entry[$field];
        }
    }

    public function getBonusTypes()
    {
        $bonus_types = [];

        $bonus_code = phive('CasinoBonuses')->getBonusCode();

        if(!empty($bonus_code)) {
            $bonus_types = BonusType::where('bonus_code', $bonus_code)->get();
        } else {
            // Get welcome bonus
            // NOTE: phive('Bonuses')->getDeposits() returns a bonus_type, not deposits !!
            $depositBonusTypes = phive('Bonuses')->getDeposits();
            if ( count($depositBonusTypes) ) {
                $bonus_types[] = $depositBonusTypes[0];
            } 
            // If the user is not logged in, get the country from the IP
            $user = cuPl();
            if(empty($user)) {
                $country = phive('IpBlock')->getCountry(remIp());
            } else {
                $country = $user->getAttr('country');
            }
            // For testing on localhost, we need to set a country manually
//            $country = 'SE';

            // This did not work bc there is no bonus_id attached to the free_cash trophy award
            // Commenting out for now, maybe it will be useful later
//            // Get free cash bonus
//
//            $free_money  = phive('Config')->getByTagValues('free-money');
//            $countries   = explode(' ', strtolower($free_money['countries']));
//            $can_free    = ($free_money['on'] == 1 && in_array(strtolower($country), $countries));
//
//            if($can_free){
//                if(!empty($free_money['bonus-id-first-deposit'])) {
//                    $award_id = $free_money['bonus-id-first-deposit'];
//                } elseif (!empty($free_money['amount-first-deposit'])) {
//                    $award_id = $free_money['amount-first-deposit'];
//                }
//
//                $award = phive('Trophy')->getAward($award_id);
//                if(!empty($award['bonus_id'])){
//                    $bonus_types[] = phive('Bonuses')->getBonus($award['bonus_id']);
//                }
//            }

            // Get freespin bonus
            $fspin = phive('Config')->getByTagValues('freespins');

            $can_do = function($key) use ($country, $fspin){
                return in_array(strtolower($country), explode(',', strtolower($fspin[$key])));
            };
            
            $can_netent  = $can_do('netent-reg-bonus-countries');
            $can_normal  = $can_do('normal-reg-bonus-countries');
            $can_default = $can_do('reg-bonus-countries');

            if($can_netent) {
                $award_id_2 = $fspin['netent-reg-bonus-id'];
            } elseif($can_normal) {
                $award_id_2 = $fspin['normal-reg-bonus-id'];
            } elseif($can_default) {
                $award_id_2 = $fspin['reg-bonus-id'];
            }

            if(!empty($award_id_2)) {
                $award_2 = phive('Trophy')->getAward($award_id_2);
                if(!empty($award_2['bonus_id'])){
                    $bonus_types[] = phive('Bonuses')->getBonus($award_2['bonus_id']);
                }
            }
            
        }
        return $bonus_types;
    }

    /**
     * Return the requested player tournamentEntry from the leaderboard with proper "result_place"
     * The field is not defined on DB while the tournament is still running.
     *
     * @param $user
     * @param $leaderboard
     * @return array
     */
    public function getUserTournamentEntryFromLeaderboard($user, $leaderboard)
    {
        if (empty($user)) {
            return [];
        }

        foreach ($leaderboard as $key => $entry) {
            $position = $key + 1;
            if ($entry['user_id'] === $user->getId()) {
                $entry['result_place'] = $position;
                return $entry;
            }
        }

        return [];
    }

    /**
     * Adjust 'result_place' information for some special scenarios (The leaderboard is always sorted)
     *
     * Leaderboard data from DB:
     * - For tournaments that are not finished, the column 'result_place' is 0, so we need to set the correct value.
     *
     * Leaderboard data from Redis:
     * - 'result_place' key is not defined in the Redis leaderboard, so we need to add it for any kind of status.
     *
     * @param array $leaderboard
     */
    function setResultPlaceInLeaderboard($tournament, &$leaderboard)
    {
        $tournamentIsRunning = in_array($tournament['status'], $this->tournament_handler->getMinorStatuses('not-finished'));
        $dataFromRedis = count($leaderboard) && !isset($leaderboard[0]['result_place']);

        if($tournamentIsRunning || $dataFromRedis) {
            foreach ($leaderboard as $key => &$entry) {
                $entry['result_place'] = $key + 1;
            }
        }
    }
}

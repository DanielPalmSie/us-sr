<?php
/**
 * Created by PhpStorm.
 * User: dev
 * Date: 23/08/17
 * Time: 16:57
 */

namespace App\Repositories;

use Illuminate\Database\Query\Builder;
use DB;
use App\Models\GameTagCon;
use App\Models\BoxesAttributes;
use App\Models\ImageAliases;
use App\Models\MicroGames;
use App\Models\UsersSessions;
use App\Models\UsersGamesFavs;
use Carbon\Carbon;
use App\Repositories\HelperRepository;

class GamesRepository extends WebPhiveRepository
{

    public static $lang;
    public static $country;
    public static $user;

    public function __construct($request)
    {
        self::$lang = cuLanguage();
        self::$country = cuCountry();
        if(!empty($request['session_id'])){
            $session = UsersSessions::where('id', $request['session_id'])->first();
            if($session){
                self::$country = $session->user->country;
                self::$user = $session->user;
            }
        }

    }

    /**
     * @param $request
     * @return array
     */
    public static function getGames($request) {

        $today = Carbon::now();

        $extraWhere = '';
        $myRtp = false;

        if (!empty($request['payout'][0]) && is_array($request['payout'][0]['date_range']) && is_array($request['payout'][0]['range'])) {
            if ($request['payout'][0]['rtp'] == 1) {
                // actual RTP
                $extraWhere = " AND gmc.win_sum >= 1 and gmc.bet_sum >= 1 AND gmc.day_date >= '{$request['payout'][0]['date_range'][0]}' AND gmc.day_date <= '{$request['payout'][0]['date_range'][1]}' ";

            }else if ($request['payout'][0]['rtp'] == 3) {
                // MY RTP
                $myRtp = phive('MicroGames')->rtpGetListAll(self::$user, '', $request['payout'][0]['date_range']);

                if(empty($myRtp)){
                    $myRtp = true;
                }
            }
        }

        if($myRtp){

            //My RTP
            $microGames = collect(phive('MicroGames')->getAllGames('', '*', "device_type = 'flash'", true, self::$country))->whereIn('id', collect($myRtp)->pluck('id')->toArray());

            $microGames = json_decode(json_encode($microGames), FALSE);

            $myRtp = collect($myRtp);

            foreach ($microGames as $mg) {
                $check = $myRtp->where('id', $mg->id)->first();

                if ($check) {
                    $mg->rtp = $check['rtp'];
                } else {
                    $mg->rtp = null;
                }
            }

        }else if($extraWhere != '') {

            //Actual RTP
            $redCheck = $today->format('y-m-d') . 'getgamesfilterlist' . self::$country . $extraWhere;

            //Check if current query is cached on Redis server
            $res = phQget($redCheck);
            if (!empty($res)) {
                $microGames = $res;
            } else {

                $redGames = phive('MicroGames')->getByPaymentRatio('', 'mg.id ASC', 'flash', '', $extraWhere, self::$country);

                $microGames = collect(phive('MicroGames')->getAllGames('', '*', "device_type = 'flash'", true, self::$country))->whereIn('id', collect($redGames)->pluck('id')->toArray());

                $microGames = json_decode(json_encode($microGames), FALSE);

                $redGames = collect($redGames);

                foreach ($microGames as $mg) {

                    $check = $redGames->where('id', $mg->id)->first();

                    if ($check) {
                        $mg->ws = $check['ws'];
                        $mg->bs = $check['bs'];
                        $mg->payout_ratio = $check['payout_ratio'];
                        $mg->prior_payout_ratio = $check['prior_payout_ratio'];
                        $mg->played_times = $check['played_times'];
                    } else {
                        $mg->ws = null;
                        $mg->bs = null;
                        $mg->payout_ratio = null;
                        $mg->prior_payout_ratio = null;
                        $mg->played_times = null;
                    }
                }

                //Save current query in Redis cache
                phQset($redCheck, $microGames, 3600); //expire in 1 hour
            }
        }else{
            $microGames = phive('MicroGames')->getAllGames('', '*', "device_type = 'flash'", true, self::$country);
        }

        $microGames = collect($microGames);

        $sortBy = false;

        $query = DB::table('micro_games AS g')->select(DB::raw('g.*'));

        //Free text field search
        if(!empty($request['name'])){
            $query->where("game_name", "like", "%{$request['name']}%");
        }

        //Providers
        if(!empty($request['providers'])){
            $microGames = $microGames->whereIn('operator', $request['providers']);
        }

        //Types
        if(!empty($request['types'])){
            $microGames = $microGames->whereIn('tag', $request['types']);
        }

        //Lines
        if(!empty($request['lines'])){
            $microGames = $microGames->whereIn('num_lines', $request['lines']);
        }

        //Features
        if(!empty($request['features'])){
            $query->join('game_tag_con AS tag_con', 'tag_con.game_id', '=', 'g.id')->whereIn('tag_con.tag_id', $request['features']);
        }

        if (!empty($filters['volatility'])) {
            // rates
            $rates = [];
            if (!empty($request['volatility'][0]['high_rate'])) {
                array_push($rates, 7, 8, 9);
            }
            if (!empty($request['volatility'][0]['medium_rate'])) {
                array_push($rates, 4, 5, 6);
            }
            if (!empty($request['volatility'][0]['low_rate'])) {
                array_push($rates, 1, 2, 3);
            }
            if (count($rates) > 0) {
                $microGames->whereIn('g.volatility', $rates);
            }

            // bets
            if (!empty($request['volatility'][0]['bet_size']) && is_array($request['volatility'][0]['bet_size'])) {
                $query->where('g.min_bet', '>=', $request['volatility'][0]['bet_size'][0] * 100);
                $query->where('g.max_bet', '<=', $request['volatility'][0]['bet_size'][1] * 100);
            }
        }

        if (!empty($request['payout'][0]) && is_array($request['payout'][0]['date_range']) && is_array($request['payout'][0]['range'])) {

            if ($request['payout'][0]['rtp'] == 2) {

                // theoretical RTP
                $request['payout'][0]['range'][0] /= 100;
                $request['payout'][0]['range'][1] = $request['payout'][0]['range'][1] / 100 + 0.0001;

                $microGames->whereBetween('payout_percent', $request['payout'][0]['range']);
            }
        }

        if (!empty($request['hot'][0]) && is_array($request['hot'][0])) {
            if (!empty($request['hot'][0]['list']) && is_array($request['hot'][0]['list'])) {

                $tags = [];
                $game_ids = [];

                if (in_array(1, $request['hot'][0]['list'])) { //New games
                    $tags[] = 1; //new.cgames
                }

                if (in_array(2, $request['hot'][0]['list'])) { //Featured games
                    $tags[] = 23; //featured.cgames
                }

                if (in_array(4, $request['hot'][0]['list']) && !empty(self::$user)) { //Favourite games
                    $query->join('users_games_favs AS ugf', 'ugf.game_id', '=', 'g.id')->where('ugf.user_id', self::$user->id);
                }

                if(!empty($tags)) {
                    $query->join('game_tag_con AS gtc', 'gtc.game_id', '=', 'g.id')->whereIn('gtc.tag_id', $tags);
                }

                if (in_array(3, $request['hot'][0]['list'])) { //Last played

                    if (!empty($request['hot'][0]['last_played']) && is_array($request['hot'][0]['last_played'])) {
                        $ids = array_map('intval', $request['hot'][0]['last_played']);

                        array_push($game_ids, $ids);
                    }
                }
                $game_ids = collect($game_ids)->flatten()->toArray();

                if(!empty($game_ids)){
                    $query->whereIn('g.id', $game_ids);
                }
            }
        }

        // Order/sorting of the query
        if (!empty($request['hot'][0]) && is_array($request['hot'][0])) {
            if ($request['hot'][0]['order'] == 3) { //Hot games
                $sortBy = array('played_times', 'DESC');
            } else if ($request['hot'][0]['order'] == 4) { //Popular games
                $sortBy = array('played_times', 'DESC');
            } else if ($request['hot'][0]['order'] == 5) { // Highest RTP
                $sortBy = array('rtp_order', 'DESC');
            } else if ($request['hot'][0]['order'] == 6) { //Lowest RTP
                $sortBy = array('rtp_order', 'ASC');
            } else if ($request['hot'][0]['order'] == 1) { //A-Z
                $sortBy = array('name', 'ASC');
            } else if ($request['hot'][0]['order'] == 2) { //Z- A
                $sortBy = array('name', 'DESC');
            }
        }

        $ids = $microGames->pluck('id');
        if(!empty($request['themes_game_ids'])){
            $microGames = $ids->merge($request['themes_game_ids']);
        }

        $query->where('active', 1)->where('g.game_url', '!=', '');
        $query->whereIn('g.id', array_map('intval', $microGames->pluck('id')->toArray()));
        $microGames = $query->get();

        $data = self::getGamesData(array($microGames, $sortBy, $request));

        return $data;
    }

    /**
     * @param $data
     * @return array
     */
    public static function getGamesData($data)
    {

        $mg = phive('MicroGames');

        $microGames = collect($data[0]);
        $sortBy = $data[1];
        $request = $data[2];
        $language = self::$lang;

        $data = [];
        $data['list'] = [];

        $games_count = 0;

        if (!empty($microGames)) {

            $games_count = count($microGames);

            if((int)$request['limit'] == 0){
                $us_paginated = $microGames;
            }else{
                $us_paginated = $microGames->splice((int)$request['from'], (int)$request['limit']);
            }

            foreach ($us_paginated as $row) {

                if (!empty($row->payout_ratio)) {
                    $rtp = self::formatRtp($row->payout_ratio, 2, false) . '%';
                } else {
                    $rtp =  self::formatRtp((($row->payout_percent * 100)), 2) . '%';
                }

                $played_times = 0;

                if (!empty($row->played_times)) {
                    $played_times = $row->played_times;
                }

                $ribbonImg = '';
                if($row->ribbon_pic != ''){
                    $ribbonImg = fupUri("ribbons/{$row->ribbon_pic}_".cLang().".png");
                }

                $item = //$row;
                    [
                        'id' => $row->id,
                        'ref_id' => $row->ext_game_name,
                        'name' => $row->game_name,
                        'rtp_order' => (float)rtrim($rtp, '%'),
                        'played_times' => $played_times,
                        'url' => self::getUrl($row->game_url),
                        'thumb' => $mg->carouselPic((array)$row),
                        'ribbon' => $ribbonImg,
                        'rtp' => [
                            'label' => t('rtp'),
                            'value' => $rtp
                        ],
                        'min_bet' => [
                            'label' => t('min.bet'),
                            'value' =>  self::formatRtp(($row->min_bet / 100), 2)
                        ],
                        'max_bet' => [
                            'label' => t('max.bet'),
                            'value' =>  self::formatRtp(($row->max_bet / 100), 2)
                        ],
                        'lines' => [
                            'label' => t('lines'),
                            'value' => 11
                        ]
                    ];

                $data['list'][] = $item;
            }

            if ($sortBy[1] == 'DESC') {
                $data['list'] = collect($data['list'])->sortByDesc($sortBy[0]);
            } else if ($sortBy[1] == 'ASC') {
                $data['list'] = collect($data['list'])->sortBy($sortBy[0]);
            }
        }


        $from = 0;
        if(isset($request['from'])){
            $from  = $request['from'];
        }

        $limit = 10;
        if(isset($request['limit'])){
            $limit  = $request['limit'];
        }

        $num = $from + $limit;
        $display_num = ($from + 1)."-".(($num > $games_count) ? $games_count : $num);

        $response = [
            'labels' => [
                'input_value' => sprintf(t('search.games.total'), $games_count),
                'displaying' => sprintf(t('currently.displaying.games'), $display_num, $games_count)
            ],
            'total' => $games_count,
            'list' => $data['list'],
            'status' => "success"
        ];



        return $response;
    }

    /**
     * @param $value
     * @param $decimal
     * @param bool $trim
     * @return string
     */
    public static function formatRtp($value, $decimal, $trim = true) {
        if($trim){
            return rtrim(number_format($value, $decimal, '.', ''), '0.');
        }
        return number_format($value, $decimal, '.', '');
    }


    /**
     * @param $game_url
     * @return string
     */
    public static function getUrl($game_url)
    {
        return "/play/{$game_url}/";
    }


    /**
     *
     * Comment: Refactored from JsBannerRotatorBoxBase.php
     * @param $request
     * @return array
     */
    public static function getCarousel($request) {

        $from = 0;
        if(!empty($request['from'])){
            $from = $request['from'];
        }

        $limit = 10;
        if(!empty($request['limit'])){
            $limit = $request['limit'];
        }

        $box = BoxesAttributes::where('box_id', $request['boxid'])->get();
        $box_id = $request['boxid'];

        $bannerArray = range(1, 14);
        $linkArray = array();

        phive()->shuffleAssoc($bannerArray);

        foreach(phive('Localizer')->getAllLanguages() as $l){
            foreach($bannerArray as $num){
                $name = "link{$num}{$l['language']}";
                $linkArray[$name] 	= $box->where('attribute_name', $name)->first()->attribute_value;
            }
        }

        $games          = phive('MicroGames')->getGamesByIds(array_unique($linkArray));
        $country        = phive('IpBlock')->getCountry();
        $gh             = phive('MicroGames');
        $linkArray = array_filter($linkArray, function($gid) use ($country, $games, $gh){
            return !$gh->isBlocked($games[$gid], $country);
        });

        $data = [];

        for ($i = $from; $i <= $limit; $i++) {

            $image = img("top.media.$i.".$box_id, 590, 274, null, true);

            $request['lang'] = 'en';

            $linkname = 'link'.$i.$request['lang'];

            $click = '';
            $clink = $linkArray[$linkname];
            if(!empty($clink)){
                $conclick = strpos($clink, '/') === false ? "playGameDepositCheckBonus('".$clink."')" : "goTo('".$clink."')";
                $click = 'onclick="'.$conclick.'"';
            }

            $data[] = [
                'url' => $click,
                'image' => $image
            ];
        }

        return $data;
    }

    /**
     * comments: refactored function drawFeedItem from ActivityFeedBoxBase.php
     * Couldn't use original function as it was reliant on DiamondBox.
     * @param $request
     * @return array
     */
    public static function getWinnersBar($request){

//        $fetch_num = phive('Config')->getValue('activity-feed', 'num-events');

        $list = phive('DBUserHandler')->getEvents(0, 100, true);

        $events = (new HelperRepository())->searchLRange($list, 'tag', 'trophyaward');

        $data = [];
        foreach($events as $ev){

            $image = phive('UserHandler')->eventImage($ev, true);
            $name = phive('UserHandler')->fixFname($ev->fname);
            $string = phive('UserHandler')->eventString($ev);

            $data[] = [
                'image' => $image,
                'name' => $name,
                'string' => $string
            ];
        }

        return $data;
    }


}

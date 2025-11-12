<?php
/**
 * Created by PhpStorm.
 * User: dev
 * Date: 23/08/17
 * Time: 16:57
 */

namespace App\Repositories;

use Carbon\Carbon;

class ComponentRepository extends WebPhiveRepository
{

    //Component names
    const NEWS          = 'news';
    const BATTLES_BAR   = 'battles_bar';
    const WINNERS_BAR   = 'winners_bar';
    const CAROUSEL      = 'carousel';
    const GAMES         = 'games';
    const GAMES_FILTERS = 'games_filters';

    const LIMIT = 10;

    public static function getComponents($request) {

        if(isset($request['function'])){
            unset($request['function']);
        }

        foreach($request as $i=>$r){

            if ($r['component_name'] == self::NEWS) {
                $request[$i]['content'] = [
                    'label' => t('latest.news'),
                    'data_news' => NewsRepository::getNews(array('country' => '', 'category' => 'news', 'status' => 'APPROVED', 'extra' => '', 'limit' => self::LIMIT))
                ];
            }else if ($r['component_name'] == self::WINNERS_BAR) {
                $request[$i]['content'] = [
                    'label' => t('winning.right.now'),
                    'data_winners_bar' => GamesRepository::getWinnersBar(array('language' => cuLanguage(), 'from' => 0, 'limit' => self::LIMIT))
                ];
            }else if ($r['component_name'] == self::BATTLES_BAR) {
                $request[$i]['content'] = [
                    'label' => t('upcoming.battles'),
                    'data_battles' => TournamentRepository::getUpcomingBattles(array('language' => cuLanguage(), 'from' => 0, 'limit' => self::LIMIT))
                ];
            }else if ($r['component_name'] == self::GAMES) {
                $games = GamesRepository::getGames(array('language' => cuLanguage(), 'limit' => self::LIMIT, 'from' => 0));

                $request[$i]['content'] = [
                    'label' => t('load.more.games'),
                    'data_games' => $games['list']
                ];
            } else if ($r['component_name'] == self::CAROUSEL) {
                $request[$i]['content'] = [
                    'data_carousel' => GamesRepository::getCarousel(array('boxid' => $r['args']['boxid'], 'from' => $r['args']['from'], 'limit' => $r['args']['limit']))
                ];
            }

            if(empty($r['settings'])){
                $request[$i]['settings'] = [];
            }

        }
        return $request;
    }
}

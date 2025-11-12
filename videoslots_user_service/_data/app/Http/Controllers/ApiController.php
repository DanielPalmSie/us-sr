<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Repositories\ComponentRepository;
use App\Repositories\GamesRepository;
use App\Repositories\NewsRepository;
use App\Repositories\TournamentRepository;
use App\Repositories\ActionsRepository;
use App\Repositories\RegistrationRepository;
use App\Repositories\LocalizerRepository;
use App\Repositories\RedisRepository;
use Illuminate\Http\Request;

// TODO check if any of the code made by david here is used or we can remove this.
class ApiController extends Controller
{
    /**
     * @param $request
     * @return array
     */
    public function getGames($request) {

        $gr = new GamesRepository($request);

        $games = $gr->getGames($request);

        return $games;
    }

    /**
     * @param $request
     * @return array
     */
    public function getNews($request) {

        $news = NewsRepository::getNews($request);

        return $news;
    }

    /**
     * @param $request
     * @return array
     */
    public function getUpcomingBattles($request) {

        $battles = TournamentRepository::getUpcomingBattles($request);

        return $battles;
    }

    /**
     * @param $request
     * @return array
     */
    public function getCarousel($request) {

        $carousel = GamesRepository::getCarousel($request);

        return $carousel;
    }

    /**
     * @param $request
     * @return array
     */
    public function getWinnersBar($request) {

        $carousel = GamesRepository::getWinnersBar($request);

        return $carousel;
    }

    /**
     * @param $args
     * @return array
     */
    public function toggleFavorite($args) {

        $action = ActionsRepository::toggleFavorite($args);

        return $action;
    }


    /**
     * @param $args
     * @param $args
     * @return array|mixed
     */
    public function step1($args) {

        $action = RegistrationRepository::step1($args);

        return $action;
    }

    /**
     * @param $args
     * @return array|mixed
     */
    public function step2($args) {

        $action = RegistrationRepository::step2($args);

        return $action;
    }

    /**
     * @param $args
     * @return array
     */
    public function login($args) {

        $action = ActionsRepository::login($args);

        return $action;
    }

    /**
     * @param $args
     * @return mixed
     */
    public function getComponents($args) {

        $components = ComponentRepository::getComponents($args);

        return $components;
    }

    /**
     * @param $args
     * @return mixed
     */
    public function getStrings($args) {

        $strings = LocalizerRepository::getStrings($args);

        return $strings;
    }

    /**
     * @param $args
     * @return mixed
     */
    public function getStringsCache($args) {

        $strings = LocalizerRepository::getStringsCache($args);

        return $strings;
    }

    /**
     * @param $args
     * @return mixed
     */
    public function phQget($args){

        $check = RedisRepository::phQget($args['cache_name']);

        return $check;
    }

    /**
     * @param $args
     * @return mixed
     */
    public function phQset($args){

        $set = RedisRepository::phQset($args['cache_name'], $args['strings']);

        return  $set;
    }


}

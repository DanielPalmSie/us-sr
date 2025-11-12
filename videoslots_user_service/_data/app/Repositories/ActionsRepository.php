<?php
/**
 * Created by PhpStorm.
 * User: dev
 * Date: 23/08/17
 * Time: 16:57
 */

namespace App\Repositories;

use App\Models\UsersSessions;
use Illuminate\Database\Query\Builder;
use App\Models\UsersGamesFavs;
use Carbon\Carbon;
use Log;

class ActionsRepository extends WebPhiveRepository
{

    /**
     * @param $args
     * @return array
     */
    public static function toggleFavorite($args) {

        $mg = phive('MicroGames');
        $user = UsersSessions::where('id', $args['session_id'])->first();

        if(!$user->user){
            return array('response' => false, 'message' => 'session.not.exist');
        }

        try {

            $fave = $mg->toggleFavorite($user->user->id, $args['game_id']);
            return array('response' => true, 'message' => 'Favourites '.$fave);

        } catch (\Exception $e) {
            Log::error("User service graphql mutation - addFavourites: {$e->getMessage()}");
            return array('response' => false, 'message' => $e->getMessage());
        }


    }


    /**
     * @param $args
     * @return array
     */
    public static function login($args) {

        $uh = phive('UserHandler');

        $player = $uh->login($args['username'], $args['password'], true);

        if(!is_object($player)){
            $return['status'] = 'failed';
            $return['info'] = t('blocked.login_fail.html');
            return array('response' => false, 'message' => $return);
        }

        $return['status'] = 'ok';
        $return['id'] = $player->data['id'];
        $return['username'] = $player->data['username'];
        $return['country'] = $player->data['country'];

        return array('response' => true, 'message' => $return);

    }
}

<?php

namespace App\Models;


class MicroGames extends \Model
{
    protected $table = 'micro_games';

    public function games_cache()
    {
        return $this->hasMany('App\Models\GameCache', 'game_ref', 'ext_game_name');
    }
}

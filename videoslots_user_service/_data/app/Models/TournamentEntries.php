<?php

namespace App\Models;


class TournamentEntries extends \Model
{
    protected $table = 'tournament_entries';

    public static function userTournamentCount(){

        return TournamentEntries::where(array('user_id' => ud()['id'], 'status' => 'upcoming'))->count();
    }
}

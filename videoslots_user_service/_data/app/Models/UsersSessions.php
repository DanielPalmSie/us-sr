<?php

namespace App\Models;


class UsersSessions extends \Model
{
    protected $table = 'users_sessions';

    public function user()
    {
        return $this->belongsTo('App\Models\Users', 'user_id', 'id');
    }
}

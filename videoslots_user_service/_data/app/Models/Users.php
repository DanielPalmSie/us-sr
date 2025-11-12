<?php

namespace App\Models;


class Users extends \Model
{
    protected $table = 'users';

    public function settings()
    {
        return $this->hasMany('App\Models\UsersSettings', 'id', 'user_id');
    }
}

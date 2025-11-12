<?php

namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;

class TestPhive extends Controller
{
    public function setSession(){        
//        phive('UserHandler')->login('devtestse', '123456');
        phive('UserHandler')->login('devtestse', 'Videoslots123');
//        phive('UserHandler')->login('bostest1', '123456Aa');

        if(!isLogged()) {
            return 'user is not logged in';
        }

        return 'ok, user is logged in';
    }
    
    public function getSession(){
        //session_destroy();
        dd($_SESSION);
        return cuAttr('username').' - OK';
    }
}

<?php
/**
 * Created by PhpStorm.
 * User: dev
 * Date: 23/08/17
 * Time: 16:57
 */

namespace App\Repositories;

use Illuminate\Database\Query\Builder;
use Carbon\Carbon;

class RedisRepository extends WebPhiveRepository
{

    public static function phQget($key) {

        $check = phQget($key);

        return $check;
    }

    public static function phQset($key, $data){

        $set = phQset($key, $data);

        return $set;
    }

}

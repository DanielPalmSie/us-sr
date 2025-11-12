<?php
/**
 * Created by PhpStorm.
 * User: dev
 * Date: 23/08/17
 * Time: 16:57
 */

namespace App\Repositories;

use Carbon\Carbon;

class HelperRepository extends WebPhiveRepository
{


    public function searchLRange($list, $param, $search) {

        if (!$list instanceof Illuminate\Database\Eloquent\Collection) {
            $list = collect($list);
        }

        $list = collect($list)->where($param, $search);

        return $list;
    }

    public function getBetween($content,$start,$end){
        $r = explode($start, $content);
        if (isset($r[1])){
            $r = explode($end, $r[1]);
            return $r[0];
        }
        return '';
    }
}

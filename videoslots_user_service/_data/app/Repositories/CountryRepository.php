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
use App\Models\Country;

class CountryRepository extends WebPhiveRepository
{

    public static function getCountries() {

        $countries = Country::all();
        return $countries;
    }
}

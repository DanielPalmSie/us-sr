<?php
/**
 * Created by PhpStorm.
 * User: dev
 * Date: 23/08/17
 * Time: 16:57
 *
 * TODO [CMS] No logic related to language / content should be present in the user-service project
 * TODO [CMS] Everything needs to be moved into CMS in the future to clean up user-service.
 */

namespace App\Repositories;

use App\Models\LocalizedString;
use App\Models\LocalizedStringsConnection;
use Illuminate\Database\Query\Builder;
use DB;
use Carbon\Carbon;

class LocalizerRepository extends WebPhiveRepository
{

    private static $lang;

    private $allTagsCacheKey = 'all_localized_strings_connections_tags';

    /**
     * @param $data
     * @return mixed
     */
    public static function getStrings($data) {

        //Sort all arrays alphabetically to avoid duplicate cache entries
        asort($data['tags']);
        asort($data['aliases']);

        //md5 cache name as we do in Phive
        $cacheName = md5(implode(',', $data['tags']) . implode(',', $data['aliases']) . $data['lang'] . '-cms-localizer-query');

        $cache =  phQget($cacheName);

        if(!$cache){
            $cache = self::_getCache($data, $cacheName);
        }

        if(!is_array($cache)){
            if (count($cache->toArray()) === 0) {
                $cache = self::_getCache($data, $cacheName);
            }

            $cache = $cache->toArray();
        }

        return $cache;
    }

    /**
     * Single function to get cache
     *
     * @param Array $data
     * @return mixed
     */
    private static function _getCache($data, $cacheName) {
        $strings = self::localizerQuery($data);
        phQset($cacheName, $strings, 1800);
        $cache = $strings;

        return $cache;
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function localizerQuery($data) {

        if(!empty($data['lang'])){
            self::$lang = $data['lang'];
        }

        if(empty($data['tags'])) {
            $query = DB::table('localized_strings');
        } else {
            $query = DB::table('localized_strings_connections');
            $query->join('localized_strings', 'localized_strings_connections.target_alias', '=', 'localized_strings.alias');
            $query->whereIn('localized_strings_connections.tag', $data['tags']);
        }

        if(!empty($data['lang']) && $data['lang'] != 'all'){
            $query->where('localized_strings.language', self::$lang);
        }

        if(!empty($data['aliases'])){
            $query->whereIn('localized_strings.alias', $data['aliases']);
        }

        $query->groupBy(array('localized_strings.alias', 'localized_strings.value', 'localized_strings.language'));

        $query->select('localized_strings.alias', 'localized_strings.value', 'localized_strings.language');

        $result = $query->get();

        return $result;
    }

    public static function localizerStrings($data) {

        $string['value'] = ttag($data['alias'], $data['tag']);

        return $string;
    }

    public static function getStringsCache($args){

        $check = phQget($args['cache_name']);

        if(!$check){
            $strings = self::getStrings($args);

            if($strings){
                return phQset($args['cache_name'], $strings);
            }
        }

        return $check;
    }

    /**
     * Gets all tags for the newsite
     */
    public function getAllLocalizationTags()
    {
        $tags = phQget($this->allTagsCacheKey);

        if(!$tags) {
            $existingTags = LocalizedStringsConnection::select('tag')->where('tag','!=','')->groupBy('tag')->get();

            if($existingTags->count()) {
                $tags = $existingTags;
                phQset($this->allTagsCacheKey, $tags);
            } else {
                $tags = [];
            }
        }

        return $tags;
    }

    //Resolves the GeoIPLanguageQuery  
    public function getGeoIpLanguage()
    {
        $ip       = remIp();
        $country  = phive('IpBlock')->getCountry($ip);
        $language = phive('Localizer')->getLangFromCountry($country);

        $redirect = false;
        if(empty($_SESSION['mobile_start_lang'])) {
            $redirect = true;
        }
        $_SESSION['mobile_start_lang'] = true;

        return [
            'country'  => $country,
            'language' => $language,
            'redirect' => $redirect,
        ];
    }
}

<?php
/**
 * Created by PhpStorm.
 * User: dev
 * Date: 23/08/17
 * Time: 16:57
 */

namespace App\Repositories;

use Illuminate\Database\Query\Builder;
use App\Models\GameTagCon;
use App\Models\ImageAliases;
use Carbon\Carbon;

class NewsRepository extends WebPhiveRepository
{

    /**
     * Comment: Refactored from phive. Using same functions as the original
     * only difference is the compilation of data in an array at the
     * end of the function.
     * @param $request
     * @return array
     */
    public static function getNews($request) {

        $news = phive('LimitedNewsHandler')->getLatestTopList(cuLanguage(), $request['category'], $request['status'], $request['extra'], $request['limit']);

        $array = [];

        foreach($news as $u){

            $image = phive('MicroGames')->carouselPic($u->url_name);
            $cur_link 	= cuLanguage()."/{$u->category_alias}/{$u->article_id}/{$u->url_name}";

            $array[] = [
                'image' => $image,
                'name' => $u->headline,
                'link' => $cur_link,
                'date' => Carbon::parse($u->time_created)->format('M d Y'),
                'label_posted' => "Posted News",
                'label_readme' => "Read More..."
            ];
        }

        return $array;
    }
}

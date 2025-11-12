<?php
/**
 * Type namespace
 *  
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @version  1.0.0
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL\Type;

use GraphQL\GraphQL;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

/**
 * PagerTitlesType
 * 
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Paolo <paolo.zanin@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class PagerTitlesType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'PagerTitles',
        'description' => 'Full list of page titles with the path they are assigned to'
    ];

    /**
     * Fields mappable by GraphQL
     *
     * @return array
     */
    public function fields(): array
    {
        return  [
            'path'  => ['type' => Type::string(), 'description' => 'Page path (cached_path on pages)'],
            'title' => ['type' => Type::string(), 'description' => 'Page title']
        ];
    }    
}

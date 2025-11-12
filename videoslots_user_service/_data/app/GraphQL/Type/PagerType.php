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

use Rebing\GraphQL\Support\Facades\GraphQL;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

/**
 * PagerType
 * 
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Paolo <paolo.zanin@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class PagerType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'Pager',
        'description' => 'Page related content (Ex. title, meta data, etc..)'
    ];

    /**
     * Fields mappable by GraphQL
     *
     * @return array
     */
    public function fields(): array
    {
        return  [
            'title'         => ['type' => Type::string(), 'description' => 'Current page title'],
            'description'   => ['type' => Type::string(), 'description' => 'Current page description'],
            'keywords'      => ['type' => Type::string(), 'description' => 'Current page keywords'],
            'titles'        => ['type' => Type::listOf(GraphQL::type('PagerTitles')), 'description' => 'List of all page titles used for vue routing (Ex. ["/"=>"home page title"], ["casino"=>"casino page title"], ...)'],
        ];
    }    
}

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
 * LicensingStripRgButtonType
 * 
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Paolo <paolo.zanin@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class LicensingStripRgButtonType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'LicensingStripRgButton',
        'description' => 'Url + Img of the button that need to be displayed ["url"=>"xxx", "img"=>"yyy"], ...'
    ];

    /**
     * Fields mappable by GraphQL
     *
     * @return array
     */
    public function fields(): array
    {
        return  [
            'url'  => ['type' => Type::string(), 'description' => 'Button url'],
            'img'  => ['type' => Type::string(), 'description' => 'Button img'],
            'icon' => ['type' => Type::string(), 'description' => 'Button icon'],
        ];
    }    
}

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

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

/**
 * UsersSettingsType
 * 
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class UsersSettingsType extends GraphQLType
{
    protected $attributes = [
        'name' => 'userssettings',
        'description' => 'Users Settings'
    ];

    /**
     * Fields mappable by GraphQL
     *
     * @return Array
     */
    public function fields(): array
    {
        return (array) [            
            'setting' => ['type' => Type::string()],
            'value'   => ['type' => Type::string()],
        ];
    }
}

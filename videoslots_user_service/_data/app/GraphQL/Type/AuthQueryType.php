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
 * AuthQueryType
 * 
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class AuthQueryType extends GraphQLType
{
    protected $attributes = [
        'name' => 'user',
        'description' => 'User type for authentication'
    ];

    /**
     * Fields mappable by GraphQL
     *
     * @return array
     */
    public function fields(): array
    {
        return (array) [
            'last_login'      => ['type' => Type::string()],
            'preferred_lang'  => ['type' => Type::string()],
            'register_date'   => ['type' => Type::string()],
            'reg_ip'          => ['type' => Type::string()],
            'last_logout'     => ['type' => Type::string()],
            'username'     => ['type' => Type::string()],
            'email'     => ['type' => Type::string()],
            'cur_ip'          => ['type' => Type::string()],
            'currency'        => ['type' => Type::string()],
            'currency_symbol' => ['type' => Type::string()],
            'affe_id'         => ['type' => Type::string()]
        ];
    }
}

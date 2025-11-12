<?php

namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

/**
 * LocalizedStringsConnectionType
 * 
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Paolo <paolo.zanin@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class LocalizedStringsConnectionType extends GraphQLType
{
    protected $attributes = [
        'name' => 'localizedstringsconnection',
        'description' => 'Localized Strings Connection'
    ];

    /**
     * Fields mappable by GraphQL
     *
     * @return Array
     */
    public function fields(): array
    {
        return (array) [
            'target_alias' => ['type' => Type::string()],
            'bonus_code'   => ['type' => Type::int()],
            'tag'          => ['type' => Type::string()],
        ];
    }
}

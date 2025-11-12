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
 * LocalizedStringType
 * 
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class TranslateType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'Translate',
        'description' => ''
    ];

    /**
     * Fields mappable by GraphQL
     *
     * @return array
     */
    public function fields(): array
    {
        return  [
            'alias'      => ['type' => Type::string(), 'description' => 'The alias'],
            'value'      => ['type' => Type::string(), 'description' => 'The value'],
        ];
    }    
}

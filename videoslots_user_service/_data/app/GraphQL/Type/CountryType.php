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
 * CountryType
 * 
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class CountryType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'Country',
        'description' => 'List of countries'
    ];

    /**
     * Fields mappable by GraphQL
     *
     * @return array
     */
    public function fields(): array
    {
        return  [
            'language'   => ['type' => Type::string(), 'description' => 'The language'],
            'country'    => ['type' => Type::string(), 'description' => 'The ISO2 country code'],
            'name'       => ['type' => Type::string(), 'description' => 'The full country name'],
            'subdomain'  => ['type' => Type::string(), 'description' => 'The subdomain user\'s from this country will be redirected too'],
            'setlocale'  => ['type' => Type::string(), 'description' => 'This is used with is used with PHP\'s setlocale() to do number formatting.'],
            'currency'   => ['type' => Type::string(), 'description' => 'The default currency for this country'],
            'langtag'    => ['type' => Type::string(), 'description' => 'This is used on js for number formatting using new Intl.NumberFormat(langtag,{}).format(amount)'],
        ];
    }    
}

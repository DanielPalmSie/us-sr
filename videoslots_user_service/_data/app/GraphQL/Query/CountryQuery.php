<?php
/**
 * Query namespace
 *  
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;
use App\GraphQL\WebPhiveQuery;
use App\Repositories\CountryRepository;

/**
 * CountryQuery
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class CountryQuery extends WebPhiveQuery
{

    protected $attributes = [
        'name' => 'country'
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('Country'));
    }

    /**
     * This query does not need any arguments
     *
     * @return array
     */
    public function args(): array
    {
        return [];
    }

    /**
     * Endpoint of Graphql Query, main logic of the query
     * 
     * @param Array $root Currently useless because empty
     * @param Array $args Array of arguments sent by front-end
     * 
     * @throws Exception
     * 
     * @todo Remove or redefine $root (What's the utility?)
     * @todo Test and work with String action
     *  
     * @return mixed[GraphQL|Boolean]
     */
    public function resolve($root, $args)
    {
        $countries = CountryRepository::getCountries($args);

        return $countries;
    }

}

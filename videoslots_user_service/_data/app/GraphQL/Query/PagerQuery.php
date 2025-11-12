<?php
/**
 * Query namespace
 *  
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;
use App\GraphQL\WebPhiveQuery;
use App\Repositories\PagerRepository;

/**
 * PagerQuery
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Paolo <paolo.zanin@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class PagerQuery extends WebPhiveQuery
{

    protected $attributes = [
        'name' => 'pager'
    ];

    public function type(): Type
    {
        return GraphQL::type('Pager');
    }

    /**
     * This query does not need any arguments
     *
     * @return array
     */
    public function args(): array
    {
        return [
            'path' => ['name' => 'path', 'type' => Type::string()],
        ];

    }

    /**
     * Endpoint of Graphql Query, main logic of the query
     * 
     * @param Array $root Currently useless because empty
     * @param Array $args Array of arguments sent by front-end
     * 
     * @throws Exception
     *  
     * @return mixed[GraphQL|Boolean]
     */
    public function resolve($root, $args)
    {
        $pager = new PagerRepository($args['path']);

        return $pager->getAllMeta();
    }

}

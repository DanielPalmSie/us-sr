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
use App\Repositories\LocalizerRepository;

/**
 * LocalizerQuery API
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class TranslateQuery extends WebPhiveQuery
{

    protected $attributes = [
        'name' => 'translate'
    ];

    /**
     * Specify the type of GraphQL Query (List or single)
     *
     * @return GraphQL
     */
    public function type(): Type
    {
        return GraphQL::type('Translate');
    }

    /**
     * Get and secure arguments given by front-end
     *
     * @return array
     */
    public function args(): array
    {
        return [
            'alias'   => ['name' => 'alias',   'type' => Type::string()],
            'tag'     => ['name' => 'tag',     'type' => Type::string()],
            'lang'    => ['name' => 'lang',    'type' => Type::string()],
        ];
    }

    /**
     * Endpoint of Graphql Query, main logic of the query
     * http://graphql.org/
     * http://facebook.github.io/graphql/October2016/
     * http://webonyx.github.io/graphql-php/getting-started/
     * https://reactjs.org/blog/2015/05/01/graphql-introduction.html
     * 
     * @param array $root Currently useless because empty
     * @param array $args Array of arguments sent by front-end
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

        $strings = false;

        if(isset($args['tag'])){

            $strings = (new LocalizerRepository())->localizerStrings($args);
            return $strings;
        }

        return $strings;
    }

}

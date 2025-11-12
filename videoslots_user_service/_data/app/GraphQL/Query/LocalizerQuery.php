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
class LocalizerQuery extends WebPhiveQuery
{

    protected $attributes = [
        'name' => 'localizer'
    ];

    /**
     * Specify the type of GraphQL Query (List or single)
     *
     * @return GraphQL
     */
    public function type(): Type
    {
        return Type::listOf(GraphQL::type('LocalizedString'));
    }

    /**
     * Get and secure arguments given by front-end
     *
     * @return array
     */
    public function args(): array
    {
        return [
            'tags'     => ['name' => 'tags',     'type' => Type::listOf(Type::string())],
            'aliases'  => ['name' => 'aliases',  'type' => Type::listOf(Type::string())],
            'lang'     => ['name' => 'lang',     'type' => Type::nonNull(Type::string())],
        ];
    }

    /**
     * @param $root
     * @param $args
     * @return Array
     */
    public function resolve($root, $args)
    {
        $strings = false;

        $localizer = new LocalizerRepository();

        if(isset($args['tags']) || isset($args['aliases'])){

            $strings = $localizer->getStrings($args);

            return $strings;
        } else {
            $this->fail('You need to specify at least one of these arguments: tags OR aliasses ');
        }
    }

}

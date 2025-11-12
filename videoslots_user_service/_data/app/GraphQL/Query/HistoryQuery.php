<?php
/**
 * Query namespace
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;
use App\GraphQL\WebPhiveQuery;
use App\User;
use App\Models\LocalizedString;
use GraphQL\Error\Error;
use App\Repositories\HistoryRepository;

/**
 * HistoryQuery API
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class HistoryQuery extends WebPhiveQuery
{

    protected $attributes = [
        'name' => 'history'
    ];

    /**
     * Specify the type of GraphQL Query (List or single)
     *
     * @return GraphQL
     */
    public function type(): Type
    {
        //return    GraphQL::type('History');
        return Type::listOf(GraphQL::type('History'));
    }

    /**
     * Get and secure arguments given by front-end
     * 
     * @return Array
     */
    public function args(): array
    {
        return [
            'action'    => ['type' => Type::string()],
            'page'      => ['type' => Type::int()],
            'limit'     => ['type' => Type::int()],
            'from'      => ['type' => Type::string()],
            'offs'      => ['type' => Type::int()],
            'startDate' => ['type' => Type::string()],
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
     * @todo Remove or redefine $root (What's the utility?)
     *  
     * @return Array
     */
    public function resolve($root, $args): Array
    {
        $cashier = phive('Cashier');

        //Will check if object has the expected type
        //And trigger decorator to return custom values
        $result = $this->resolvingProcessor(
            $cashier,
            'object',
            $args
        );
        
        return $result;
    }

    /**
     * Add custom treatments before sending back data to client
     *
     * @param \Cashier $dataSource Source of data
     * @param Array    $args       Requested arguments by query
     * 
     * @return Array
     */
    protected function successResultDecorator(
        \Cashier $dataSource, 
        Array $args
    ): Array {
        $user   = cu();

        $result = HistoryRepository::orchestrator(
            $action,
            $dataSource, 
            $user, 
            $args['page'], 
            $args['limit'],
            $args['startDate'], 
            $args['from']
        );

        return $result;
    }
}

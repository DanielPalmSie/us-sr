<?php
/**
 * Query namespace
 *  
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

/**
 * GameQuery API
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class GameQuery extends WebPhiveQuery
{

    protected $attributes = [
        'name' => 'game'
    ];

    /**
     * Specify the type of GraphQL Query (List or single)
     *
     * @return GraphQL
     */
    public function type(): Type
    {
        return GraphQL::type('History');
        //return Type::listOf(GraphQL::type('Experience'));
    }

    /**
     * Get and secure arguments given by front-end
     * 
     * @return Array
     */
    public function args(): array
    {
        return [
            'action' => ['type' => Type::string()],
            'offs'   => ['type' => Type::int()],
            'limit'  => ['type' => Type::int()],
            'length'  => ['type' => Type::int()],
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
        $casino = phive('Casino');

        //Will check if object has the expected type
        //And trigger decorator to return custom values
        $result = $this->resolvingProcessor(
            $casino,
            'object',
            $args
        );
        
        return $result;
    }

    /**
     * Add custom treatments before sending back data to client
     *
     * @param \Casino $dataSource Source of data
     * @param Array   $args       Requested arguments by query
     * 
     * @return Array
     */
    protected function successResultDecorator(
        \Casino $dataSource, 
        Array $args
    ): Array {
        $user   = cu();

        if ($args['action'] === 'wins') {
            $result = $dataSource->getWins($user, $arg['limit'], true);

        } else if ($args['action'] === 'bets') {
            $result = $dataSource->getBets($user, $arg['limit'], true);
        }

        $result = array_slice($result, $arg['offs'], $args['length']);   

        return $result;
    }
}

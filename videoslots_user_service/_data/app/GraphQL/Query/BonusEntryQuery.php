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
use App\GraphQL\WebPhiveQuery;
use Rebing\GraphQL\Support\Facades\GraphQL;

/**
 * BonusEntryQuery
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class BonusEntryQuery extends WebPhiveQuery
{

    protected $attributes = [
        'name' => 'bonusentry'
    ];

    /**
     * Specify the type of GraphQL Query (List or single)
     *
     * @return GraphQL
     */
    public function type(): Type
    {
        return Type::listOf(GraphQL::type('BonusEntry'));
    }

    /**
     * Get and secure arguments given by front-end
     * 
     * @return Array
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
     *  
     * @return Array
     */
    public function resolve($root, $args): Array
    {
        $bonus       = phive('Bonuses');

        //Will check if object has the expected type
        //And trigger decorator to return custom values
        $result = $this->resolvingProcessor(
            $bonus,
            'object',
            $args
        );
        
        return $result;
    }

    /**
     * Add custom treatments before sending back data to client
     *
     * @param \Bonuses $dataSource Source of data
     * @param Array    $args       Requested arguments by query
     * 
     * @return Array
     */
    protected function successResultDecorator(
        \Bonuses $dataSource, 
        Array $args
    ): Array {
        
        $user   = cu();
        $result = $dataSource->getUserBonuses($user->userId);

        return $result;
    }
}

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
 * TrophyQuery API
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class TrophyQuery extends WebPhiveQuery
{

    protected $attributes = [
        'name' => 'trophy'
    ];

    /**
     * Specify the type of GraphQL Query (List or single)
     *
     * @return GraphQL
     */
    public function type(): Type
    {
        //return GraphQL::type('Trophy');
        return Type::listOf(GraphQL::type('Trophy'));
    }

    /**
     * Get and secure arguments given by front-end
     * 
     * @return Array
     */
    public function args(): array
    {
        return [
            'action'          => ['name' => 'action', 'type' => Type::string()]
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
        $trophy = phive('Trophy');

        //Will check if object has the expected type
        //And trigger decorator to return custom values
        $result = $this->resolvingProcessor(
            $trophy,
            'object',
            $args
        );
    
        return $result;
    }

    /**
     * Add custom treatments before sending back data to client
     *
     * @param \Trophy $dataSource Source of data
     * @param Array   $args       Requested arguments by query
     * 
     * @return Array
     */
    protected function successResultDecorator(
        \Trophy $dataSource, 
        Array $args
    ): Array {
        $user     = cu();

        if ($args['action'] === 'all') {
            $result = $dataSource->getUserTrophiesHeadlines($user->userId);

            //Get Uri of trophy
            foreach ($result as $key => $trophyElement) {
                $result[$key]['image'] = $dataSource->getTrophyUri($trophyElement);
            }
     
        } else if ($args['action'] === 'overview') {
            $categories = $dataSource->getCategories($user);
            $result     = $dataSource->getAchievementStatuses($user, $categories);
                
        }

        return $result;
    }
}

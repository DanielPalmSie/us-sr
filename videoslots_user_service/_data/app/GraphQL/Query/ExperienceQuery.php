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
 * ExperienceQuery API
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class ExperienceQuery extends WebPhiveQuery
{

    protected $attributes = [
        'name' => 'experience'
    ];

    /**
     * Specify the type of GraphQL Query (List or single)
     *
     * @return GraphQL
     */
    public function type(): Type
    {
        return GraphQL::type('Experience');
        //return Type::listOf(GraphQL::type('Experience'));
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
        $user   = cu();

        //Get Experience points of a user
        $xp_points  = $dataSource->getUserXpInfo($user, 'xp-points');
        $xp_prior   = $dataSource->getUserCurXpThold($user);
        $xp_next    = $dataSource->getUserNextXpThold($user);

        $user_diff  = $xp_points - $xp_prior;
        $lvl_diff   = $xp_next - $xp_prior;

        if(empty($xp_points) || empty($user_diff) || empty($lvl_diff))
            $progress = 0;
        else
            $progress = $user_diff / $lvl_diff;

        $params = [
            'xp_points' => $xp_points,
            'xp_prior'  => $xp_prior,
            'xp_next'   => $xp_next,
            'progress'  => $progress
        ];

        $result = $params;        

        return $result;
    }
}

<?php
/**
 * Query namespace
 *  
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use App\Models\UsersSettings;
use App\Repositories\UsersSettingsRepository;
use Rebing\GraphQL\Support\Facades\GraphQL;

/**
 * UsersSettingsQuery API
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class UsersSettingsQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'userssettings'
    ];

    /**
     * Specify the type of GraphQL Query (List or single)
     *
     * @return GraphQL
     */
    public function type(): Type
    {
        return Type::listOf(GraphQL::type('UsersSettings'));
    }

    /**
     * Get and secure arguments given by front-end
     * 
     * @return Array
     */
    public function args(): array
    {
        return [
            'setting' => ['name' => 'setting', 'type' => Type::string()],
        ];
    }

    /**
     * Endpoint of Graphql Query, main logic of the query
     * 
     * 1.) Go to: http://us.videoslots.loc/test/session/start/
     * 2.) Double check that you have the user object here: http://us.videoslots.loc/test/session/get/
     * 3.) Now you can get the currently logged in user here: http://us.videoslots.loc/graphql?query=query+FetchUser{user(action:%20%22get_current%22){id,username,email}}
     * 
     * graphql?query=query+FetchUser{user(action:%20%22get_current%22){id,username,email}}
     * graphql?query=query+FetchUser{user(action:%20%22get_balances%22){balance,bonus_balance}}
     * user exists:
     * /graphql?query=query+FetchUser{user(action:"check_exists",attribute:"username",attribute_value:"devtestse"){result}}
     * user does not exist:
     * /graphql?query=query+FetchUser{user(action:"check_exists",attribute:"username",attribute_value:"sdfsfwrewgre"){result}}
     * 
     * http://graphql.org/
     * http://facebook.github.io/graphql/October2016/
     * http://webonyx.github.io/graphql-php/getting-started/
     * https://reactjs.org/blog/2015/05/01/graphql-introduction.html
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
    public function resolve($root, Array $args): Array
    {
        if(!empty($args['setting'])) {
            $whitelist = (new UsersSettings())->whitelist;

            if(!in_array($args['setting'], $whitelist)) {
                $this->fail("Setting {$args['setting']} is not whitelisted so cannot be retrieved");
            }
            
            $result = [];
            $result[0]['value']   = cu()->getSetting($args['setting']);
            $result[0]['setting'] = $args['setting'];
        } else {
            $result = (new UsersSettingsRepository())->getWhitelistedSettings(cu()->getId());
        }

        return $result;   
    }
}

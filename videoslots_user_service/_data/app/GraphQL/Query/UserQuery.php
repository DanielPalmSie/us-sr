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

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use Illuminate\Support\Facades\Auth;
use Rebing\GraphQL\Support\Facades\GraphQL;

/**
 * UserQuery API
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class UserQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'user'
    ];

    protected $middleware = [
        Authenticate::class,
    ];

    /**
     * Specify the type of GraphQL Query (List or single)
     *
     * @return GraphQL
     */
    public function type(): Type
    {
        return GraphQL::type('User');
    }

    /**
     * Get and secure arguments given by front-end
     * 
     * @return array
     */
    public function args(): array
    {
        return [
            'action'          => ['name' => 'action', 'type' => Type::string()],
            'attribute'       => ['name' => 'attribute', 'type' => Type::string()],
            'attribute_value' => ['name' => 'attribute_value', 'type' => Type::string()],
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
    public function resolve($root, Array $args)
    {
        $uh = phive('UserHandler');
        switch($args['action']){
            case 'get_current':
                $user = ud();  // returns null if we dont have a logged in user
                return $user;
            case 'get_balances':
                return ['balance' => cu()->getBalance(), 'bonus_balance' => phive('Bonuses')->getBalanceByUser(cu())];
            case 'check_exists':
                if(empty($args['attribute']))
                    return $this->fail(t("register.err.{$args['attribute']}.empty"));
                $res    = $uh->checkExistsByAttr($args['attribute'], $args['attribute_value'], true);
                $return = $res === true ? t("register.err.{$args['attribute']}.taken") : 'ok';
                return ['status' => $return];
            case 'get_phone_prefix':

                $result = phive('Cashier')->phoneFromIso($args['attribute']);

                if ($result) {
                    return ['success' => true, 'result' => $result];
                }

                return ['success' => false];
        }
        
        return $this->fail('No action in arguments.');
    }
}

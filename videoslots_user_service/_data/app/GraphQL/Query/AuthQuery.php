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
use App\User;
use App\Models\LocalizedString;

/**
 * AuthQuery API
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class AuthQuery extends WebPhiveQuery
{

    protected $attributes = [
        'name' => 'user'
    ];

    /**
     * Specify the type of GraphQL Query (List or single)
     *
     * @return GraphQL
     */
    public function type(): Type
    {
        return GraphQL::type('AuthQuery');
    }

    /**
     * Get and secure arguments given by front-end
     * 
     * @return array
     */
    public function args(): array
    {
        return (array) [
            'action'          => ['name' => 'action',   'type' => Type::string()],
            'username'        => ['name' => 'username', 'type' => Type::string()],
            'password'        => ['name' => 'password', 'type' => Type::string()]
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
     * @return mixed[GraphQL|Boolean]
     */
    public function resolve($root, Array $args)
    {
        $source = (gettype(cu()) === 'object' && $args['action'] === 'login') ?
            'Player already logged in' : cu();



        //Trait
        //If player is already logged in, will throw an exception on login action
        //If player is already logged out, will throw an exception on logout action
        $result = $this->resolvingProcessor(
            $source, //Source
            'object', //Expected source type
            $args, //Requested arguments
            '' //Error message
        );

        return $result->data;   
    }

    /**
     * Decorator to add custom fields to the query, on demand
     *
     * @param Mixed[String|\DBUser] $dataSource User Object
     * @param Array                 $args       Arguments sent by front-end
     * 
     * @return \DBUser
     */
    protected function successResultDecorator($dataSource, Array $args)
    {
        $result = phive('DBUserHandler'); //Get DBUserHandler anyway

        if ($args['action'] === 'login') {
            $result->login($args['username'], $args['password'], true);

            $result = $result->currentUser;

            $result->data['currency_symbol'] = $this->getCurrencySymbol(
                $result->data['currency']
            );

        } else if ($args['action'] === 'logout') {
            $result->logout();

        }

        return $result;
    }    
}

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
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;
use App\GraphQL\WebPhiveQuery;
use App\User;
use App\Models\LocalizedString;

/**
 * LoginQuery API
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class LoginQuery extends WebPhiveQuery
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
        return GraphQL::type('LoginQuery');
    }

    /**
     * Get and secure arguments given by front-end
     * 
     * @return array
     */
    public function args(): array
    {
        return (array) [
            'username'        => ['name' => 'username', 'type' => Type::string()],
            'password'        => ['name' => 'password', 'type' => Type::string()]
        ];
    }

    /**
     * @param $root
     * @param array $args
     * @return mixed
     * @throws \Exception
     */
    public function resolve($root, Array $args): Array
    {
        $result = phive('DBUserHandler'); //Get DBUserHandler anyway
        $result->login($args['username'], $args['password'], true);

        if ($result->currentUser === null) {
            $error = (!empty($result->login_error)) ? 
                $result->login_error : 'LOGIN_ERROR_FAILED'; 
            $this->displayGraphQLError($error, 401);
        }

        return $result->currentUser->data;   
    }
}

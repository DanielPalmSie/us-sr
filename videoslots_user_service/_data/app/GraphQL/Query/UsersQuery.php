<?php
namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use App\User;
use Log;
use Rebing\GraphQL\Support\Facades\GraphQL;

class UsersQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'users'
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('User'));
    }

    public function args(): array
    {
        return [
            'id'       => ['name' => 'id',       'type' => Type::int()],
            'username' => ['name' => 'username', 'type' => Type::string()],
            'email'    => ['name' => 'email',    'type' => Type::string()],
            'balance'  => ['name' => 'email',    'type' => Type::int()],
            'currency' => ['name' => 'email',    'type' => Type::string()]
        ];
    }

    /*
     * http://us.videoslots.loc/graphql/api?query=query+FetchUsers{users(id:%2020916){id,username,email}}
     * http://graphql.org/
     * http://facebook.github.io/graphql/October2016/
     * http://webonyx.github.io/graphql-php/getting-started/
     * https://reactjs.org/blog/2015/05/01/graphql-introduction.html
     * 
     * https://github.com/Folkloreatelier/laravel-graphql
     */
    public function resolve($root, $args)
    {
      
        Log::info('Users query: ', [$args, $root]);
        
        $res = [];
        
        if (isset($args['id'])) {          
            $res = ud($args['id']);
        } else if(isset($args['email'])) {
            $res = phive('UserHandler')->getUserByEmail($args['email'])->data;
        }
        
        // If the result is 2D we return as is, otherwise we make it 2D.
        return is_array($res[0]) ? $res : [$res];
    }
}

<?php
/**
 * Type namespace
 *  
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @version  1.0.0
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;


class UserRegistrationType extends GraphQLType
{
    protected $attributes = [
        'name' => 'UserRegistration',
        'description' => 'User registration/signup'
    ];

    /**
     * Fields mappable by GraphQL
     *
     * @return array
     */
    public function fields(): array
    {
        return (array) [            
            'email'           => ['type' => Type::string()],
            'username'        => ['type' => Type::string()],
            'success'         => ['type' => Type::string()],
            'country'         => ['type' => Type::string()],
            'status'          => ['type' => Type::string()],
            'email_code'      => ['type' => Type::string()],
            'error'           => ['type' => Type::string()],
            'mobile'          => ['type' => Type::string()],
            'response'        => ['type' => Type::string()],
            'user'            => ['type' => Type::string()],
            'users_settings'  => ['type' => Type::listOf(GraphQL::type('UsersSettings'))],
            'ip'              => ['type' => Type::string()],
            'password'        => ['type' => Type::string()],
            'id'              => ['type' => Type::int()],
            'result_object'   => [
                'type' => GraphQL::type('User'),
                'email'     => ['type' => Type::string()],
                'phone'     => ['type' => Type::string()],
                'message'   => ['type' => Type::string()],
            ],

        ];
    }

    // If you want to resolve the field yourself, you can declare a method
    // with the following format resolve[FIELD_NAME]Field()
    /*
    protected function resolveEmailField($root, $args)
    {
        return strtolower($root->email);
    }
    * */
}

<?php
/**
 * Mutation namespace
 *
 * @category Mutation
 * @package  App\GraphQL\Mutation
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL\Mutation;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Mutation;
use App\GraphQL\WebPhiveMutation;
use Illuminate\Http\Request;

/**
 * AuthMutation API
 *
 * @api
 * @category Mutation
 * @package  App\GraphQL\Mutation
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   David Pisani <david.pisani@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class UserRegistrationMutation extends WebPhiveMutation
{

    protected $attributes = [
        'name' => 'userregistration'
    ];

    /**
     * Specify the type of GraphQL Query (List or single)
     *
     * @return GraphQL
     */
    public function type(): Type
    {
        return GraphQL::type('UserRegistration');
    }


    /**
     * Get and secure arguments given by front-end
     * 
     * @return array
     */
    public function args(): array
    {
        return [
            'function'  => ['type' => Type::string()],
            'username'  => ['type' => Type::string()],
            'password'  => ['type' => Type::string()],
            'password2' => ['type' => Type::string()],
            'email'     => ['type' => Type::string()],
            'phone'     => ['type' => Type::string()],
            'message'   => ['type' => Type::string()],
            'secemail'  => ['type' => Type::string()],
            'country'   => ['type' => Type::string()],
            'mobile'    => ['type' => Type::string()],
            'firstname' => ['type' => Type::string()],
            'lastname'  => ['type' => Type::string()],
            'address'   => ['type' => Type::string()],
            'zipcode'   => ['type' => Type::string()],
            'city'      => ['type' => Type::string()],
            'birthyear' => ['type' => Type::string()],
            'birthdate' => ['type' => Type::string()],
            'currency'  => ['type' => Type::string()],
            'over18'    => ['type' => Type::string()],
            'sex'       => ['type' => Type::string()],
            'birthmonth'         => ['type' => Type::string()],
            'conditions'         => ['type' => Type::string()],
            'email_code'         => ['type' => Type::string()],
            'preferred_lang'     => ['type' => Type::string()],
            'country_prefix'     => ['type' => Type::string()],
        ];
    }


    /**
     * Endpoint of Graphql Query, main logic of the query
     * 
     *  ?query=mutation+user{user(action:"login",username: "devtestse",password:"123456"){id,username}}
     *  graphql?query=mutation+user{user(action:"login"){id,username}}
     *  graphql?query=mutation+user{user(action:"login"){id,username}}
     *  graphql?query=mutation+user{user(action:"logout",logout_reason:"logout"){result}}
     *
     *  graphql?query=mutation+user{user(action:"getstep1"){id,username}}
     *
     *  success step 1:
     *  graphql?query=mutation+user{user(action:"regstep1",username:"davidp",email:"david@david.com",secemail:"david@david.com",password:"DavidPisani@21",country:"MT",mobile:"0415055050",country_prefix:"AU",conditions:"on"){id,username}}
     *
     *   success step 2:
     *   NOTE: Get 'email_code' from database table `users_settings` with user_id
     *  graphql?query=mutation+user{user(action:"regstep2",firstname:"david",lastname:"pisani",address:"184 hello st hello hello",zipcode:"2232",city:"Melieha",birthyear:"1988",birthmonth:"10",birthdate:"24",currency:"EUR",sex:"Male",over18:"on",email_code:"6410"){id,username}}
     * 
     * @param Array $root Currently useless because empty
     * @param Array $args Array of arguments sent by front-end
     * 
     * @throws Exception
     * 
     * @todo Remove or redefine $root (What's the utility?)
     *  
     * @return array
     */  
    public function resolve($root, $args): array
    {
        $reg = phive('Registration');

        //Trait
        //Will check that objects works properly
        $result = $this->resolvingProcessor(
            $reg, //Source
            'object', //Expected source type
            $args //Requested arguments
        );

        return $result;
    }

    /**
     * Decorator to add custom fields to the query, on demand
     *
     * @param \Registration $dataSource Registration Object
     * @param array         $args       Arguments sent by front-end
     * 
     * @return array
     */
    protected function successResultDecorator(
        \Registration $dataSource, 
        array $args
    ): array {

        $errors = [];

        if (!$args['function']) {
            $errors = 'invalid.argument.function';
        }
        
        $registration = $dataSource->{$args['function']}($args);

        $errors = [];
        if ($registration['status'] == 'err') {
            foreach ($registration['info'] as $x => $info) {
                $errors[] = 'register.err.'.$info;
            }
        }

        if (!empty($errors)) {
            $this->displayGraphQLError($errors, 400);
        }

        return (array)$registration['user']->data;
    }

}

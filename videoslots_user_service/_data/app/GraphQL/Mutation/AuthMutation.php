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
use App\User;
use App\Models\LocalizedString;
use Illuminate\Http\Request;
//use App\Repositories\SessionRepository;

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
class AuthMutation extends WebPhiveMutation
{

    use \App\Traits\UtilsTraits;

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
        return GraphQL::type('User');
    }

    /**
     * Get and secure arguments given by front-end
     * 
     * @return Array
     */
    public function args(): array
    {
        return [
            'action'    => ['type' => Type::string()],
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
            'sms'       => ['type' => Type::boolean()],
            'calls'     => ['type' => Type::boolean()],
            'birthmonth'         => ['type' => Type::string()],
            'conditions'         => ['type' => Type::string()],
            'email_code'         => ['type' => Type::string()],
            'newsletter'         => ['type' => Type::boolean()],
            'preferred_lang'     => ['type' => Type::string()],
            'show_in_events'     => ['type' => Type::boolean()],
            'logout_reason'      => ['type' => Type::string()],
            'country_prefix'     => ['type' => Type::string()],
            'realtime_updates'   => ['type' => Type::boolean()],
            'show_notifications' => ['type' => Type::boolean()],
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
     * @return mixed[GraphQL|Boolean]
     */     
    public function resolve($root, $args)
    {
        $reg    = phive('Registration');

        //Trait
        //Will check that objects works properly
        $result = $this->resolvingProcessor(
            $reg, //Source
            'object', //Expected source type 
            $args, //Requested arguments
            'Unable to create user.' //General message error
        );

        return $result;
    }


    /**
     * Decorator to add custom fields to the query, on demand
     *
     * @param \Registration $dataSource Registration Object
     * @param Array         $args       Arguments sent by front-end
     * 
     * @return \Registration
     */
    protected function successResultDecorator(\Registration $dataSource, Array $args)
    {
        if ($args['action'] === 'regstep1') {
            $registration = $dataSource->step1($args);

        } else if ($args['action'] === 'regstep2') {
            $registration = $dataSource->step2($args);

        }

        if ($registration['status'] == 'err') {
            foreach ($registration['info'] as $x => $info) {
                $translation = (!t('register.err.'.$info)) ? 
                    $info : t('register.err.'.$info);

                return $this->graphQLFailingResultPattern($x.': '.$translation);
            }
        }

        return $dataSource->user->data;
    }
}

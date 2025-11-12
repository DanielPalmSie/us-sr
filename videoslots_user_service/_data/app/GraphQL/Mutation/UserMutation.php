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
use App\Models\Users;
use App\Models\UsersSettings;
use Illuminate\Http\Request;
//use App\Repositories\SessionRepository;

/**
 * UserMutation API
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
class UserMutation extends WebPhiveMutation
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
            'settings'   => ['type' => Type::string()],
            'attributes' => ['type' => Type::string()]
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
     * @return Array
     */     
    public function resolve($root, $args): Array
    {
        $player     = cu();
        $attributes = json_decode($args['attributes'], true);
        $settings   = json_decode($args['settings'], true);

        //Automatically populate settings and attributes sent from the front-end
        if ($args['action'] === 'user_settings' 
            || $args['action'] === 'user_account_details'
        ) {
            $this->populateMutation($player, $attributes, 'setAttribute');
            $this->populateMutation($player, $settings, 'setSetting');

        } else if ($args['action'] === 'send_sms_code') {
            $player->sendSmsCode();
            
        } else if ($args['action'] === 'send_email_code') {
            $player->sendEmailCode();
            
        }

        return $player->data;
    }
}

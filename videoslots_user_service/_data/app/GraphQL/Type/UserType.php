<?php
/**
 * Type namespace
 *  
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @version  1.0.0
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;

/**
 * UserType
 * 
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class UserType extends GraphQLType
{
    protected $attributes = [
        'name' => 'User',
        'description' => 'A user'
    ];

    /**
     * Fields mappable by GraphQL
     *
     * @return array
     */
    public function fields(): array
    {
        return [
            'id'              => ['type' => Type::int()],
            'ws_session_id'   => ['type' => Type::string()],
            'email'           => ['type' => Type::string()],
            'username'        => ['type' => Type::string()],
            'balance'         => ['type' => Type::string()],
            'bonus_balance'   => ['type' => Type::int()],
            'bos_balance' => [
                    'type'        => Type::string(),
                    'description' => 'The user\'s balance in the tournament currency, and including the currency symbol'
                ],
            'currency'        => ['type' => Type::string()],
            'result'          => ['type' => Type::string()],
            'success'         => ['type' => Type::boolean()],
            'country'         => ['type' => Type::string()],
            'status'          => ['type' => Type::string()],
            'email_code'      => ['type' => Type::string()],
            'bonus_code'      => ['type' => Type::string()],
            'data'            => ['type' => Type::string()],
            'response'        => ['type' => Type::string()],
            'user'            => ['type' => Type::string()],
            'info'            => ['type' => Type::string()],
            'mobile'          => ['type' => Type::string()],
            'phone'           => ['type' => Type::string()],
            'message'         => ['type' => Type::string()],
            'not_logged_in'   => ['type' => Type::string()],
            'error'           => ['type' => Type::string()],
            'userId'          => ['type' => Type::string()],
            'cash_balance'    => ['type' => Type::string()],
            'sex'             => ['type' => Type::string()],
            'firstname'       => ['type' => Type::string()],
            'lastname'        => ['type' => Type::string()],
            'birthdate'       => ['type' => Type::string()],
            'birthmonth'      => ['type' => Type::string()],
            'birthyear'       => ['type' => Type::string()],
            'verified_phone'  => ['type' => Type::string()],
            'last_login'      => ['type' => Type::string()],
            'last_logout'     => ['type' => Type::string()],
            'cur_ip'          => ['type' => Type::string()],
            'logged_in'       => ['type' => Type::string()],
            'register_date'   => ['type' => Type::string()],
            'bust_treshold'   => ['type' => Type::string()],
            'newsletter'      => ['type' => Type::string()],
            'address'         => ['type' => Type::string()],
            'city'            => ['type' => Type::string()],
            'zipcode'         => ['type' => Type::string()],
            'dob'             => ['type' => Type::string()],
            'preferred_lang'  => ['type' => Type::string()],
            'reg_ip'          => ['type' => Type::string()],
            'active'          => ['type' => Type::string()],
            'friend'          => ['type' => Type::string()],
            'alias'           => ['type' => Type::string()],
            'picture'         => ['type' => Type::string()],
            'affe_id'         => ['type' => Type::string()],
            'winloss'         => [
                'type' => Type::string(),
                'description' => "The user's total bets and loss during the current session",
            ],
            'users_settings'  => ['type' => Type::listOf(GraphQL::type('UsersSettings'))],
            'result_object'   => [
                'type' => GraphQL::type('User'),
                'email'     => [
                    'type' => Type::string()
                ],
                'phone'     => [
                    'type' => Type::string(),
                ],
                'message'     => [
                    'type' => Type::string()
                ],
            ],
            'info_object' => [
                'type' => GraphQL::type('User'),
                'email_code' => [
                    'resolve' => function ($root) {
                        return $root->info_object->email_code;
                    }
                ],
                'user' => [
                    'resolve' => function ($root) {
                        return $root->info_object->user;
                    }
                ],
                'username' => [
                    'resolve' => function ($root) {
                        return $root->info_object->username;
                    }
                ],
                'mobile' => [
                    'resolve' => function ($root) {
                        return $root->info_object->mobile;
                    }
                ],
                'email' => [
                    'resolve' => function ($root) {
                        return $root->info_object->email;
                    }
                ],
            ],
        ];
    }

    /**
     * Resolve the balance field, to return the cash_balance
     *
     */
    protected function resolveBalanceField($root, $args)
    {
        return $root['cash_balance'];
    }

    /**
     *
     * @param array $root
     * @param array $args
     * @return string
     */
    public function resolveBosBalanceField($root, $args)
    {
//        return phive('Tournament')->prFullUserBalance(cu($root['id'])->data); // same as from WS on "wsTopBalance"
        return phive('Tournament')->getUserBalance(); // i will only return the pure value and handle the formatting on the FE
    }

    /**
     *
     * @param array $root
     * @param array $args
     * @return array
     */
    public function resolveUsersSettingsField($root, $args)
    {
        return (new \App\Repositories\UsersSettingsRepository())->getWhitelistedSettings($root['id']);
    }

    /**
     * Resolve the ws_session_id field, to return the md5 of the PHPSESSID
     *
     */
    protected function resolveWsSessionIdField($root, $args)
    {
        return md5(session_id());
    }

    /**
     * Resolves the winloss fields
     *
     */
    protected function resolveWinlossField($root, $args)
    {
      $user = cu($root['id']);
      if(is_callable([$user, 'winLossBalance'])) {
        $balanceManager = $user->winLossBalance();
        return $balanceManager->getTotal();
      }
        return $user->mGet('winloss');
    }
}

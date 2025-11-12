<?php
namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;
use App\GraphQL\WebPhiveQuery;
use App\User;
use App\Models\LocalizedString;
use App\Repositories\RegistrationRepository;

class RegistrationDataQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'registrationdata'
    ];

    public function type(): Type
    {
        return GraphQL::type('RegistrationData');
    }

    /**
     * @return array
     */
    public function args(): array
    {
        return [
            'function'        => ['name' => 'function', 'type' => Type::string()],
            'success'         => ['name' => 'action',   'type' => Type::string()]
        ];
    }

    public function resolve($root, $args)
    {

        $action = false;

        $check = method_exists((new RegistrationRepository), $args['function']);

        if($check){
            $action = RegistrationRepository::{$args['function']}($args);
        }

        if(!$action){
            $this->displayGraphQLError('no.data.available', 500);
        }

        return $action;
    }

}

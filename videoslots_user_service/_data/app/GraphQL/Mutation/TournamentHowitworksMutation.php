<?php

namespace App\GraphQL\Mutation;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveMutation;
use Rebing\GraphQL\Support\Facades\GraphQL;

class TournamentHowitworksMutation extends WebPhiveMutation
{
    protected $attributes = [
        'name' => 'TournamentHowitworksMutation'
    ];

    public function type(): Type
    {
        return GraphQL::type('TournamentHowitworks');
    }

    public function args(): array
    {
        return [
            'dont_show_again_1'    => [
                'name'        => 'dont_show_again_1',
                'description' => 'Refers to the first How it works popup, that will be shown after entering the battle lobby',
                'type'        => Type::boolean(),
            ],
            'dont_show_again_2'    => [
                'name'        => 'dont_show_again_2',
                'description' => 'Refers to the second How it works popup, that will be shown after entering the game',
                'type'        => Type::boolean(),
            ]
        ];
    }

    public function rules(): array
    {
        return [];
    }

    /**
     *
     * 
     */
    public function resolve($root, $args)
    {
        $user = cu();  // get the user from the session
        if(!$user) {
             $this->fail('No user found');
        }

        if($args['dont_show_again_1']) {
            $user->setSetting('mp-hiw-types-understood', 'yes');
            return ['success' => true];
        }

        if($args['dont_show_again_2']) {
            $user->setSetting('mp-hiw-general-understood', 'yes');
            return ['success' => true];
        }
        
        return ['success' => false];
    }
}




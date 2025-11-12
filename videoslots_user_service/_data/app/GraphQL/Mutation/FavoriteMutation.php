<?php
namespace App\GraphQL\Mutation;

use App\Repositories\ActionsRepository;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Mutation;
use App\Http\Controllers\TransferController;
use App\GraphQL\WebPhiveMutation;
use App\User;
use App\Models\LocalizedString;
use Illuminate\Http\Request;

class FavoriteMutation extends WebPhiveMutation
{
    protected $attributes = [
        'name' => 'favorite'
    ];

    public function type(): Type
    {
        return GraphQL::type('Favorite');
    }

    public function args(): array
    {
        return [
            'session_id'     => ['name' => 'session_id',  'type' => Type::int()],
            'game_id'        => ['name' => 'game_id',     'type' => Type::string()],
        ];
    }


    public function resolve($root, $args)
    {
        $favorites =  ActionsRepository::toggleFavorite($args);

        if($favorites['response'] == false){
            $this->displayGraphQLError($favorites['message'], 500);
        }

        return $favorites;
        
    }

}

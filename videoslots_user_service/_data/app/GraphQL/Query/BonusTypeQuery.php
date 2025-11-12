<?php

namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use App\Models\BonusType;
use App\Repositories\TournamentRepository;
use Rebing\GraphQL\Support\Facades\GraphQL;

class BonusTypeQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'bonustype'
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('BonusType'));
    }

    public function args(): array
    {
        return [];
    }

    /**
     * Resolves the LanguageQuery.
     *
     * @param array $root
     * @param array $args
     * @return string
     */
    public function resolve($root, $args)
    {
        $tr= new TournamentRepository();
        $bonus_types = $tr->getBonusTypes(); 

        return $bonus_types;
    }

}

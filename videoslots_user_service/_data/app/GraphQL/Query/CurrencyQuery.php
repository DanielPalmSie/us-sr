<?php

namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use Rebing\GraphQL\Support\Facades\GraphQL;


class CurrencyQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'currencies'
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('Currency'));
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
        $currencies = phive('Currencer')->getAllCurrencies();

        return $currencies;
    }

}

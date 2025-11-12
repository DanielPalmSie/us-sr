<?php

namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use App\Models\Language;
use Rebing\GraphQL\Support\Facades\GraphQL;


class LanguageQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'languages'
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('Language'));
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
        $languages = Language::all();

        return $languages;
    }

}

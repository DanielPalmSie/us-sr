<?php

namespace App\GraphQL\Query;

use App\GraphQL\WebPhiveQuery;
use App\Repositories\LocalizerRepository;
use Rebing\GraphQL\Support\Facades\GraphQL;
use GraphQL\Type\Definition\Type;

class GeoIPLanguageQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'geoiplanguage'
    ];

    public function type(): Type
    {
        return GraphQL::type('Language');
    }

    public function args(): array
    {
        return [];
    }

    /**
     * Resolves the GeoIPLanguageQuery.
     *
     * @param array $root
     * @param array $args
     * @return string
     */
    public function resolve($root, $args)
    {
        $localizer = new LocalizerRepository();
        return $localizer->getGeoIpLanguage();         
    }

}

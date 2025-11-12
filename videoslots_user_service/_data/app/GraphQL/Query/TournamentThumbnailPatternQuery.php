<?php

namespace App\GraphQL\Query;

use App\GraphQL\WebPhiveQuery;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;

class TournamentThumbnailPatternQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'tournamentthumbnailpattern'
    ];

    public function type(): Type
    {
        return GraphQL::type('TournamentThumbnailPattern');
    }

    /**
     * Resolves the TournamentThumbnailPatternQuery.
     *
     * @param type $root
     * @param type $args
     * @return string
     */
    public function resolve($root, $args)
    {
        return [
            'small_thumbnail_pattern'  => 'file_uploads/thumbs/{{gameRef}}_c.jpg',
            'wide_thumbnail_pattern'   => 'file_uploads/tournaments/{{gameRef}}.jpg',
        ];
    }

}

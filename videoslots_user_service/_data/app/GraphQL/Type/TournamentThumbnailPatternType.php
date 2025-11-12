<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class TournamentThumbnailPatternType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'TournamentThumbnailPattern',
        'description' => 'The pattern needed to create the thumbnail uri\'s'
    ];

    public function fields(): array
    {
        return [
            'small_thumbnail_pattern' => [
                'type'        => Type::string(),
                'description' => 'The pattern needed to create a thumbnail uri for a small thumbnail'
            ],
            'wide_thumbnail_pattern' => [
                'type'        => Type::string(),
                'description' => 'The pattern needed to create a thumbnail uri for a wide thumbnail'
            ]
        ];
    }
}

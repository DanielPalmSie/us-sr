<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class PageUrlType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'PageUrl',
        'description' => 'The url for the page'
    ];

    public function fields(): array
    {
        return [
            'url' => [
                'type'        => Type::string(),
                'description' => 'The url for the page'
            ]
        ];
    }
}

<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class LanguageType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'Language',
        'description' => 'A language'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'language' => [
                'type'        => Type::string(),
                'description' => 'The two letter language code'
            ],
            'light' => [
                'type'        => Type::int(),
                'description' => 'Whether the language is fully available with all strings translated. '
            ],
            'selectable' => [
                'type'        => Type::int(),
                'description' => 'Whether the language should be selectable in the registration. '
            ],
            // For now, these fields are part of the LanguageType, but perhaps better to move it somewhere else in the future.
            'redirect' => [
                'type'        => Type::boolean(),
                'description' => 'Whether the user should be redirected to this geoip language. This field should only be queried from the GeoIPLanguageQuery.'
            ],
            'country' => [
                'type'        => Type::string(),
                'description' => 'The country, which will be determined by the IP. This field should only be queried from the GeoIPLanguageQuery.'
            ],
        ];
    }
}

<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Type as GraphQLType;


class GlobalType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'Global',
        'description' => 'A global setting from server'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'domain' => [
                'type'        => Type::string(),
                'description' => 'Domain name (Ex. Videoslots.com)'
            ],
            'full_domain' => [
                'type'        => Type::string(),
                'description' => 'Full domain name (Ex. www.videoslots.com)'
            ],
            'default_language' => [
                'type'        => Type::string(),
                'description' => 'Default language from the server (Ex. "en")'
            ],
            'localized_strings_connection_tags' => [
                'type'        => Type::listOf(GraphQL::type('LocalizedStringsConnection')),
                'description' => 'A list of all the tags required for the website localization'
            ]
        ];
    }
}

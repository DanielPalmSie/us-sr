<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class MobileBosHeaderType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'MobileBosHeader',
        'description' => 'The header for the mobile Battle of Slots'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'chat_link' => [
                'type'        => Type::string(),
                'description' => 'The link to the chat (Kayako)'
            ],
            'link_to_logo' => [
                'type'        => Type::string(),
                'description' => 'The link to the Battle of Slots logo'
            ],
            'cancel_link' => [
                'type'        => Type::string(),
                'description' => 'The link to close the Battle of Slots window'
            ]
        ];
    }
}

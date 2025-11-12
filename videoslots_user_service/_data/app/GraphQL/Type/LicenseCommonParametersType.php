<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class LicenseCommonParametersType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'LicenseCommonParameters',
        'description' => 'License common parameters from server, depending on the current jurisdiction/country'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'display_rg_buttons' => [
                'type'        => Type::boolean(),
                'description' => 'Return if the RG buttons need to be displayed in the site, except game mode'
            ],
            'display_rg_buttons_in_game' => [
                'type'        => Type::boolean(),
                'description' => 'Return if the RG buttons need to be displayed in game mode'
            ],
            'jurisdiction' => [
                'type'        => Type::string(),
                'description' => 'Return the Jurisdiction (country iso) based on the user country for logged user or the IP / requested Language for non logged user'
            ],
        ];
    }
}

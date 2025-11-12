<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class CurrencyType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'Currency',
        'description' => 'A currency'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'code' => [
                'type'        => Type::string(),
                'description' => 'The iso3 code of the currency. '
            ],
            'multiplier' => [
                'type'        => Type::string(),
                'description' => 'The foreign exchange rate (updated in a daily cron job). '
            ],
            'symbol' => [
                'type'        => Type::string(),
                'description' => '$ for AUD, USD and CAD for instance. '
            ],
            'countries' => [
                'type'        => Type::string(),
                'description' => 'Space separated list of iso2 country codes, if a person is determined to be from a country that matches here then that person will get the site in that currency, that check is done by IP in case of logged out player and by users.country in case of logged in player. '
            ],
            'mod' => [
                'type'        => Type::int(),
                'description' => 'This is a "pretty" FX rate used in various places in order to display nicer numbers, it\'s typically divisible by ten and relates to the default casino currency (EUR in videoslots.com\'s case). NOK and SEK will for instance have 10 here, this number could be seen as rounding the real FX rate to the nearest 10. '
            ],
            'legacy' => [
                'type'        => Type::int(),
                'description' => 'Some currencies are not officially supported, in that case they will have 1 here and will not be shown during registration (or in the top right corner in videoslots.com\'s case). '
            ],
        ];
    }
}
